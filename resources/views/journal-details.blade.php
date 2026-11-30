@extends('layout')

@section('title', $Journal_details->j_name)

@section('content')

    @include('partials.journal-hero', ['journal' => $Journal_details, 'indexed' => $indexing->count() > 0])

    <section class="grs-section-sm">
        <div class="container">
            <div class="row g-4">

                <!-- ======= Dashboard sidebar ======= -->
                <div class="col-lg-3">
                    @include('partials.journal-sidebar', ['journal' => $Journal_details, 'active' => $section, 'tabs' => true])
                </div>

                <div class="col-lg-9">
                    <div class="row g-4">

                        <!-- ======= Journal at a glance ======= -->
                        <div class="col-xl-8">
                            <div class="grs-card h-100">
                                <div class="grs-card-head"><i class="bi bi-clipboard-data-fill"></i> Journal at a Glance</div>
                                <div class="grs-card-body">
                                    <div class="row g-3 align-items-center">
                                        @if ($Journal_details->photo)
                                            <div class="col-sm-4 text-center">
                                                <span class="grs-book"><img src="{{ url('assets/journals/img/' . $Journal_details->photo) }}" alt="Journal cover" style="width:160px;height:215px;object-fit:cover"></span>
                                            </div>
                                        @endif
                                        <div class="{{ $Journal_details->photo ? 'col-sm-8' : 'col-12' }}">
                                            <table class="grs-glance">
                                                <tbody>
                                                    @foreach ([
                                                        'Abbr. Title' => $Journal_details->abbr_title,
                                                        'ISSN (Online)' => $Journal_details->issn,
                                                        'Subject Area' => $Journal_details->subject,
                                                        'Frequency' => $Journal_details->frequency,
                                                        'Format' => $Journal_details->format,
                                                        'Language' => $Journal_details->language,
                                                        'Chief Editor' => $Journal_details->chief_editor,
                                                        'Publisher' => $Journal_details->publisher,
                                                        'Country of Origin' => $Journal_details->country_of_origin,
                                                    ] as $label => $value)
                                                        @if ($value)
                                                            <tr><th>{{ $label }}</th><td>{{ $value }}</td></tr>
                                                        @endif
                                                    @endforeach
                                                    <tr><th>Email</th><td><a href="mailto:{{ \App\Support\SiteSettings::get('contact_email') }}">{{ \App\Support\SiteSettings::get('contact_email') }}</a></td></tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="grs-mini-stats mt-3" style="grid-template-columns:repeat(auto-fit,minmax(120px,1fr))">
                                        @if ($Journal_details->starting_year)
                                            <div class="grs-mini-stat"><small>Since</small><strong>{{ $Journal_details->starting_year }}</strong></div>
                                        @endif
                                        <div class="grs-mini-stat"><small>Volumes</small><strong>{{ $volume->count() }}</strong></div>
                                        <div class="grs-mini-stat"><small>Open Access</small><strong>Yes</strong></div>
                                        <div class="grs-mini-stat"><small>Peer Reviewed</small><strong>Yes</strong></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ======= Impact factor + certificate ======= -->
                        <div class="col-xl-4">
                            <div class="grs-card">
                                <div class="grs-card-head"><i class="bi bi-trophy-fill"></i> Impact Factor Details</div>
                                @if ($impact->count())
                                    <ul class="grs-impact-list">
                                        @foreach ($impact as $item)
                                            <li><a href="{{ $item->link }}" target="_blank" rel="noopener">{{ $item->name }} <i class="bi bi-box-arrow-up-right"></i></a></li>
                                        @endforeach
                                    </ul>
                                @else
                                    <div class="grs-card-body text-muted small">Impact factor details will be updated soon.</div>
                                @endif
                            </div>
                            @if ($certificates->count())
                                <div class="grs-card">
                                    <div class="grs-card-head"><i class="bi bi-award-fill"></i> Impact Factor Certificate</div>
                                    <div class="grs-card-body">
                                        <a class="grs-cert" href="{{ url('assets/certificate/' . $certificates->first()->file) }}" target="_blank">
                                            <img src="{{ url('assets/certificate/' . $certificates->first()->file) }}" alt="Certificate">
                                        </a>
                                        @if ($certificates->count() > 1)
                                            <button class="grs-btn grs-btn-navy grs-btn-sm w-100 justify-content-center mt-3" type="button" data-grs-open-tab="certificates">View all certificates <i class="bi bi-arrow-right"></i></button>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- ======= Indexed & abstracted ======= -->
                        @if ($indexing->count())
                            <div class="col-12">
                                <div class="grs-card">
                                    <div class="grs-card-head"><i class="bi bi-stack"></i> Indexed &amp; Abstracted In</div>
                                    <div class="grs-card-body">
                                        <div class="grs-logos">
                                            @foreach ($indexing as $index)
                                                <a href="{{ $index->link ?: '#' }}" target="_blank" rel="noopener"><img src="{{ url('assets/indexing/img/' . $index->img) }}" alt="Indexing"></a>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- ======= Tab content ======= -->
                        <div class="col-12" id="journal-panels">
                            <div class="grs-card grs-panel">
                                <div class="grs-card-body p-4">
                                    <div class="tab-content">

                                        <div class="tab-pane fade {{ $section === 'aims-scope' ? 'show active' : '' }}" id="tab-aim" role="tabpanel">
                                            <h3>Aims &amp; Scope</h3>
                                            <div class="grs-prose">{!! $Journal_details->aim_and_scope !!}</div>
                                        </div>

                                        <div class="tab-pane fade {{ $section === 'editorial-board' ? 'show active' : '' }}" id="tab-board" role="tabpanel">
                                            <h3>Editorial Board</h3>
                                            @if ($Chief_editors->count())
                                                <div class="grs-sub-title">EDITOR-IN-CHIEF</div>
                                                <div class="row g-3 justify-content-center mb-4">
                                                    @foreach ($Chief_editors as $data)
                                                        <div class="col-md-6 col-lg-5">@include('partials.editor-card', ['data' => $data])</div>
                                                    @endforeach
                                                </div>
                                            @endif
                                            @if ($ass_editors->count())
                                                <div class="grs-sub-title">ASSOCIATE EDITORIAL BOARD</div>
                                                <div class="row g-3">
                                                    @foreach ($ass_editors as $data)
                                                        <div class="col-md-6 col-xl-4">@include('partials.editor-card', ['data' => $data])</div>
                                                    @endforeach
                                                </div>
                                            @endif
                                            @if (!$Chief_editors->count() && !$ass_editors->count())
                                                <p class="text-muted">Editorial board details will be updated soon.</p>
                                            @endif
                                        </div>

                                        <div class="tab-pane fade {{ $section === 'archives' ? 'show active' : '' }}" id="tab-archives" role="tabpanel">
                                            <h3>Archives</h3>
                                            <div class="grs-vol-list">
                                                @forelse ($volume as $data)
                                                    <a href="{{ url('all_issues/' . $data->id) }}"><i class="bi bi-folder2-open"></i> {{ $data->name }}</a>
                                                @empty
                                                    <p class="text-muted">No volumes published yet.</p>
                                                @endforelse
                                            </div>
                                        </div>

                                        <div class="tab-pane fade {{ $section === 'indexing' ? 'show active' : '' }}" id="tab-indexing" role="tabpanel">
                                            <h3>Indexing</h3>
                                            @if ($indexing->count())
                                                <div class="grs-logos">
                                                    @foreach ($indexing as $index)
                                                        <a href="{{ $index->link ?: '#' }}" target="_blank" rel="noopener"><img src="{{ url('assets/indexing/img/' . $index->img) }}" alt="Indexing"></a>
                                                    @endforeach
                                                </div>
                                            @else
                                                <p class="text-muted">Indexing details will be updated soon.</p>
                                            @endif
                                        </div>

                                        <div class="tab-pane fade {{ $section === 'impact-factor' ? 'show active' : '' }}" id="tab-impact" role="tabpanel">
                                            <h3>Impact Factor</h3>
                                            @if ($impact->count())
                                                <ul class="grs-impact-list border rounded">
                                                    @foreach ($impact as $item)
                                                        <li><a href="{{ $item->link }}" target="_blank" rel="noopener">{{ $item->name }} <i class="bi bi-box-arrow-up-right"></i></a></li>
                                                    @endforeach
                                                </ul>
                                            @else
                                                <p class="text-muted">Impact factor details will be updated soon.</p>
                                            @endif
                                        </div>

                                        <div class="tab-pane fade {{ $section === 'certificates' ? 'show active' : '' }}" id="tab-cert" role="tabpanel">
                                            <h3>Certificates</h3>
                                            <div class="row g-3">
                                                @forelse ($certificates as $item)
                                                    <div class="col-sm-6 col-lg-4">
                                                        <a class="grs-cert" href="{{ url('assets/certificate/' . $item->file) }}" target="_blank"><img src="{{ url('assets/certificate/' . $item->file) }}" alt="Certificate"></a>
                                                    </div>
                                                @empty
                                                    <p class="text-muted">No certificates yet.</p>
                                                @endforelse
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
    <script>
        (function () {
            var panels = document.getElementById('journal-panels');
            var links = document.querySelectorAll('.grs-dash [data-grs-section]');
            var fromHistory = false;

            function linkFor(section) {
                return document.querySelector('.grs-dash [data-grs-section="' + section + '"]');
            }

            // Section from the current URL: /journal-details/{slug}/{section}
            function sectionFromUrl() {
                var last = window.location.pathname.replace(/\/+$/, '').split('/').pop();
                return linkFor(last) ? last : 'aims-scope';
            }

            links.forEach(function (link) {
                link.addEventListener('shown.bs.tab', function () {
                    if (!fromHistory && link.href !== window.location.href) {
                        history.pushState({ section: link.dataset.grsSection }, '', link.href);
                    }
                    fromHistory = false;
                    panels.scrollIntoView({ behavior: 'smooth', block: 'start' });
                });
            });

            // Back / forward buttons switch the tab too
            window.addEventListener('popstate', function () {
                var link = linkFor(sectionFromUrl());
                if (link && !link.classList.contains('active')) {
                    fromHistory = true;
                    bootstrap.Tab.getOrCreateInstance(link).show();
                }
            });

            // Buttons elsewhere on the page that open a section
            document.querySelectorAll('[data-grs-open-tab]').forEach(function (el) {
                el.addEventListener('click', function () {
                    var link = linkFor(el.getAttribute('data-grs-open-tab'));
                    if (link) bootstrap.Tab.getOrCreateInstance(link).show();
                });
            });

            // Opened directly on a section URL: scroll to its content
            if (sectionFromUrl() !== 'aims-scope') {
                window.addEventListener('load', function () {
                    panels.scrollIntoView({ block: 'start' });
                });
            }
        })();
    </script>
@endpush
