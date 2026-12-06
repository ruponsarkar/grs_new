@extends('layout')

@section('title', $issue->name . ' | ' . $Journal_details->j_name)

@section('content')

    @include('partials.journal-hero', [
        'journal' => $Journal_details,
        'indexed' => $indexed,
        'crumbs' => [
            'Archives' => url('journal-details/' . $Journal_details->slug . '/archives'),
            $volume->name => url('all_issues/' . $volume->id),
            $issue->name => null,
        ],
    ])

    <section class="grs-section-sm">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-3">
                    @include('partials.journal-sidebar', ['journal' => $Journal_details, 'active' => 'archives'])
                </div>

                <div class="col-lg-9">
                    <div class="grs-card">
                        <div class="grs-card-head">
                            <i class="bi bi-file-earmark-richtext-fill"></i> {{ $volume->name }} &middot; {{ $issue->name }}
                            <span class="ms-auto small fw-normal">{{ $article->count() }} {{ Str::plural('article', $article->count()) }}</span>
                        </div>
                        @forelse ($article as $key => $data)
                            <div class="grs-article">
                                <h4><span class="grs-article-no">{{ $key + 1 }}</span><a href="{{ url('article/' . $data->slug) }}">{{ $data->name }}</a></h4>
                                <div class="grs-article-meta">
                                    <span><i class="bi bi-person-circle"></i>{{ $data->aname }}</span>
                                    @if ($data->article_type ?? $data->designation)
                                        <span><i class="bi bi-tag-fill"></i>{{ $data->article_type ?? $data->designation }}</span>
                                    @endif
                                    @if ($data->page)
                                        <span><i class="bi bi-file-earmark-fill"></i>Pages {{ $data->page }}</span>
                                    @endif
                                    <span><i class="bi bi-download"></i>{{ $data->count }}</span>
                                    @if ($data->doi)
                                        <span><i class="bi bi-link-45deg"></i><a href="{{ $data->doi }}" target="_blank" rel="noopener">{{ $data->doi }}</a></span>
                                    @endif
                                </div>
                                <div class="grs-article-actions">
                                    @if ($data->abstract)
                                        <a class="grs-chip" data-bs-toggle="collapse" href="#abstract-{{ $data->id }}" role="button" aria-expanded="false" aria-controls="abstract-{{ $data->id }}"><i class="bi bi-text-paragraph"></i> Abstract</a>
                                    @endif
                                    @if ($data->file)
                                        <a class="grs-chip" onclick="onDowload({{ $data->id }})" href="{{ url('assets/articles/' . $data->file) }}" download="{{ $data->fileOriginalName ? $data->fileOriginalName : $data->name }}"><i class="bi bi-file-earmark-pdf-fill"></i> PDF</a>
                                    @endif
                                    <a class="grs-chip" href="{{ url('article/' . $data->slug) }}"><i class="bi bi-eye-fill"></i> View Article</a>
                                </div>
                                @if ($data->abstract)
                                    <div class="collapse" id="abstract-{{ $data->id }}">
                                        <div class="mt-2 p-3 rounded" style="background:var(--grs-bg);font-size:.9rem;text-align:justify">{{ $data->abstract }}</div>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <div class="grs-card-body text-muted">No articles have been published in this issue yet.</div>
                        @endforelse
                    </div>

                    @if ($otherIssues->count() > 1)
                        <div class="grs-card">
                            <div class="grs-card-head"><i class="bi bi-journal-text"></i> Other Issues in {{ $volume->name }}</div>
                            <div class="grs-card-body">
                                <div class="grs-vol-list">
                                    @foreach ($otherIssues as $i)
                                        <a href="{{ url('issues/' . $i->id) }}" class="{{ $i->id == $issue->id ? 'active' : '' }}">{{ $i->name }}</a>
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

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script>
        function onDowload(id) {
            axios.get(`/countDownload/${id}`).catch(error => console.error(error));
        }
    </script>
@endpush
