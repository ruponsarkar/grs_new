@extends('adminpanel/layout')

@section('title', 'Site Settings')
@section('breadcrumb', 'Site Settings')

@php
  $icons = [
    'Contact Details' => 'fa-address-card',
    'Social Links' => 'fa-share-alt',
    'Homepage Banner' => 'fa-image',
    'Homepage Sections' => 'fa-home',
    'Branding & Footer' => 'fa-copyright',
    'Payments' => 'fa-credit-card',
    'Payment Amounts' => 'fa-money-bill-wave',
    'PayPal' => 'fa-credit-card',
    'Razorpay' => 'fa-credit-card',
    'Bank Transfer' => 'fa-university',
    'Payment Instructions' => 'fa-info-circle',
  ];
@endphp

@section('content')
<div class="row g-4">
  <div class="col-lg-3">
    <div class="ga-settings-nav">
      <a href="#logo-banner"><i class="fas fa-star"></i> Logo</a>
      <a href="#payment-records"><i class="fas fa-receipt"></i> Payment records</a>
      @foreach ($groups as $group => $fields)
        <a href="#{{ Str::slug($group) }}"><i class="fas {{ $icons[$group] ?? 'fa-cog' }}"></i> {{ $group }}</a>
      @endforeach
      <p class="small text-muted px-3 mt-3">Changes show on the public website as soon as you save. Leave a field empty to use the default text.</p>
    </div>
  </div>

  <div class="col-lg-9">
    {{-- Logo uses the existing upload handler --}}
    <div class="ga-card" id="logo-banner" style="scroll-margin-top: 90px">
      <div class="ga-card-head"><h2><i class="fas fa-star"></i>Logo</h2></div>
      <div class="ga-card-body">
        <form action="{{ url('changeHomeAsset') }}" method="post" enctype="multipart/form-data" class="ga-img-field">
          @csrf
          @if ($homeAssets && $homeAssets->logo)
            <img class="ga-logo-prev" src="{{ url('assets/homeAssets/' . $homeAssets->logo) }}" alt="Current logo">
          @endif
          <div class="flex-grow-1">
            <input class="form-control" type="file" name="logo" accept=".jpg,.jpeg,.png" required>
            <div class="ga-help">PNG with a transparent background works best. Shown in the header, footer and admin panel.</div>
          </div>
          <button class="btn btn-primary" type="submit"><i class="fas fa-upload me-1"></i> Upload logo</button>
        </form>
      </div>
    </div>

    <form action="{{ url('site-settings') }}" method="post" enctype="multipart/form-data">
      @csrf
      @foreach ($groups as $group => $fields)
        <div class="ga-card" id="{{ Str::slug($group) }}" style="scroll-margin-top: 90px">
          <div class="ga-card-head"><h2><i class="fas {{ $icons[$group] ?? 'fa-cog' }}"></i>{{ $group }}</h2></div>
          <div class="ga-card-body">
            <div class="row g-3">
              @foreach ($fields as $key => $def)
                @php
                  $saved = \App\Support\SiteSettings::all()[$key] ?? '';
                  $value = old($key, $saved !== '' ? $saved : $def['default']);
                  $wide = in_array($def['type'], ['textarea', 'image']);
                @endphp
                <div class="{{ $wide ? 'col-12' : 'col-md-6' }}">
                  <label for="{{ $key }}" class="form-label">{{ $def['label'] }}</label>

                  @if ($def['type'] === 'image')
                    <div class="ga-img-field">
                      <img src="{{ $saved ? url('assets/homeAssets/' . $saved) : url('assets/img/slide/6.jpg') }}" alt="">
                      <div class="flex-grow-1">
                        <input type="file" class="form-control" id="{{ $key }}" name="{{ $key }}" accept=".jpg,.jpeg,.png,.webp">
                        <div class="ga-help">{{ $saved ? 'Upload a new image to replace it.' : 'Currently using the default image.' }} Wide images (1600×700 or larger) look best.</div>
                        @if ($saved)
                          <label class="small mt-1"><input type="checkbox" name="remove_{{ $key }}" value="1"> Go back to the default image</label>
                        @endif
                      </div>
                    </div>
                  @elseif ($def['type'] === 'select')
                    <select class="form-select" id="{{ $key }}" name="{{ $key }}">
                      @foreach ($def['options'] as $optionValue => $optionLabel)
                        <option value="{{ $optionValue }}" {{ (string) $value === (string) $optionValue ? 'selected' : '' }}>{{ $optionLabel }}</option>
                      @endforeach
                    </select>
                  @elseif ($def['type'] === 'textarea')
                    <textarea class="form-control" id="{{ $key }}" name="{{ $key }}" rows="{{ strlen($def['default']) > 120 ? 3 : 2 }}" placeholder="{{ $def['default'] }}">{{ $value }}</textarea>
                  @else
                    <input type="{{ in_array($key, ['paypal_client_secret', 'razorpay_key_secret', 'razorpay_webhook_secret'], true) ? 'password' : $def['type'] }}" autocomplete="new-password" class="form-control" id="{{ $key }}" name="{{ $key }}" value="{{ in_array($key, ['paypal_client_secret', 'razorpay_key_secret', 'razorpay_webhook_secret'], true) ? '' : $value }}" placeholder="{{ in_array($key, ['paypal_client_secret', 'razorpay_key_secret', 'razorpay_webhook_secret'], true) && $saved ? 'Saved; leave blank to keep current value' : ($def['default'] ?: '') }}">
                  @endif

                  @if (!empty($def['help']))
                    <div class="ga-help">{{ $def['help'] }}</div>
                  @elseif ($def['type'] === 'url')
                    <div class="ga-help">Leave empty to hide this icon.</div>
                  @endif
                </div>
              @endforeach
            </div>
          </div>
        </div>
      @endforeach

      <div class="ga-save-bar">
        <a href="{{ url('/') }}" target="_blank" class="btn btn-outline-secondary"><i class="fas fa-eye me-1"></i> Preview site</a>
        <button type="submit" class="btn ga-btn-gold"><i class="fas fa-save me-1"></i> Save settings</button>
      </div>
    </form>

    <div class="ga-card mt-4" id="payment-records" style="scroll-margin-top: 90px">
      <div class="ga-card-head"><h2><i class="fas fa-receipt"></i>Payment Records</h2></div>
      <div class="ga-card-body table-responsive">
        <table class="table table-striped align-middle">
          <thead><tr><th>Date</th><th>Provider</th><th>Payer</th><th>Reference</th><th>Amount</th><th>Status</th><th>Details</th></tr></thead>
          <tbody>
          @forelse ($payments as $payment)
            <tr><td>{{ $payment->created_at }}</td><td>{{ $payment->provider ?? 'PayPal' }}</td><td>{{ $payment->payer_name }}<br><small>{{ $payment->payer_email }}</small></td><td>{{ $payment->order_id }}<br><small>{{ $payment->payment_id }}</small></td><td>{{ $payment->currency ?? '' }} {{ $payment->amount ?? '' }}</td><td>{{ $payment->status }}</td><td><details><summary>View</summary>@if($payment->proof_path)<a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($payment->proof_path) }}" target="_blank" rel="noopener">Payment receipt</a>@endif<pre class="small text-wrap">{{ $payment->data }}</pre></details></td></tr>
          @empty
            <tr><td colspan="7" class="text-center text-muted">No payment records yet.</td></tr>
          @endforelse
          </tbody>
        </table>
        {{ $payments->links() }}
      </div>
    </div>
  </div>
</div>
@endsection
