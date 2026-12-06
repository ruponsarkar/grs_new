<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title>Admin Login | GRS Publisher</title>
  <link rel="icon" href="{{ url('favicon.ico') }}" sizes="any">
  <link rel="icon" type="image/png" sizes="32x32" href="{{ url('favicon-32.png') }}">
  <link rel="apple-touch-icon" sizes="180x180" href="{{ url('apple-touch-icon.png') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ url('admin/assets/plugins/fontawesome-free/css/all.min.css') }}">
  <link rel="stylesheet" href="{{ url('admin/assets/plugins/bootstrap-5.1/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ url('admin/assets/css/grs-admin.css') }}">
</head>

@php
  $heroImage = \App\Support\SiteSettings::get('hero_image');
  $loginImg = $heroImage ? url('assets/homeAssets/' . $heroImage) : url('assets/img/slide/6.jpg');
@endphp

<body class="ga-body">
  <div class="ga-login">
    <div class="ga-login-art" style="--ga-login-img: url('{{ $loginImg }}')">
      <a href="{{ url('/') }}" class="ga-brand p-0 border-0">
        <img src="{{ url('assets/homeAssets/' . $logo) }}" alt="GRS">
        <div><strong>GRS Publisher</strong><small>Admin Panel</small></div>
      </a>
      <div>
        <h1>Manage your <span>journals</span>,<br>manuscripts &amp; website.</h1>
        <p>Review submissions, publish issues and articles, and keep the website up to date, all from one place.</p>
      </div>
      <div class="ga-login-foot small" style="color:#8193b5">&copy; {{ date('Y') }} GRS Publisher</div>
    </div>

    <div class="ga-login-form">
      <form action="{{ url('check') }}" method="post" novalidate>
        @csrf
        <h2>Sign in</h2>
        <p class="text-muted mb-4">Enter your admin email and password.</p>

        @if (session()->has('message'))
          <div class="ga-flash {{ in_array(session('message'), ['Success', 'Updated']) ? 'ga-flash-ok' : 'ga-flash-err' }}">
            <i class="fas fa-info-circle"></i><div>{{ session('message') }}</div>
          </div>
        @endif
        @if ($errors->any())
          <div class="ga-flash ga-flash-err">
            <i class="fas fa-exclamation-triangle"></i>
            <ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
          </div>
        @endif

        <label for="email" class="form-label">Email</label>
        <div class="ga-field">
          <i class="fas fa-envelope"></i>
          <input class="form-control" type="email" id="email" name="email" value="{{ old('email') }}" placeholder="admin@example.com" autocomplete="username" required autofocus>
        </div>

        <label for="pass" class="form-label">Password</label>
        <div class="ga-field">
          <i class="fas fa-lock"></i>
          <input class="form-control" type="password" id="pass" name="pass" placeholder="Your password" autocomplete="current-password" required>
          <button type="button" class="ga-eye" aria-label="Show password" onclick="var p=document.getElementById('pass');p.type=p.type==='password'?'text':'password';this.firstElementChild.className=p.type==='password'?'fas fa-eye':'fas fa-eye-slash'"><i class="fas fa-eye"></i></button>
        </div>

        <button class="btn ga-btn-gold w-100 py-2 mt-2" type="submit">Sign in <i class="fas fa-arrow-right ms-1"></i></button>
        <p class="text-center small mt-4 mb-0"><a href="{{ url('/') }}"><i class="fas fa-arrow-left me-1"></i> Back to website</a></p>
      </form>
    </div>
  </div>
</body>

</html>
