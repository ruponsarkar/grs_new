{{--
    Journal dashboard sidebar. Every item is a real link to /journal-details/{slug}/{section}.
    Expects: $journal, $active (section key)
    Optional: $tabs = true on the journal page itself, so items switch tabs in place (URL is still updated).
--}}
@php
    $items = [
        'aims-scope'      => ['About Journal',   'bi-info-circle-fill',   'tab-aim'],
        'current-issue'   => ['Current Issue',   'bi-journal-check',      'tab-current-issue'],
        'editorial-board' => ['Editorial Board', 'bi-people-fill',        'tab-board'],
        'archives'        => ['Archives',        'bi-archive-fill',       'tab-archives'],
        'indexing'        => ['Indexing',        'bi-bar-chart-line-fill','tab-indexing'],
        'impact-factor'   => ['Impact Factor',   'bi-graph-up-arrow',     'tab-impact'],
        'certificates'    => ['Certificates',    'bi-patch-check-fill',   'tab-cert'],
    ];
    $tabs = $tabs ?? false;
@endphp
<div class="grs-card grs-dash">
    <div class="grs-card-head"><i class="bi bi-journal-richtext"></i> Journal Dashboard</div>
    <div class="nav flex-column" @if ($tabs) role="tablist" @endif>
        @foreach ($items as $key => [$label, $icon, $tabId])
            <a class="nav-link {{ $active === $key ? 'active' : '' }}"
               href="{{ url('journal-details/' . $journal->slug . ($key === 'aims-scope' ? '' : '/' . $key)) }}"
               @if ($tabs) data-bs-toggle="tab" data-bs-target="#{{ $tabId }}" role="tab" data-grs-section="{{ $key }}" @endif>
                <i class="bi {{ $icon }}"></i> {{ $label }} <i class="bi bi-chevron-right"></i>
            </a>
        @endforeach
        <a class="grs-dash-link {{ request()->is('submission-guidelines', 'authorGuidlines') ? 'active' : '' }}" href="{{ url('submission-guidelines') }}"><i class="bi bi-pencil-square"></i> Submission Guidelines <i class="bi bi-chevron-right"></i></a>
        <a class="grs-dash-link" href="{{ url('about') }}"><i class="bi bi-bank2"></i> Publisher Details <i class="bi bi-chevron-right"></i></a>
    </div>
    <a class="grs-dash-foot" href="{{ url('manuscript') }}?journal={{ $journal->j_id }}"><i class="bi bi-send-fill"></i> Submit Your Manuscript</a>
</div>
