<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  @yield('meta')
  <title>@yield('title') | GRS Admin</title>
  <link rel="icon" href="{{ url('favicon.ico') }}" sizes="any">
  <link rel="icon" type="image/png" sizes="32x32" href="{{ url('favicon-32.png') }}">
  <link rel="apple-touch-icon" sizes="180x180" href="{{ url('apple-touch-icon.png') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ url('admin/assets/plugins/fontawesome-free/css/all.min.css') }}">
  <link rel="stylesheet" href="{{ url('admin/assets/plugins/bootstrap-5.1/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ url('admin/assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
  <link rel="stylesheet" href="{{ url('admin/assets/css/grs-admin.css') }}">
  @stack('styles')
</head>

@php
  $navGroups = [
    'Overview' => [
      ['Dashboard', 'fa-th-large', 'admin_index', ['admin_index']],
    ],
    'Submissions' => [
      ['Manuscripts', 'fa-file-alt', 'all-manuscript', ['all-manuscript', 'viewer/*'], $adminNewManuscripts ?? 0],
      ['Editor Requests', 'fa-user-plus', 'receive-editors', ['receive-editors']],
      ['Reviewer Requests', 'fa-user-check', 'receive-reviewers', ['receive-reviewers']],
    ],
    'Publishing' => [
      ['Journals', 'fa-book', 'Checkjournals', ['Checkjournals', 'update-journals/*', 'impact/*', 'certificate/*']],
      ['Add Journal', 'fa-plus-circle', 'journalForm', ['journalForm']],
      ['Volumes & Issues', 'fa-layer-group', 'add-volume', ['add-volume', 'add-issues/*', 'add-article/*', 'update-article/*']],
      ['Editorial Board', 'fa-users', 'addEditors', ['addEditors', 'edit_editor/*']],
      ['Indexing', 'fa-chart-bar', 'indexing', ['indexing', 'indexingList/*']],
    ],
    'Website' => [
      ['Pages', 'fa-file-signature', 'setPages', ['setPages', 'addpages/*']],
      ['Site Settings', 'fa-sliders-h', 'site-settings', ['site-settings']],
    ],
    'Payments' => [
      ['Payment Records', 'fa-credit-card', 'site-settings#payment-records', ['payment-records']],
    ],
  ];
@endphp

<body class="ga-body">
  <aside class="ga-sidebar" id="gaSidebar">
    <a href="{{ url('admin_index') }}" class="ga-brand">
      <img src="{{ url('assets/homeAssets/' . $logo) }}" alt="GRS">
      <div><strong>GRS Publisher</strong><small>Admin Panel</small></div>
    </a>
    <nav class="ga-nav">
      @foreach ($navGroups as $group => $items)
        <div class="ga-nav-label">{{ $group }}</div>
        @foreach ($items as $item)
          <a href="{{ url($item[2]) }}" class="{{ request()->is(...$item[3]) ? 'active' : '' }}">
            <i class="fas {{ $item[1] }}"></i> {{ $item[0] }}
            @if (!empty($item[4]))
              <span class="ga-badge" title="New, not yet reviewed">{{ $item[4] }}</span>
            @endif
          </a>
        @endforeach
      @endforeach
      <div class="ga-nav-label">Account</div>
      <a href="{{ url('/') }}" target="_blank" rel="noopener"><i class="fas fa-external-link-alt"></i> View Website</a>
      <a href="{{ url('logout') }}"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>
    <div class="ga-sidebar-foot">&copy; {{ date('Y') }} GRS Publisher</div>
  </aside>
  <div class="ga-backdrop" id="gaBackdrop"></div>

  <div class="ga-main">
    <header class="ga-topbar">
      <button class="ga-toggle" id="gaToggle" type="button" aria-label="Menu"><i class="fas fa-bars"></i></button>
      <div>
        <div class="ga-crumb">Admin &rsaquo; @yield('breadcrumb', 'Dashboard')</div>
        <h1>@yield('breadcrumb', 'Dashboard')</h1>
      </div>
      <div class="ga-top-actions">
        <a href="{{ url('manuscript') }}" target="_blank" class="ga-icon-btn ga-hide-sm"><i class="fas fa-paper-plane"></i> Submission form</a>
        <a href="{{ url('/') }}" target="_blank" class="ga-icon-btn ga-hide-sm"><i class="fas fa-globe"></i> Website</a>
        @if (!empty($adminUser))
          <span class="ga-icon-btn" title="Signed in"><i class="fas fa-user-circle"></i> <span class="ga-hide-sm">{{ $adminUser }}</span></span>
        @endif
        <a href="{{ url('logout') }}" class="ga-icon-btn" title="Logout"><i class="fas fa-sign-out-alt"></i></a>
      </div>
    </header>

    <main class="ga-content">
      @if (session()->has('message'))
        <div class="ga-flash ga-flash-ok" role="status">
          <i class="fas fa-check-circle"></i>
          <div>{{ session()->get('message') }}</div>
          <button type="button" class="btn-close" aria-label="Close" onclick="this.parentElement.remove()"></button>
        </div>
      @endif
      @if ($errors->any())
        <div class="ga-flash ga-flash-err" role="alert">
          <i class="fas fa-exclamation-triangle"></i>
          <ul>
            @foreach ($errors->all() as $e)
              <li>{{ $e }}</li>
            @endforeach
          </ul>
          <button type="button" class="btn-close" aria-label="Close" onclick="this.parentElement.remove()"></button>
        </div>
      @endif

      @yield('content')
    </main>

    <footer class="ga-footer">GRS Publisher Admin &middot; {{ date('Y') }}</footer>
  </div>

  <script src="{{ url('admin/assets/plugins/jquery/jquery.min.js') }}"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js" integrity="sha384-W8fXfP3gkOKtndU4JGtKDvXbO53Wy8SZCQHczT5FMiiqmQfUpWbYdTil/SxwZgAN" crossorigin="anonymous"></script>
  <script src="{{ url('admin/assets/plugins/bootstrap-5.1/js/bootstrap.min.js') }}"></script>
  <script src="{{ url('admin/assets/plugins/datatables/jquery.dataTables.min.js') }}"></script>
  <script src="{{ url('admin/assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
  <script src="{{ url('admin/assets/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
  <script src="{{ url('admin/assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>

  <script>
    // Mobile sidebar
    (function () {
      var body = document.body;
      document.getElementById('gaToggle').addEventListener('click', function () { body.classList.toggle('ga-sidebar-open'); });
      document.getElementById('gaBackdrop').addEventListener('click', function () { body.classList.remove('ga-sidebar-open'); });
    })();

    // Legacy table used on several pages
    $(function () {
      if ($('#example2').length) {
        $('#example2').DataTable({ paging: true, lengthChange: false, searching: true, ordering: true, info: true, autoWidth: false, responsive: true });
      }
    });

    // Confirm before delete links (.confirmation = legacy, .ga-confirm uses its data-confirm text)
    document.querySelectorAll('.confirmation, .ga-confirm').forEach(function (el) {
      el.addEventListener('click', function (e) {
        if (!confirm(el.dataset.confirm || 'Are you sure you want to delete this?')) e.preventDefault();
      });
    });
  </script>
  @yield('script2')
  @stack('scripts')
</body>

</html>
