@extends('layout')

@section('title', 'Manuscript Details')

@section('content')
    @php
        $statusLabels = [0 => 'Accepted', 1 => 'Draft', 2 => 'Published', 3 => 'Rejected'];
        $latestStatus = $manudata->last();
        $currentStatus = $latestStatus ? (int) $latestStatus->status : null;
        $currentStatusLabel = $statusLabels[$currentStatus] ?? 'Under review';
        $submittedFileUrl = $getManufullDetails->file
            ? url('assets/manuscript/' . $getManufullDetails->file)
            : null;
    @endphp

    <section class="grs-section-sm grs-manuscript-page">
        <div class="container">
            <div class="grs-manuscript-heading">
                <div>
                    <div class="grs-manuscript-eyebrow"><i class="bi bi-shield-check"></i> Submission tracking</div>
                    <h1>Manuscript details</h1>
                    <p>Review your submission information and the latest status updates.</p>
                </div>
                <a href="{{ url('/#track') }}" class="grs-btn grs-btn-outline-light grs-manuscript-back"><i class="bi bi-arrow-left"></i> Track another</a>
            </div>

            <div class="row g-4">
                <div class="col-lg-8">
                    <section class="grs-card grs-manuscript-overview">
                        <div class="grs-card-head"><i class="bi bi-file-earmark-text-fill"></i> Submission overview</div>
                        <div class="grs-card-body p-4">
                            <div class="grs-manuscript-id-row">
                                <div>
                                    <span class="grs-manuscript-label">Manuscript ID</span>
                                    <strong class="grs-manuscript-id">{{ $getManufullDetails->muuid }}</strong>
                                </div>
                                <span class="grs-manuscript-status status-{{ $currentStatus }}"><i class="bi bi-circle-fill"></i>{{ $currentStatusLabel }}</span>
                            </div>
                            <div class="grs-manuscript-title-block">
                                <span class="grs-manuscript-label">Manuscript title</span>
                                <h2>{{ $getManufullDetails->manuscript ?: 'Title not available' }}</h2>
                            </div>
                            <div class="grs-manuscript-meta-grid">
                                <div class="grs-manuscript-meta-item">
                                    <i class="bi bi-journal-richtext"></i>
                                    <div><span>Journal</span><strong>{{ $getManufullDetails->journal ?: '—' }}</strong></div>
                                </div>
                                <div class="grs-manuscript-meta-item">
                                    <i class="bi bi-person-fill"></i>
                                    <div><span>Author</span><strong>{{ $getManufullDetails->author ?: '—' }}</strong></div>
                                </div>
                                <div class="grs-manuscript-meta-item">
                                    <i class="bi bi-bookmark-fill"></i>
                                    <div><span>Article type</span><strong>{{ $getManufullDetails->type ?: '—' }}</strong></div>
                                </div>
                                <div class="grs-manuscript-meta-item">
                                    <i class="bi bi-send-fill"></i>
                                    <div><span>Submission mode</span><strong>{{ $getManufullDetails->mode ?: '—' }}</strong></div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="grs-card grs-manuscript-history">
                        <div class="grs-card-head"><i class="bi bi-clock-history"></i> Status history</div>
                        @if ($manudata->isNotEmpty())
                            <div class="grs-card-body p-4">
                                <ol class="grs-manuscript-timeline">
                                    @foreach ($manudata as $item)
                                        @php $itemStatus = (int) $item->status; @endphp
                                        <li class="{{ $loop->last ? 'is-latest' : '' }}">
                                            <span class="grs-manuscript-timeline-dot status-{{ $itemStatus }}"><i class="bi bi-check-lg"></i></span>
                                            <div class="grs-manuscript-timeline-content">
                                                <div class="grs-manuscript-timeline-top">
                                                    <strong>{{ $statusLabels[$itemStatus] ?? 'Under review' }}</strong>
                                                    <time>{{ $item->date }}</time>
                                                </div>
                                                @if ($loop->last)<p class="mb-0">Latest update for this submission.</p>@endif
                                            </div>
                                        </li>
                                    @endforeach
                                </ol>
                            </div>
                        @else
                            <div class="grs-card-body text-muted">There are no status updates yet.</div>
                        @endif
                    </section>
                </div>

                <div class="col-lg-4">
                    <section class="grs-card grs-manuscript-file-card">
                        <div class="grs-card-head"><i class="bi bi-paperclip"></i> Submitted file</div>
                        <div class="grs-card-body p-4 text-center">
                            <div class="grs-manuscript-file-icon"><i class="bi bi-file-earmark-arrow-down-fill"></i></div>
                            <h2>{{ $getManufullDetails->file ?: 'File unavailable' }}</h2>
                            <p class="text-muted small">The file attached to this manuscript submission.</p>
                            @if ($submittedFileUrl)
                                <a href="{{ $submittedFileUrl }}" target="_blank" rel="noopener" class="grs-btn grs-btn-navy w-100 justify-content-center"><i class="bi bi-download"></i> View submitted file</a>
                            @endif
                        </div>
                    </section>
                    <div class="grs-manuscript-help"><i class="bi bi-info-circle-fill"></i><p>If you have questions about this submission, contact the journal editorial team and include your manuscript ID.</p></div>
                </div>
            </div>
        </div>
    </section>
@endsection
