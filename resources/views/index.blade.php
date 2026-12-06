@extends('layout')
@section('title', 'Home')
@php $S = \App\Support\SiteSettings::class; @endphp
@section('content')

    <!-- ======= Hero ======= -->
    <section class="grs-hero">
        <div class="container">
            <div class="row align-items-center gy-5">
                <div class="col-lg-7">
                    <p class="grs-hero-welcome animate__animated animate__fadeInDown">{{ $S::get('hero_welcome') }}</p>
                    <h1 class="grs-hero-title animate__animated animate__fadeInDown"><span>{{ $S::get('hero_highlight') }}</span> {{ $S::get('hero_title') }}</h1>
                    <div class="grs-hero-sub animate__animated animate__fadeInUp">{!! $S::html('hero_subtitle') !!}</div>
                    <div class="grs-hero-actions animate__animated animate__fadeInUp">
                        <a href="#journals" class="grs-btn grs-btn-gold">Explore Journals <i class="bi bi-arrow-right"></i></a>
                        <a href="{{ url('about') }}" class="grs-btn grs-btn-outline-light">Learn More <i class="bi bi-play-fill"></i></a>
                    </div>
                </div>
                <div class="col-lg-5 d-none d-lg-block">
                    <div class="grs-hero-quote">{!! $S::html('hero_quote') !!}</div>
                    @if ($journals->count())
                        <div class="grs-hero-covers">
                            @foreach ($journals->take(3) as $data)
                                <span class="grs-book"><img src="{{ url('assets/journals/img/' . $data->photo) }}" alt="{{ $data->j_name }}"></span>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <svg class="grs-hero-wave" viewBox="0 0 1440 130" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0,95 C300,125 650,128 950,105 C1150,90 1300,55 1440,20 V130 H0 Z" fill="#f4f7fc" />
            <path d="M760,116 C1000,100 1250,52 1440,4" fill="none" stroke="rgba(255,255,255,.55)" stroke-width="2" vector-effect="non-scaling-stroke" />
            <path d="M560,125 C780,121 880,112 950,101 C1150,85 1300,50 1440,13" fill="none" stroke="#f5b82e" stroke-width="6" vector-effect="non-scaling-stroke" />
        </svg>
    </section>

    <!-- ======= Our Journals ======= -->
    <section class="grs-section pt-2" id="journals">
        <div class="grs-container-wide">
            <div class="grs-heading">
                <h2>{{ $S::get('journals_heading') }}</h2>
                <p>{{ $S::get('journals_subheading') }}</p>
            </div>
            <div class="row g-3">
                @foreach ($journals as $data)
                    <div class="col-md-6 col-xl-3">
                        <div class="grs-journal-card">
                            <span class="grs-book"><img src="{{ url('assets/journals/img/' . $data->photo) }}" alt="{{ $data->j_name }} cover"></span>
                            <div class="grs-jc-body">
                                <h3>{{ $data->j_name }}</h3>
                                @if ($data->issn)
                                    <div class="grs-jc-meta">ISSN: {{ $data->issn }}</div>
                                @endif
                                @if ($data->frequency)
                                    <div class="grs-jc-meta">{{ $data->frequency }}</div>
                                @endif
                                <a href="{{ url('journal-details/' . $data->slug) }}" class="grs-jc-link">View Journal <i class="bi bi-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ======= Why choose + Call for papers ======= -->
    <section class="grs-why-wrap pt-2">
        <div class="container">
            <div class="row g-0 align-items-stretch">
                <div class="col-lg-8 pe-lg-4 pb-4">
                    <div class="grs-heading mb-4">
                        <h2>Why Choose GRS Publisher?</h2>
                    </div>
                    <div class="grs-features">
                        <div class="grs-feature"><i class="bi bi-patch-check-fill"></i><span>High Quality<br>Publication</span></div>
                        <div class="grs-feature"><i class="bi bi-arrow-repeat"></i><span>Rigorous<br>Peer Review</span></div>
                        <div class="grs-feature"><i class="bi bi-unlock-fill"></i><span>Open Access<br>for Everyone</span></div>
                        <div class="grs-feature"><i class="bi bi-lightning-charge-fill"></i><span>Affordable<br>Publication Fee</span></div>
                        <div class="grs-feature"><i class="bi bi-people-fill"></i><span>Dedicated Support<br>for Authors</span></div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="grs-cfp">
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi bi-megaphone grs-cfp-icon"></i>
                            <div>
                                <h3>{{ $S::get('cfp_title') }}</h3>
                                <p>{{ $S::get('cfp_text') }}</p>
                            </div>
                        </div>
                        <div class="ps-lg-5 ms-lg-4">
                            <a href="{{ url('manuscript') }}" class="grs-btn grs-btn-gold">Submit Now <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ======= Stats ======= -->
    <section class="grs-stats">
        <div class="container-fluid px-0">
            <div class="row g-0">
                <div class="col-6 col-lg"><i class="bi bi-journal-bookmark-fill"></i><div><strong>{{ number_format($countJournal) }}</strong><span>Journals</span></div></div>
                <div class="col-6 col-lg"><i class="bi bi-file-earmark-text-fill"></i><div><strong>{{ number_format($countArticle) }}</strong><span>Published Articles</span></div></div>
                <div class="col-6 col-lg"><i class="bi bi-download"></i><div><strong>{{ number_format($countDownload) }}</strong><span>Downloads</span></div></div>
                <div class="col-6 col-lg"><i class="bi bi-globe2"></i><div><strong>{{ number_format($countVisitor) }}</strong><span>Visitors Worldwide</span></div></div>
                <div class="col-12 col-lg-3 grs-stats-tag">{!! $S::html('stats_tagline') !!}</div>
            </div>
        </div>
    </section>

    <!-- ======= Latest articles + side column ======= -->
    <section class="grs-section">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="grs-card">
                        <div class="grs-card-head"><i class="bi bi-file-earmark-richtext-fill"></i> Latest Articles</div>
                        @forelse ($latestArticle as $data)
                            <div class="grs-article">
                                <h4><a href="{{ url('article/' . $data->slug) }}">{{ $data->name }}</a></h4>
                                <div class="grs-article-meta">
                                    <span><i class="bi bi-person-circle"></i>{{ Str::limit($data->aname, 60) }}</span>
                                    @if ($data->designation)
                                        <span><i class="bi bi-tag-fill"></i>{{ $data->designation }}</span>
                                    @endif
                                    @if ($data->page)
                                        <span><i class="bi bi-file-earmark-fill"></i>{{ $data->page }}</span>
                                    @endif
                                    <span><i class="bi bi-download"></i>{{ $data->count }}</span>
                                    @if ($data->doi)
                                        <span><i class="bi bi-link-45deg"></i><a href="{{ $data->doi }}" target="_blank" rel="noopener">{{ $data->doi }}</a></span>
                                    @endif
                                </div>
                                <div class="grs-article-actions">
                                    <a class="grs-chip" data-bs-toggle="collapse" href="#abstract-{{ $data->id }}" role="button" aria-expanded="false" aria-controls="abstract-{{ $data->id }}"><i class="bi bi-text-paragraph"></i> Abstract</a>
                                    <a class="grs-chip" onclick="onDowload({{ $data->id }})" href="{{ url('assets/articles/' . $data->file) }}" download="{{ $data->fileOriginalName ? $data->fileOriginalName : $data->name }}"><i class="bi bi-file-earmark-pdf-fill"></i> PDF</a>
                                    <a class="grs-chip" href="{{ url('article/' . $data->slug) }}"><i class="bi bi-eye-fill"></i> View Article</a>
                                </div>
                                <div class="collapse" id="abstract-{{ $data->id }}">
                                    <div class="mt-2 p-3 rounded" style="background:var(--grs-bg);font-size:.9rem;text-align:justify">{{ $data->abstract }}</div>
                                </div>
                            </div>
                        @empty
                            <div class="grs-card-body text-muted">No articles published yet.</div>
                        @endforelse
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="grs-card grs-track" id="track" style="scroll-margin-top:120px">
                        <div class="grs-card-head"><i class="bi bi-search"></i> Track Your Manuscript</div>
                        <div class="grs-card-body">
                            <form id="searchForm">
                                <input type="text" id="query" placeholder="Enter manuscript ID" class="form-control" required>
                                <button type="submit" class="grs-btn grs-btn-navy grs-btn-sm">Search</button>
                            </form>
                            <div id="result" aria-live="polite" aria-atomic="true"></div>
                        </div>
                    </div>

                    <div class="grs-card">
                        <div class="grs-card-head"><i class="bi bi-bullseye"></i> Mission &amp; Vision</div>
                        <div class="grs-card-body" style="font-size:.9rem;text-align:justify">
                            <p><strong>Our Mission.</strong> {{ $S::get('mission') }}</p>
                            <p class="mb-0"><strong>Our Vision.</strong> {{ $S::get('vision') }}</p>
                        </div>
                    </div>

                    <div class="grs-card">
                        <div class="grs-card-head"><i class="bi bi-unlock-fill"></i> Open Access Policy</div>
                        <div class="grs-card-body" style="font-size:.9rem;text-align:justify">
                            All materials we publish are freely available to read, download, and share, without financial, legal, or technical barriers.
                            <a href="{{ url('OpenAccessPolicy') }}" class="d-block mt-2 fw-semibold">Read the policy <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ======= Indexing ======= -->
    @if ($indexings->count())
        <section class="grs-section pt-0">
            <div class="container">
                <div class="grs-heading">
                    <h2>Indexing &amp; Recognition</h2>
                </div>
                <div class="grs-logos">
                    @foreach ($indexings as $data)
                        @if ($data->link)
                            <a href="{{ $data->link }}" target="_blank" rel="noopener"><img src="{{ url('assets/indexing/img/' . $data->img) }}" alt="Indexing"></a>
                        @else
                            <div><img src="{{ url('assets/indexing/img/' . $data->img) }}" alt="Indexing"></div>
                        @endif
                    @endforeach
                </div>
            </div>
        </section>
    @endif

@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script>
        document.getElementById('searchForm').addEventListener('submit', function (e) {
            e.preventDefault();
            const query = document.getElementById('query').value;
            const resultContainer = document.querySelector('#result');
            const renderMessage = (icon, message, className = '') => {
                resultContainer.replaceChildren();
                const notice = document.createElement('div');
                notice.className = 'grs-track-notice ' + className;
                const symbol = document.createElement('i');
                symbol.className = 'bi ' + icon;
                symbol.setAttribute('aria-hidden', 'true');
                const text = document.createElement('span');
                text.textContent = message;
                notice.append(symbol, text);
                resultContainer.appendChild(notice);
            };

            renderMessage('bi-hourglass-split', 'Looking up your manuscript…', 'is-loading');

            axios.get('/api/search', { params: { query } })
                .then(response => {
                    const result = response.data;
                    if (result && Object.keys(result).length) {
                        const statuses = { 0: 'Accepted', 1: 'Draft', 2: 'Published', 3: 'Rejected' };
                        const status = statuses[result.status] ?? 'Under review';
                        const card = document.createElement('div');
                        card.className = 'grs-track-result';

                        const heading = document.createElement('div');
                        heading.className = 'grs-track-result-head';
                        const title = document.createElement('div');
                        title.className = 'grs-track-result-title';
                        const titleIcon = document.createElement('i');
                        titleIcon.className = 'bi bi-file-earmark-text-fill';
                        const titleText = document.createElement('span');
                        titleText.textContent = 'Manuscript details';
                        title.append(titleIcon, titleText);

                        const badge = document.createElement('span');
                        badge.className = 'grs-track-status status-' + String(result.status);
                        badge.textContent = status;
                        heading.append(title, badge);
                        card.appendChild(heading);

                        const details = document.createElement('dl');
                        details.className = 'grs-track-details';
                        [[ 'Manuscript ID', result.muuid, 'bi-hash' ], [ 'Submitted on', result.date, 'bi-calendar3' ]].forEach(([label, value, icon]) => {
                            const item = document.createElement('div');
                            item.className = 'grs-track-detail';
                            const term = document.createElement('dt');
                            const termIcon = document.createElement('i');
                            termIcon.className = 'bi ' + icon;
                            termIcon.setAttribute('aria-hidden', 'true');
                            term.append(termIcon, document.createTextNode(label));
                            const description = document.createElement('dd');
                            description.textContent = value ?? '—';
                            item.append(term, description);
                            details.appendChild(item);
                        });
                        card.appendChild(details);

                        const link = document.createElement('a');
                        link.href = "{{ url('view-manuscript') }}/" + result.muuid;
                        link.className = 'grs-btn grs-btn-navy grs-btn-sm grs-track-file-link';
                        link.innerHTML = '<i class="bi bi-file-earmark-arrow-down-fill" aria-hidden="true"></i> View submitted file';
                        card.appendChild(link);
                        resultContainer.replaceChildren(card);
                    } else {
                        renderMessage('bi-search', 'No manuscript was found with that ID.', 'is-empty');
                    }
                })
                .catch(error => {
                    console.error('Error fetching search results:', error);
                    renderMessage('bi-exclamation-circle', 'We could not look up the manuscript. Please try again.', 'is-error');
                });
        });

        function onDowload(id) {
            axios.get(`/countDownload/${id}`).catch(error => console.error(error));
        }
    </script>
@endpush
