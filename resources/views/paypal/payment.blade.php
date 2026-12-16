@extends('layout')
@section('title', 'Payments')
@section('content')
@php
  $S = \App\Support\SiteSettings::class;
  $inr = array_filter(array_map('trim', explode(',', $S::get('payment_amounts_inr', ''))), 'strlen');
  $usd = array_filter(array_map('trim', explode(',', $S::get('payment_amounts_usd', ''))), 'strlen');
  $paypal = $S::get('paypal_enabled') === 'yes' && $S::secureValue('paypal_client_id') && $S::secureValue('paypal_client_secret');
  $razorpay = $S::get('razorpay_enabled') === 'yes' && $S::secureValue('razorpay_key_id') && $S::secureValue('razorpay_key_secret');
  $hasBank = $S::get('bank_name') || $S::get('bank_account_number');
  $hasQr = $S::get('payment_qr');
@endphp
<section class="py-5" style="background:#f6f8fb;min-height:60vh">
  <div class="container">
    <div class="text-center mb-4"><span class="text-uppercase text-warning fw-bold">Secure payment</span><h1 class="mt-2">Publication fee payment</h1><p class="text-muted">Choose a payment method and amount. Keep your manuscript ID available.</p></div>
    @if (session('payment_message'))<div class="alert alert-success">{{ session('payment_message') }}</div>@endif
    @if ($errors->any())<div class="alert alert-danger">Please review the form: {{ $errors->first() }}</div>@endif
    <div class="row g-4">
      <div class="col-lg-7">
        <div class="card border-0 shadow-sm"><div class="card-body p-4">
          <h2 class="h4 mb-3">Online payment</h2>
          @if ($paypal || $razorpay)
          <div class="row g-3 mb-4">
            <div class="col-md-4"><label class="form-label" for="payer-name">Name</label><input class="form-control" id="payer-name" maxlength="150" autocomplete="name"></div>
            <div class="col-md-4"><label class="form-label" for="payer-email">Email</label><input class="form-control" id="payer-email" type="email" autocomplete="email"></div>
            <div class="col-md-4"><label class="form-label" for="manuscript-id">Manuscript ID</label><input class="form-control" id="manuscript-id" maxlength="100"></div>
          </div>
          @endif
          @if ($paypal)
          <div class="border rounded p-3 mb-3">
            <div class="d-flex justify-content-between align-items-center gap-2 mb-3"><div class="fw-semibold">PayPal</div><span class="badge text-bg-light">USD only</span></div>
            <label class="form-label" for="paypal-amount">Fee amount (USD)</label>
            <select id="paypal-amount" class="form-select mb-3"><option value="">Select amount</option>@foreach ($usd as $fee)<option value="{{ $fee }}">${{ $fee }} USD</option>@endforeach</select>
            <div id="paypal-button-container"></div>
          </div>
          @endif
          @if ($razorpay)
          <div class="border rounded p-3 mb-3">
            <div class="fw-semibold mb-3">Razorpay</div>
            <div class="row g-3 mb-3">
              <div class="col-sm-6"><label class="form-label" for="razorpay-currency">Currency</label><select id="razorpay-currency" class="form-select"><option value="INR">Indian Rupee (INR)</option><option value="USD">US Dollar (USD)</option></select></div>
              <div class="col-sm-6"><label class="form-label" for="razorpay-amount">Fee amount</label><select id="razorpay-amount" class="form-select"><option value="">Select amount</option></select></div>
            </div>
            <button class="btn btn-outline-primary" id="razorpay-pay" type="button">Continue with Razorpay</button>
          </div>
          @endif
          @if (!$paypal && !$razorpay)<div class="alert alert-info mb-0">Online payment is currently unavailable. Please use bank transfer or QR payment below.</div>@endif
          @if ((float)$S::get('payment_tax_percent', '0') > 0)<p class="small text-muted mb-0">{{ $S::get('payment_tax_percent') }}% tax is added at checkout.</p>@endif
        </div></div>
        @if ($hasBank || $hasQr)
        <div class="card border-0 shadow-sm mt-4"><div class="card-body p-4"><h2 class="h4 mb-3">Bank transfer or QR payment</h2>
          @if ($hasBank)<div class="row g-2 small mb-3"><div class="col-5 text-muted">Bank</div><div class="col-7 fw-semibold">{{ $S::get('bank_name') }}</div><div class="col-5 text-muted">Account holder</div><div class="col-7 fw-semibold">{{ $S::get('bank_account_name') }}</div><div class="col-5 text-muted">Account number</div><div class="col-7 fw-semibold">{{ $S::get('bank_account_number') }}</div><div class="col-5 text-muted">IFSC</div><div class="col-7 fw-semibold">{{ $S::get('bank_ifsc') }}</div>@if($S::get('bank_swift'))<div class="col-5 text-muted">SWIFT</div><div class="col-7 fw-semibold">{{ $S::get('bank_swift') }}</div>@endif</div>@endif
          @if ($hasQr)<div class="text-center mb-3"><img src="{{ url('assets/homeAssets/' . $S::get('payment_qr')) }}" alt="Payment QR code" style="max-width:260px;width:100%"></div>@endif
          @if($S::get('bank_instructions'))<p class="text-muted">{{ $S::get('bank_instructions') }}</p>@endif
          @if($S::get('payment_instructions'))<p>{{ $S::get('payment_instructions') }}</p>@endif
          <hr><h3 class="h6">Submit your transfer for verification</h3><form action="{{ route('payment.manual') }}" method="post" enctype="multipart/form-data">@csrf<div class="row g-3"><div class="col-md-6"><label class="form-label">Name</label><input class="form-control" name="name" required maxlength="150"></div><div class="col-md-6"><label class="form-label">Email</label><input class="form-control" name="email" type="email" required></div><div class="col-md-4"><label class="form-label">Currency</label><select class="form-select" name="currency"><option>INR</option><option>USD</option></select></div><div class="col-md-4"><label class="form-label">Amount</label><input class="form-control" name="amount" type="number" min="1" step="0.01" required></div><div class="col-md-4"><label class="form-label">Transaction reference</label><input class="form-control" name="reference" required maxlength="120"></div><div class="col-12"><label class="form-label">Payment receipt (optional)</label><input class="form-control" type="file" name="proof" accept="image/png,image/jpeg,image/webp"></div><div class="col-12"><button class="btn btn-warning">Submit for verification</button></div></div></form>
        </div></div>@endif
      </div>
      <div class="col-lg-5"><div class="card border-0 shadow-sm"><div class="card-body p-4"><h2 class="h5">Payment instructions</h2><ol class="text-muted ps-3 mb-0"><li class="mb-2">Select the fee for your submission.</li><li class="mb-2">Complete payment with an available online gateway, or use the bank/QR details.</li><li>For bank or QR payments, submit your transaction reference so our team can verify it.</li></ol><p class="small text-muted mt-3 mb-0">Contact {{ $S::get('contact_email') }} if you need help with a payment.</p></div></div></div>
    </div>
  </div>
</section>
<script>
const paymentAmounts = {INR: @json(array_values($inr)), USD: @json(array_values($usd))};
const razorpayCurrency = document.getElementById('razorpay-currency');
const razorpayAmount = document.getElementById('razorpay-amount');
function refreshRazorpayAmounts(){ if(!razorpayCurrency || !razorpayAmount) return; const currency=razorpayCurrency.value; razorpayAmount.innerHTML='<option value="">Select amount</option>'; (paymentAmounts[currency]||[]).forEach(value=>{const option=document.createElement('option');option.value=value;option.textContent=currency==='USD'?'$'+value+' USD':'₹'+value+' INR';razorpayAmount.appendChild(option);}); }
if (razorpayCurrency) { razorpayCurrency.addEventListener('change', refreshRazorpayAmounts); refreshRazorpayAmounts(); }
async function postPayment(url, body) {
  let response;
  try {
    response = await fetch(url, {method: 'POST', headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}'}, body: JSON.stringify(body)});
  } catch (e) { throw new Error('Could not reach the payment server.'); }
  const result = await response.json().catch(() => null);
  if (response.status === 419) throw new Error('This page has expired. Please refresh it and try again.');
  if (!response.ok || !result || result.success === false) throw new Error((result && result.message) || 'The payment could not be processed.');
  return result;
}
function checkoutData(currency, amountSelect){if(!amountSelect || !amountSelect.value){alert('Select a payment amount first.');throw new Error('Amount required');}return {amount:amountSelect.value,currency,name:document.getElementById('payer-name').value,email:document.getElementById('payer-email').value,manuscript_id:document.getElementById('manuscript-id').value,_token:'{{ csrf_token() }}'};}
</script>
@if ($paypal)
<script src="https://www.paypal.com/sdk/js?client-id={{ urlencode($S::secureValue('paypal_client_id')) }}&currency=USD"></script>
<script>
let paypalError = '';
if (window.paypal) {
  paypal.Buttons({
    createOrder: async () => {
      paypalError = '';
      try {
        const order = await postPayment('{{ route('paypal.order') }}', checkoutData('USD', document.getElementById('paypal-amount')));
        return order.id;
      } catch (e) { paypalError = e.message; throw e; }
    },
    onApprove: async data => {
      try {
        await postPayment('{{ route('paypal.capture') }}', {orderID: data.orderID});
      } catch (e) {
        alert(e.message + ' Please contact us before paying again. PayPal order ID: ' + data.orderID);
        return;
      }
      window.location = '{{ route('paypal.success') }}';
    },
    onError: () => {
      // checkoutData() has already told the customer to select an amount.
      if (paypalError !== 'Amount required') alert(paypalError || 'PayPal checkout could not be completed. Please try again or contact us.');
      paypalError = '';
    }
  }).render('#paypal-button-container');
} else {
  document.getElementById('paypal-button-container').textContent = 'PayPal could not be loaded. Please refresh the page or contact us.';
}
</script>
@endif
@if ($razorpay)
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
document.getElementById('razorpay-pay').addEventListener('click', async () => {
  let order;
  try {
    order = await postPayment('{{ route('razorpay.order') }}', checkoutData(razorpayCurrency.value, razorpayAmount));
  } catch (e) { if (e.message !== 'Amount required') alert(e.message); return; }
  const rzp = new Razorpay({key: order.key, amount: order.amount, currency: order.currency, order_id: order.order_id, name: 'GRS Publisher', handler: async response => {
    try {
      await postPayment('{{ route('razorpay.verify') }}', response);
    } catch (e) {
      alert(e.message + ' Please contact us before paying again. Razorpay payment ID: ' + response.razorpay_payment_id);
      return;
    }
    window.location = '{{ route('paypal.success') }}';
  }});
  rzp.open();
});
</script>
@endif
@endsection
