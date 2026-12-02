{{-- Header + tab bar for one journal's admin pages. Expects $journal, $active (details|impact|certificates|indexing|volumes) --}}
<div class="ga-card ga-journal-head">
  <div class="ga-jh-main">
    @if (!empty($journal->photo))
      <img src="{{ url('assets/journals/img/' . $journal->photo) }}" alt="" class="ga-jh-cover">
    @endif
    <div class="min-w-0">
      <div class="ga-jh-crumb"><a href="{{ url('Checkjournals') }}">Journals</a> &rsaquo; {{ $journal->abbr_title ?: 'Journal' }}</div>
      <h2 class="ga-jh-title">{{ $journal->j_name }}</h2>
      <div class="ga-jh-meta">
        @if ($journal->issn)<span>ISSN {{ $journal->issn }}</span>@endif
        @if (isset($journal->active))
          <span class="ga-pill {{ $journal->active ? 'ga-pill-accepted' : 'ga-pill-rejected' }}">{{ $journal->active ? 'Live' : 'Hidden' }}</span>
        @endif
        @if ($journal->slug)
          <a href="{{ url('journal-details/' . $journal->slug) }}" target="_blank"><i class="fas fa-external-link-alt"></i> View on website</a>
        @endif
      </div>
    </div>
  </div>
  <nav class="ga-subtabs">
    @foreach ([
      'details' => ['Details', 'fa-pen', 'update-journals/' . $journal->j_id],
      'impact' => ['Impact Factor', 'fa-trophy', 'impact/' . $journal->j_id],
      'certificates' => ['Certificates', 'fa-certificate', 'certificate/' . $journal->j_id],
      'indexing' => ['Indexing', 'fa-chart-bar', 'indexingList/' . $journal->j_id],
      'volumes' => ['Volumes & Issues', 'fa-layer-group', 'add-volume?journal=' . $journal->j_id],
      'editors' => ['Editorial Board', 'fa-users', 'addEditors?journal=' . $journal->j_id],
    ] as $key => [$label, $icon, $path])
      <a href="{{ url($path) }}" class="{{ $active === $key ? 'active' : '' }}"><i class="fas {{ $icon }}"></i> {{ $label }}</a>
    @endforeach
  </nav>
</div>
