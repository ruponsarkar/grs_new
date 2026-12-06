@extends('layout')

@section('title', $volume->name . ' | ' . $Journal_details->j_name)

@section('content')

    @include('partials.journal-hero', [
        'journal' => $Journal_details,
        'indexed' => $indexed,
        'crumbs' => [
            'Archives' => url('journal-details/' . $Journal_details->slug . '/archives'),
            $volume->name => null,
        ],
    ])

    <section class="grs-section-sm">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-3">
                    @include('partials.journal-sidebar', ['journal' => $Journal_details, 'active' => 'archives'])
                </div>
                
                <div class="col-lg-9">
                    <div class="grs-card grs-panel">
                       
                        <div class="grs-card-head"><i class="bi bi-folder2-open"></i> {{ $volume->name }}</div>
                        <div class="grs-card-body p-4">
                            <h3>Issues in this Volume</h3>
                            @if ($issues->count())
                                <div class="grs-issue-grid">
                                    @foreach ($issues as $data)
                                        <a class="grs-issue-tile" href="{{ url('issues/' . $data->id) }}">
                                            <i class="bi bi-journal-text"></i>
                                            <span>
                                                <strong>{{ $data->name }}</strong>
                                                <small>{{ $volume->name }}</small>
                                            </span>
                                            <i class="bi bi-arrow-right-short"></i>
                                        </a>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-muted mb-0">No issues have been published in this volume yet.</p>
                            @endif
                        </div>
                    </div>

                    @if ($volumes->count() > 1)
                        <div class="grs-card">
                            <div class="grs-card-head"><i class="bi bi-archive-fill"></i> All Volumes</div>
                            <div class="grs-card-body">
                                <div class="grs-vol-list">
                                    @foreach ($volumes as $v)
                                        <a href="{{ url('all_issues/' . $v->id) }}" class="{{ $v->id == $volume->id ? 'active' : '' }}"><i class="bi bi-folder2-open"></i> {{ $v->name }}</a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

@endsection
