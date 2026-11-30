@extends('adminpanel/layout')

@section('title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@php
    $statusTone = ['New' => 'new', 'Draft' => 'draft', 'Accepted' => 'accepted', 'Published' => 'published', 'Rejected' => 'rejected'];
    $statusColor = ['New' => '#1d5fbf', 'Draft' => '#e2a10f', 'Accepted' => '#1f9d63', 'Published' => '#0b2a5b', 'Rejected' => '#d64541'];
    $statusLabel = function ($s) {
        if ($s === null || $s === '') return 'New';
        return [0 => 'Accepted', 1 => 'Draft', 2 => 'Published', 3 => 'Rejected'][(int) $s] ?? 'New';
    };
    $msTotal = max(1, array_sum($manuscriptStatus));
    $maxVisit = max(1, max($visits ?: [0]));
@endphp

@section('content')

    <div class="ga-welcome">
        <div>
            <h2>Welcome back{{ !empty($adminUser) ? ', ' . $adminUser : '' }}</h2>
            <p>
                @if ($manuscriptStatus['New'] > 0)
                    You have <strong class="text-white">{{ $manuscriptStatus['New'] }} new {{ Str::plural('manuscript', $manuscriptStatus['New']) }}</strong> waiting for review.
                @else
                    All submitted manuscripts have been reviewed.
                @endif
            </p>
        </div>
        <div class="ga-quick">
            <a href="{{ url('all-manuscript') }}" class="btn ga-btn-gold"><i class="fas fa-file-alt me-1"></i> Review manuscripts</a>
            <a href="{{ url('add-volume') }}" class="btn ga-btn-ghost"><i class="fas fa-plus me-1"></i> Add issue / article</a>
            <a href="{{ url('site-settings') }}" class="btn ga-btn-ghost"><i class="fas fa-sliders-h me-1"></i> Site settings</a>
        </div>
    </div>

    <!-- Stat tiles -->
    <div class="row g-3 mb-2">
        @foreach ([
            ['Journals', $stats['journals'], 'fa-book', 'navy', url('Checkjournals')],
            ['Published Articles', $stats['articles'], 'fa-file-alt', 'blue', url('add-volume')],
            ['Downloads', $stats['downloads'], 'fa-download', 'green', null],
            ['Site Visits', $stats['visitors'], 'fa-globe-asia', 'purple', null],
            ['Manuscripts', $stats['manuscripts'], 'fa-inbox', 'gold', url('all-manuscript')],
            ['Editor Requests', $stats['editors'], 'fa-user-plus', 'blue', url('receive-editors')],
            ['Reviewer Requests', $stats['reviewers'], 'fa-user-check', 'green', url('receive-reviewers')],
            ['Volumes', $stats['volumes'], 'fa-layer-group', 'red', url('add-volume')],
        ] as [$label, $value, $icon, $tone, $link])
            <div class="col-sm-6 col-xl-3">
                <div class="ga-card mb-0 h-100">
                    <div class="ga-stat">
                        <span class="ga-stat-icon ga-tone-{{ $tone }}"><i class="fas {{ $icon }}"></i></span>
                        <div>
                            <strong>{{ number_format($value) }}</strong>
                            <span>{{ $label }}</span>
                            @if ($link)
                                <div><a href="{{ $link }}">View &rarr;</a></div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-3 mt-1">
        <!-- Visits chart -->
        <div class="col-xl-8">
            <div class="ga-card h-100">
                <div class="ga-card-head"><h2><i class="fas fa-chart-line"></i>Site visits &middot; last 14 days</h2>
                    @if ($visits)
                        <span class="ms-auto small text-muted">{{ number_format(array_sum($visits)) }} total</span>
                    @endif
                </div>
                <div class="ga-card-body">
                    @if ($visits)
                        <div class="ga-bars">
                            @foreach ($visits as $day => $count)
                                <div title="{{ \Carbon\Carbon::parse($day)->format('D, d M') }}: {{ $count }} visits">
                                    <b style="height: {{ max(2, round($count / $maxVisit * 100)) }}%" data-v="{{ $count ?: '' }}"></b>
                                    <small>{{ \Carbon\Carbon::parse($day)->format('d M') }}</small>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="ga-empty"><i class="fas fa-chart-area"></i>Visit history isn't available yet.</div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Manuscript status -->
        <div class="col-xl-4">
            <div class="ga-card h-100">
                <div class="ga-card-head"><h2><i class="fas fa-tasks"></i>Manuscripts by status</h2></div>
                <div class="ga-card-body">
                    <div class="ga-split">
                        @foreach ($manuscriptStatus as $label => $count)
                            @if ($count)
                                <span style="width: {{ $count / $msTotal * 100 }}%; background: {{ $statusColor[$label] }}" title="{{ $label }}: {{ $count }}"></span>
                            @endif
                        @endforeach
                    </div>
                    <ul class="ga-legend">
                        @foreach ($manuscriptStatus as $label => $count)
                            <li><i style="background: {{ $statusColor[$label] }}"></i>{{ $label }}<b>{{ $count }}</b></li>
                        @endforeach
                    </ul>
                    <a href="{{ url('all-manuscript') }}" class="btn btn-primary btn-sm w-100 mt-3">Manage manuscripts</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mt-1">
        <!-- Recent manuscripts -->
        <div class="col-xl-8">
            <div class="ga-card h-100">
                <div class="ga-card-head"><h2><i class="fas fa-inbox"></i>Recent submissions</h2>
                    <div class="ga-head-actions"><a href="{{ url('all-manuscript') }}" class="btn btn-sm btn-outline-secondary">View all</a></div>
                </div>
                @if ($recentManuscripts->count())
                    <div class="ga-table-wrap">
                        <table class="table table-hover">
                            <thead><tr><th>ID</th><th>Title</th><th>Author</th><th>Journal</th><th>Status</th></tr></thead>
                            <tbody>
                                @foreach ($recentManuscripts as $m)
                                    @php $label = $statusLabel($m->status); @endphp
                                    <tr>
                                        <td class="text-nowrap"><a href="{{ url('viewer/' . $m->m_id) }}">{{ $m->muuid }}</a></td>
                                        <td style="max-width: 280px"><div class="ga-ellipsis" title="{{ $m->manuscript }}">{{ $m->manuscript }}</div></td>
                                        <td class="text-nowrap">{{ Str::limit($m->author, 24) }}</td>
                                        <td style="max-width: 200px"><div class="ga-ellipsis" title="{{ $m->journal }}">{{ $m->journal }}</div></td>
                                        <td><span class="ga-pill ga-pill-{{ $statusTone[$label] }}">{{ $label }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="ga-empty"><i class="fas fa-inbox"></i>No manuscripts submitted yet.</div>
                @endif
            </div>
        </div>

        <!-- Top articles -->
        <div class="col-xl-4">
            <div class="ga-card h-100">
                <div class="ga-card-head"><h2><i class="fas fa-fire"></i>Most downloaded</h2></div>
                @if ($topArticles->count())
                    <ul class="ga-list">
                        @foreach ($topArticles as $i => $a)
                            <li>
                                <span class="ga-rank">{{ $i + 1 }}</span>
                                <a class="ga-ellipsis" href="{{ url('article/' . $a->slug) }}" target="_blank" title="{{ $a->name }}">{{ $a->name }}</a>
                                <span class="text-muted small text-nowrap"><i class="fas fa-download"></i> {{ number_format($a->count) }}</span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="ga-empty"><i class="fas fa-file-alt"></i>No published articles yet.</div>
                @endif
            </div>
        </div>
    </div>

    <!-- Journals overview -->
    <div class="ga-card mt-3">
        <div class="ga-card-head"><h2><i class="fas fa-book"></i>Journals overview</h2>
            <div class="ga-head-actions"><a href="{{ url('journalForm') }}" class="btn btn-sm btn-primary"><i class="fas fa-plus me-1"></i> Add journal</a></div>
        </div>
        <div class="ga-table-wrap">
            <table class="table table-hover">
                <thead><tr><th>Journal</th><th class="text-center">Volumes</th><th class="text-center">Published articles</th><th class="text-center">Downloads</th><th>Status</th><th class="text-end">Manage</th></tr></thead>
                <tbody>
                    @forelse ($journalStats as $j)
                        <tr>
                            <td><strong>{{ $j->j_name }}</strong></td>
                            <td class="text-center">{{ $j->volumes }}</td>
                            <td class="text-center">{{ $j->articles }}</td>
                            <td class="text-center">{{ number_format($j->downloads) }}</td>
                            <td>
                                @if ($j->active)
                                    <span class="ga-pill ga-pill-accepted">Live</span>
                                @else
                                    <span class="ga-pill ga-pill-rejected">Hidden</span>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ url('update-journals/' . $j->j_id) }}" class="btn btn-sm btn-outline-secondary" title="Edit"><i class="fas fa-edit"></i></a>
                                <a href="{{ url('impact/' . $j->j_id) }}" class="btn btn-sm btn-outline-secondary" title="Impact factor"><i class="fas fa-trophy"></i></a>
                                <a href="{{ url('certificate/' . $j->j_id) }}" class="btn btn-sm btn-outline-secondary" title="Certificates"><i class="fas fa-certificate"></i></a>
                                @if ($j->slug)
                                    <a href="{{ url('journal-details/' . $j->slug) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="View on site"><i class="fas fa-external-link-alt"></i></a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><div class="ga-empty"><i class="fas fa-book"></i>No journals yet.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
