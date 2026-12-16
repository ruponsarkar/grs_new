<?php

namespace App\Http\Controllers;

use App\Support\SiteSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PayPalController extends Controller
{
    public function payment()
    {
        return view('paypal.payment');
    }

    private function enabled($key)
    {
        return SiteSettings::get($key) === 'yes';
    }

    private function amount(Request $request)
    {
        $request->validate(['amount' => 'required|numeric|min:1|max:10000000', 'currency' => 'required|in:INR,USD']);
        $allowed = array_filter(array_map('trim', explode(',', SiteSettings::get($request->currency === 'INR' ? 'payment_amounts_inr' : 'payment_amounts_usd', ''))), 'strlen');
        $allowed = array_map(function ($value) { return number_format((float) $value, 2, '.', ''); }, $allowed);
        abort_unless(in_array(number_format((float) $request->amount, 2, '.', ''), $allowed, true), 422, 'Choose a payment amount listed on the payment page.');
        return round((float) $request->amount * (1 + ((float) SiteSettings::get('payment_tax_percent', '0') / 100)), 2);
    }

    private function payerFields(Request $request)
    {
        $request->validate(['name' => 'nullable|string|max:150', 'email' => 'nullable|email|max:255', 'manuscript_id' => 'nullable|string|max:100']);
        return ['payer_name' => $request->input('name'), 'payer_email' => $request->input('email'), 'manuscript_id' => $request->input('manuscript_id')];
    }

    /** Log why PayPal rejected a request, without payer details or credentials. */
    private function logPaypalError($step, $response, array $context = [])
    {
        Log::error('PayPal ' . $step . ' failed', $context + [
            'http_status' => $response->status(),
            'error' => $response->json('name') ?? $response->json('error'),
            'message' => $response->json('message') ?? $response->json('error_description'),
            'details' => $response->json('details'),
            'debug_id' => $response->json('debug_id') ?? $response->header('Paypal-Debug-Id'),
        ]);
    }

    private function paypalToken()
    {
        abort_unless($this->enabled('paypal_enabled'), 404);
        $mode = SiteSettings::get('paypal_mode', 'sandbox') === 'live' ? 'live' : 'sandbox';
        $base = $mode === 'live' ? 'https://api-m.paypal.com' : 'https://api-m.sandbox.paypal.com';
        $id = SiteSettings::secureValue('paypal_client_id');
        $secret = SiteSettings::secureValue('paypal_client_secret');
        abort_if(!$id || !$secret, 503, 'PayPal is not configured.');
        $response = Http::withBasicAuth($id, $secret)->asForm()->post($base . '/v1/oauth2/token', ['grant_type' => 'client_credentials']);
        if (!$response->successful() || !$response->json('access_token')) $this->logPaypalError('authentication', $response, ['mode' => $mode]);
        abort_unless($response->successful() && $response->json('access_token'), 502, 'Could not connect to PayPal.');
        return [$base, $response->json('access_token')];
    }

    public function paypalOrder(Request $request)
    {
        $amount = $this->amount($request);
        $payer = $this->payerFields($request);
        abort_unless($request->currency === 'USD', 422, 'PayPal payments are available in USD.');
        [$base, $token] = $this->paypalToken();
        $response = Http::withToken($token)->post($base . '/v2/checkout/orders', [
            'intent' => 'CAPTURE',
            'purchase_units' => [['custom_id' => $payer['manuscript_id'], 'amount' => ['currency_code' => 'USD', 'value' => number_format($amount, 2, '.', '')]]],
        ]);
        if (!$response->successful() || !$response->json('id')) $this->logPaypalError('order creation', $response, ['amount' => $amount]);
        abort_unless($response->successful() && $response->json('id'), 502, 'Could not create PayPal order.');
        DB::table('payments')->insert(array_merge($payer, ['provider' => 'paypal', 'order_id' => $response->json('id'), 'amount' => $amount, 'currency' => 'USD', 'status' => 'created', 'data' => $response->body(), 'created_at' => now(), 'updated_at' => now()]));
        return response()->json(['id' => $response->json('id')]);
    }

    public function paypalCapture(Request $request)
    {
        $request->validate(['orderID' => 'required|string|max:100']);
        $payment = DB::table('payments')->where('provider', 'paypal')->where('order_id', $request->orderID)->first();
        abort_unless($payment, 404);
        if ($payment->status === 'COMPLETED') return response()->json(['success' => true]);
        [$base, $token] = $this->paypalToken();
        // PayPal needs a JSON object here; post() without data sends "[]", which it rejects as MALFORMED_REQUEST_JSON.
        $response = Http::withToken($token)->withHeaders(['PayPal-Request-Id' => 'capture-' . $request->orderID])->withBody('{}', 'application/json')->post($base . '/v2/checkout/orders/' . rawurlencode($request->orderID) . '/capture');
        $status = $response->json('status');
        if ($status !== 'COMPLETED') $this->logPaypalError('capture', $response, ['order_id' => $request->orderID, 'order_status' => $status]);
        $payerName = trim($response->json('payer.name.given_name', '') . ' ' . $response->json('payer.name.surname', ''));
        DB::table('payments')->where('id', $payment->id)->update([
            'status' => $status === 'COMPLETED' ? 'COMPLETED' : 'FAILED',
            'payment_id' => $response->json('purchase_units.0.payments.captures.0.id'),
            'payer_name' => $payerName ?: $payment->payer_name,
            'payer_email' => $response->json('payer.email_address') ?: $payment->payer_email, 'data' => $response->body(), 'updated_at' => now(),
        ]);
        return response()->json(['success' => $status === 'COMPLETED', 'message' => $status === 'COMPLETED' ? 'Payment captured.' : 'PayPal capture failed.'], $status === 'COMPLETED' ? 200 : 422);
    }

    public function razorpayOrder(Request $request)
    {
        $amount = $this->amount($request);
        $payer = $this->payerFields($request);
        abort_unless($this->enabled('razorpay_enabled'), 404);
        $key = SiteSettings::secureValue('razorpay_key_id');
        $secret = SiteSettings::secureValue('razorpay_key_secret');
        abort_if(!$key || !$secret, 503, 'Razorpay is not configured.');
        $response = Http::withBasicAuth($key, $secret)->post('https://api.razorpay.com/v1/orders', ['amount' => (int) round($amount * 100), 'currency' => $request->currency, 'receipt' => 'grs-' . uniqid(), 'notes' => ['manuscript_id' => $payer['manuscript_id']]]);
        abort_unless($response->successful() && $response->json('id'), 502, 'Could not create Razorpay order.');
        DB::table('payments')->insert(array_merge($payer, ['provider' => 'razorpay', 'order_id' => $response->json('id'), 'amount' => $amount, 'currency' => $request->currency, 'status' => 'created', 'data' => $response->body(), 'created_at' => now(), 'updated_at' => now()]));
        return response()->json(['order_id' => $response->json('id'), 'amount' => $response->json('amount'), 'currency' => $response->json('currency'), 'key' => $key]);
    }

    public function razorpayVerify(Request $request)
    {
        $request->validate(['razorpay_order_id' => 'required|string', 'razorpay_payment_id' => 'required|string', 'razorpay_signature' => 'required|string']);
        $record = DB::table('payments')->where('provider', 'razorpay')->where('order_id', $request->razorpay_order_id)->first();
        abort_unless($record, 404);
        $secret = SiteSettings::secureValue('razorpay_key_secret');
        $expected = hash_hmac('sha256', $request->razorpay_order_id . '|' . $request->razorpay_payment_id, (string) $secret);
        if (!$secret || !hash_equals($expected, $request->razorpay_signature)) abort(422, 'Invalid Razorpay signature.');
        $client = Http::withBasicAuth(SiteSettings::secureValue('razorpay_key_id'), $secret);
        $payment = $client->get('https://api.razorpay.com/v1/payments/' . rawurlencode($request->razorpay_payment_id));
        abort_unless($payment->successful() && $payment->json('order_id') === $request->razorpay_order_id && in_array($payment->json('status'), ['captured', 'authorized'], true), 422, 'Razorpay payment is not confirmed.');
        if ($payment->json('status') === 'authorized') {
            $payment = $client->post('https://api.razorpay.com/v1/payments/' . rawurlencode($request->razorpay_payment_id) . '/capture', ['amount' => (int) $payment->json('amount'), 'currency' => $payment->json('currency')]);
            abort_unless($payment->successful() && $payment->json('status') === 'captured', 422, 'Razorpay could not capture the authorized payment.');
        }
        DB::table('payments')->where('id', $record->id)->update(['payment_id' => $request->razorpay_payment_id, 'status' => 'COMPLETED', 'data' => $payment->body(), 'updated_at' => now()]);
        return response()->json(['success' => true]);
    }

    public function razorpayWebhook(Request $request)
    {
        $secret = SiteSettings::secureValue('razorpay_webhook_secret');
        $signature = $request->header('X-Razorpay-Signature', '');
        abort_unless($secret && $signature && hash_equals(hash_hmac('sha256', $request->getContent(), $secret), $signature), 400, 'Invalid webhook signature.');
        $event = $request->json()->all();
        if (($event['event'] ?? '') === 'payment.captured') {
            $entity = $event['payload']['payment']['entity'] ?? [];
            DB::table('payments')->where('provider', 'razorpay')->where('order_id', $entity['order_id'] ?? '')->update(['payment_id' => $entity['id'] ?? null, 'status' => 'COMPLETED', 'data' => $request->getContent(), 'updated_at' => now()]);
        }
        return response()->json(['ok' => true]);
    }

    public function manualPayment(Request $request)
    {
        $request->validate(['name' => 'required|string|max:150', 'email' => 'required|email|max:255', 'amount' => 'required|numeric|min:1|max:10000000', 'currency' => 'required|in:INR,USD', 'reference' => 'required|string|max:120', 'proof' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096']);
        $amount = $this->amount($request);
        $proof = $request->file('proof') ? $request->file('proof')->store('payment-proofs', 'public') : null;
        DB::table('payments')->insert(['provider' => 'manual', 'order_id' => $request->reference, 'payer_name' => $request->name, 'payer_email' => $request->email, 'amount' => $amount, 'currency' => $request->currency, 'status' => 'pending_verification', 'message' => 'Manual payment submitted for review.', 'proof_path' => $proof, 'data' => json_encode(['reference' => $request->reference]), 'created_at' => now(), 'updated_at' => now()]);
        return back()->with('payment_message', 'Payment details submitted. The payment will be verified by our team.');
    }

    public function success() { return view('paypal.success'); }
    public function cancel() { return view('paypal.cancel'); }
}
