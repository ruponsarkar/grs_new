@extends('adminpanel/layout')

@section('title', 'Journals')
@section('breadcrumb', 'Journals')

@section('content')

<div class="ga-toolbar">
  <div class="ga-search"><i class="fas fa-search"></i><input type="search" class="form-control" id="jSearch" placeholder="Search journals…"></div>
  <div class="ga-tabs" id="jFilter">
    <button type="button" class="active" data-f="all">All <span>{{ $journal->count() }}</span></button>
    <button type="button" data-f="1">Live <span>{{ $journal->where('active', 1)->count() }}</span></button>
    <button type="button" data-f="0">Hidden <span>{{ $journal->where('active', '!=', 1)->count() }}</span></button>
  </div>
  <a href="{{ url('journalForm') }}" class="btn ga-btn-gold ms-auto"><i class="fas fa-plus me-1"></i> Add journal</a>
</div>

@if ($journal->count())
  <div class="ga-jgrid" id="jGrid">
    @foreach ($journal as $j)
      <div class="ga-card ga-jcard {{ $j->active ? '' : 'is-hidden' }}" data-active="{{ $j->active ? 1 : 0 }}" data-text="{{ strtolower($j->j_name . ' ' . $j->abbr_title . ' ' . $j->issn) }}">
        <div class="ga-jcard-top">
          <img src="{{ url('assets/journals/img/' . $j->photo) }}" alt="" onerror="this.style.visibility='hidden'">
          <div class="min-w-0">
            <span class="ga-pill {{ $j->active ? 'ga-pill-accepted' : 'ga-pill-rejected' }}">{{ $j->active ? 'Live' : 'Hidden' }}</span>
            <h3>{{ $j->j_name }}</h3>
            <div class="small text-muted">
              {{ $j->abbr_title }}@if ($j->abbr_title && $j->issn) &middot; @endif{{ $j->issn ? 'ISSN ' . $j->issn : '' }}
            </div>
            @if ($j->chief_editor)
              <div class="small text-muted mt-1"><i class="fas fa-user-tie me-1"></i>{{ $j->chief_editor }}</div>
            @endif
          </div>
        </div>
        <div class="ga-jcard-stats">
          <a href="{{ url('add-volume?journal=' . $j->j_id) }}"><strong>{{ $volumes[$j->j_id] ?? 0 }}</strong><span>Volumes</span></a>
          <a href="{{ url('add-volume?journal=' . $j->j_id) }}"><strong>{{ $articles[$j->j_id] ?? 0 }}</strong><span>Articles</span></a>
          <a href="{{ url('addEditors?journal=' . $j->j_id) }}"><strong>{{ $editors[$j->j_id] ?? 0 }}</strong><span>Editors</span></a>
        </div>
        <div class="ga-jcard-actions">
          <a href="{{ url('update-journals/' . $j->j_id) }}" class="btn btn-sm btn-primary"><i class="fas fa-pen me-1"></i> Manage</a>
          <a href="{{ url('impact/' . $j->j_id) }}" class="btn btn-sm btn-outline-secondary" title="Impact factor"><i class="fas fa-trophy"></i></a>
          <a href="{{ url('certificate/' . $j->j_id) }}" class="btn btn-sm btn-outline-secondary" title="Certificates"><i class="fas fa-certificate"></i></a>
          <a href="{{ url('indexingList/' . $j->j_id) }}" class="btn btn-sm btn-outline-secondary" title="Indexing"><i class="fas fa-chart-bar"></i></a>
          @if ($j->slug)
            <a href="{{ url('journal-details/' . $j->slug) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="View on website"><i class="fas fa-external-link-alt"></i></a>
          @endif
          @if ($j->active)
            <a href="{{ url('delete-journals/' . $j->j_id) }}" class="btn btn-sm btn-outline-danger ms-auto ga-confirm" data-confirm="Hide &quot;{{ $j->j_name }}&quot; from the website? You can restore it later." title="Hide from website"><i class="fas fa-eye-slash"></i></a>
          @else
            <a href="{{ url('restore-journal/' . $j->j_id) }}" class="btn btn-sm btn-outline-success ms-auto" title="Restore"><i class="fas fa-undo me-1"></i> Restore</a>
          @endif
        </div>
      </div>
    @endforeach
  </div>
  <div class="ga-empty d-none" id="jNone"><i class="fas fa-search"></i>No journals match.</div>
@else
  <div class="ga-card"><div class="ga-empty"><i class="fas fa-book"></i>No journals yet. <a href="{{ url('journalForm') }}">Add the first one</a>.</div></div>
@endif

@endsection

@push('scripts')
<script>
  (function () {
    var cards = document.querySelectorAll('.ga-jcard'), f = 'all', q = '';
    function apply() {
      var n = 0;
      cards.forEach(function (c) {
        var ok = (f === 'all' || c.dataset.active === f) && (!q || c.dataset.text.indexOf(q) !== -1);
        c.style.display = ok ? '' : 'none'; if (ok) n++;
      });
      var none = document.getElementById('jNone'); if (none) none.classList.toggle('d-none', n > 0);
    }
    document.querySelectorAll('#jFilter button').forEach(function (b) {
      b.addEventListener('click', function () {
        document.querySelectorAll('#jFilter button').forEach(function (x) { x.classList.remove('active'); });
        b.classList.add('active'); f = b.dataset.f; apply();
      });
    });
    var s = document.getElementById('jSearch');
    s.addEventListener('input', function () { q = s.value.trim().toLowerCase(); apply(); });
  })();
</script>
@endpush
