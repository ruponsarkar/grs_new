<?php

namespace App\Http\Controllers;

use App\Support\SiteSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminSettingsController extends Controller
{
    /** Folder where uploaded site images live (matches the existing upload convention). */
    protected function uploadDir(): string
    {
        $dir = is_dir(base_path('public_html')) ? base_path('public_html/assets/homeAssets') : public_path('assets/homeAssets');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        return $dir;
    }

    function edit()
    {
        $homeAssets = DB::table('home_assets')->where('active', 1)->first();
        $payments = DB::table('payments')->orderBy('created_at', 'desc')->paginate(25);

        return view('adminpanel.site-settings', [
            'groups' => SiteSettings::definitions(),
            'homeAssets' => $homeAssets,
            'payments' => $payments,
        ]);
    }

    function update(Request $request)
    {
        $fields = SiteSettings::fields();

        $rules = [];
        foreach ($fields as $key => $def) {
            switch ($def['type']) {
                case 'email': $rules[$key] = 'nullable|email|max:255'; break;
                case 'url':   $rules[$key] = 'nullable|url|max:500'; break;
                case 'image': $rules[$key] = 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096'; break;
                default:      $rules[$key] = 'nullable|string|max:2000';
            }
        }
        foreach (['payment_tax_percent' => 'nullable|numeric|min:0|max:100', 'paypal_enabled' => 'nullable|in:yes,no', 'paypal_mode' => 'nullable|in:sandbox,live', 'razorpay_enabled' => 'nullable|in:yes,no'] as $key => $rule) {
            $rules[$key] = $rule;
        }
        $request->validate($rules);

        $values = [];
        foreach ($fields as $key => $def) {
            if ($def['type'] === 'image') {
                if ($request->hasFile($key)) {
                    $name = $key . '-' . time() . '.' . $request->file($key)->extension();
                    $request->file($key)->move($this->uploadDir(), $name);
                    $values[$key] = $name;
                } elseif ($request->boolean('remove_' . $key)) {
                    $values[$key] = '';
                }
                continue;
            }
            if (in_array($key, ['paypal_client_secret', 'razorpay_key_secret', 'razorpay_webhook_secret'], true) && !$request->filled($key)) {
                continue;
            }
            $values[$key] = trim((string) $request->input($key, ''));
        }

        SiteSettings::save($values);

        return redirect('site-settings')->with('message', 'Site settings saved.');
    }

    /** Manuscript status change (was an unauthenticated /api route). */
    function updateManuscriptStatus(Request $request)
    {
        $request->validate([
            'selectedID' => 'required|string',
            'selectedRowID' => 'required|integer',
            'selectedStatus' => 'required|in:0,1,2,3',
        ]);

        return app(adminPanelController::class)->updateManuscript($request);
    }
}
