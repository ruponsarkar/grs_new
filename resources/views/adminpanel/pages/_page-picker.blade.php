{{-- Grid of editable pages. Expects optional $type (currently open page). --}}
<div class="ga-page-grid">
  @foreach (\App\Http\Controllers\adminPanelController::pageTypes() as $key => [$label, $path])
    <a href="{{ url('addpages/' . $key) }}" class="{{ ($type ?? null) === $key ? 'active' : '' }}"><i class="fas fa-file-alt"></i> {{ $label }}</a>
  @endforeach
</div>
