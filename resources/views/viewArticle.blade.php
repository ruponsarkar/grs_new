@extends('layout')

@section('title', $article->name)
@section('meta_description', Str::limit(strip_tags((string) $article->abstract), 160))

@php
    // Optional article columns — not every record has them
    $a = function ($key) use ($article) { return isset($article->$key) && $article->$key !== '' ? $article->$key : null; };
    $articleType = $a('article_type') ?: $a('designation');

    $pdfUrl = $a('file') ? url('assets/articles/' . $article->file) : null;
    $formatArticleDate = function ($value, $format = 'd M Y') {
        if (!$value) return null;
        $value = trim((string) $value);
        if (preg_match('/^\d{4}$/', $value)) return $value;
        try { return \Carbon\Carbon::parse($value)->format($format); }
        catch (\Throwable $e) { return $value; }
    };
    $publishedDateDisplay = $formatArticleDate($a('published_date'));
    $publishedDateMeta = null;
    $publishedDateIso = null;
    if ($a('published_date')) {
        $rawPublishedDate = trim((string) $article->published_date);
        if (preg_match('/^\d{4}$/', $rawPublishedDate)) {
            $publishedDateMeta = $rawPublishedDate;
            $publishedDateIso = $rawPublishedDate;
        }
        else {
            try {
                $publishedDateMeta = \Carbon\Carbon::parse($rawPublishedDate)->format('Y/n/j');
                $publishedDateIso = \Carbon\Carbon::parse($rawPublishedDate)->format('Y-m-d');
            }
            catch (\Throwable $e) { if (preg_match('/\b(19|20)\d{2}\b/', $rawPublishedDate, $dateYear)) $publishedDateMeta = $dateYear[0]; }
        }
    }
    $year = $publishedDateMeta ? substr($publishedDateMeta, 0, 4) : null;
    $keywords = $a('keywords') ? array_filter(array_map('trim', preg_split('/[,;]/', $article->keywords))) : [];
    $articleAuthors = $articleAuthors ?? collect();
    $citationAuthors = $articleAuthors->count()
        ? $articleAuthors->pluck('author_name')->all()
        : array_filter(array_map('trim', preg_split('/,|\band\b|&/', (string) $article->aname)));
    $affiliations = [];
    $authorAffiliationNumbers = [];
    foreach ($articleAuthors as $author) {
        $authorAffiliationNumbers[$author->id] = [];
        foreach (array_filter(array_map('trim', explode(';', (string) $author->affiliation)), 'strlen') as $affiliation) {
            $number = array_search($affiliation, $affiliations, true);
            if ($number === false) {
                $affiliations[] = $affiliation;
                $number = count($affiliations) - 1;
            }
            $authorAffiliationNumbers[$author->id][] = $number + 1;
        }
    }
    $pageStart = $pageEnd = null;
    if ($a('page') && preg_match('/^\s*(\d+)\s*(?:[-–]\s*(\d+))?/', $article->page, $pageMatch)) {
        $pageStart = $pageMatch[1];
        $pageEnd = $pageMatch[2] ?? null;
    }

    // Simple APA-style citation
    $citation = trim(
        ($article->aname ? $article->aname . ' ' : '') .
        '(' . ($year ?: 'n.d.') . '). ' .
        rtrim($article->name, '.') . '. ' .
        $journal->j_name .
        ($volume ? ', ' . $volume->name : '') .
        ($issue ? ', ' . $issue->name : '') .
        ($a('page') ? ', ' . $article->page : '') . '.' .
        ($a('doi') ? ' ' . $article->doi : '')
    );

    $history = array_filter([
        'Received'  => $formatArticleDate($a('received')),
        'Revised'   => $formatArticleDate($a('revised')),
        'Accepted'  => $formatArticleDate($a('accepted')),
        'Published' => $publishedDateDisplay,
    ]);
    $shareUrl = urlencode(url()->current());
    $shareTitle = urlencode($article->name);
@endphp

@push('styles')
    {{-- Google Scholar / Highwire citation tags --}}
    <link rel="alternate" type="application/xml" href="{{ url('article/' . $article->slug . '.xml') }}" title="OJS article metadata">
    <meta name="citation_title" content="{{ $article->name }}">
    @if ($articleAuthors->count())
        @foreach ($articleAuthors as $author)
            <meta name="citation_author" content="{{ $author->author_name }}">
            <meta name="DC.Creator.PersonalName" content="{{ $author->author_name }}">
            @foreach (array_filter(array_map('trim', explode(';', (string) $author->affiliation)), 'strlen') as $affiliation)
                <meta name="citation_author_institution" content="{{ $affiliation }}">
            @endforeach
        @endforeach
    @else
        @foreach ($citationAuthors as $author)
            <meta name="citation_author" content="{{ $author }}">
            <meta name="DC.Creator.PersonalName" content="{{ $author }}">
        @endforeach
    @endif
    <meta name="citation_journal_title" content="{{ $journal->j_name }}">
    @if ($journal->issn)<meta name="citation_issn" content="{{ $journal->issn }}">@endif
    @if ($journal->publisher)<meta name="citation_publisher" content="{{ $journal->publisher }}">@endif
    @if ($publishedDateMeta)<meta name="citation_publication_date" content="{{ $publishedDateMeta }}">@endif
    @if ($publishedDateIso)<meta name="DC.Date.issued" scheme="ISO8601" content="{{ $publishedDateIso }}">@endif
    @if ($volume)<meta name="citation_volume" content="{{ $volume->name }}">@endif
    @if ($issue)<meta name="citation_issue" content="{{ $issue->name }}">@endif
    @if ($a('doi'))<meta name="citation_doi" content="{{ $article->doi }}">@endif
    @if ($pageStart)<meta name="citation_firstpage" content="{{ $pageStart }}">@endif
    @if ($pageEnd)<meta name="citation_lastpage" content="{{ $pageEnd }}">@endif
    @if ($a('language') || $journal->language)<meta name="citation_language" content="{{ $a('language') ?: $journal->language }}">@endif
    @if ($a('keywords'))<meta name="citation_keywords" content="{{ $article->keywords }}">@endif
    @if ($pdfUrl)<meta name="citation_pdf_url" content="{{ $pdfUrl }}">@endif
    <meta name="citation_abstract_html_url" content="{{ url()->current() }}">
@endpush

@section('content')

    @include('partials.journal-hero', [
        'journal' => $journal,
        'indexed' => $indexed,
        'crumbs' => array_filter([
            'Archives' => url('journal-details/' . $journal->slug . '/archives'),
            ($volume->name ?? '') => $volume ? url('all_issues/' . $volume->id) : null,
            ($issue->name ?? '') => $issue ? url('issues/' . $issue->id) : null,
            'Article' => null,
        ], function ($v, $k) { return $k !== ''; }, ARRAY_FILTER_USE_BOTH),
    ])

    <section class="grs-section-sm">
        <div class="container">
            <div class="row g-4">

                <!-- ======= Main article ======= -->
                <div class="col-lg-8">
                    <article class="grs-card grs-article-page">
                        <div class="grs-card-body p-4 p-md-5">
                            <div class="grs-art-badges">
                                @if ($articleType)
                                    <span class="grs-art-type">{{ $articleType }}</span>
                                @endif
                                <span class="grs-art-oa"><i class="bi bi-unlock-fill"></i> Open Access</span>
                            </div>

                            <h1 class="grs-art-title">{{ $article->name }}</h1>

                            @if ($article->aname || $articleAuthors->count())
                                @if ($articleAuthors->count())
                                    <div class="grs-art-authors"><i class="bi bi-people-fill"></i>
                                        @foreach ($articleAuthors as $author)
                                            <span>{{ $author->author_name }}@if(!empty($authorAffiliationNumbers[$author->id]))<sup>{{ implode(',', $authorAffiliationNumbers[$author->id]) }}</sup>@endif @if($author->is_corresponding)<sup title="Corresponding author">*</sup>@endif</span>@if(!$loop->last), @endif
                                        @endforeach
                                    </div>
                                    @if ($affiliations)
                                        <details class="small text-muted mb-3"><summary class="fw-semibold">Author affiliations</summary><ol class="mt-2 mb-0 ps-4">
                                            @foreach ($affiliations as $affiliation)<li>{{ $affiliation }}</li>@endforeach
                                        </ol></details>
                                    @endif
                                    @if ($articleAuthors->contains('is_corresponding', 1))<div class="small text-muted mb-3">* Corresponding author</div>@endif
                                @else
                                    <div class="grs-art-authors"><i class="bi bi-people-fill"></i> {{ $article->aname }}</div>
                                @endif
                            @endif

                            <div class="grs-art-meta">
                                @if ($volume || $issue)
                                    <span><i class="bi bi-journal-bookmark-fill"></i>{{ trim(($volume->name ?? '') . ($issue ? ', ' . $issue->name : ''), ', ') }}</span>
                                @endif
                                @if ($a('page'))
                                    <span><i class="bi bi-file-earmark-text"></i>Pages {{ $article->page }}</span>
                                @endif
                                @if ($a('published_date'))
                                    <span><i class="bi bi-calendar3"></i>{{ $publishedDateDisplay }}</span>
                                @endif
                                <span><i class="bi bi-download"></i>{{ $article->count ?? 0 }} downloads</span>
                            </div>

                            @if ($a('doi'))
                                <div class="grs-art-doi">
                                    <span>DOI</span>
                                    <a href="{{ $article->doi }}" target="_blank" rel="noopener">{{ $article->doi }}</a>
                                </div>
                            @endif

                            <div class="grs-art-actions d-lg-none">
                                @if ($pdfUrl)
                                    <a class="grs-btn grs-btn-gold" onclick="onDowload({{ $article->id }})" href="{{ $pdfUrl }}" download="{{ $a('fileOriginalName') ?: $article->name }}"><i class="bi bi-file-earmark-pdf-fill"></i> Download PDF</a>
                                @endif
                            </div>

                            <h2 class="grs-art-h"><i class="bi bi-text-paragraph"></i> Abstract</h2>
                            <div class="grs-art-abstract">{{ $article->abstract }}</div>

                            @if ($keywords)
                                <h2 class="grs-art-h"><i class="bi bi-tags-fill"></i> Keywords</h2>
                                <div class="grs-art-keywords">
                                    @foreach ($keywords as $kw)
                                        <span>{{ $kw }}</span>
                                    @endforeach
                                </div>
                            @endif

                            @if ($history)
                                <h2 class="grs-art-h"><i class="bi bi-clock-history"></i> Article History</h2>
                                <ol class="grs-art-timeline">
                                    @foreach ($history as $label => $date)
                                        <li><small>{{ $label }}</small><strong>{{ $date }}</strong></li>
                                    @endforeach
                                </ol>
                            @endif

                            <h2 class="grs-art-h"><i class="bi bi-quote"></i> How to Cite</h2>
                            <div class="grs-art-cite">
                                <p id="grs-citation">{{ $citation }}</p>
                                <button type="button" class="grs-chip" data-grs-copy="#grs-citation"><i class="bi bi-clipboard"></i> <span>Copy citation</span></button>
                            </div>
                        </div>
                    </article>

                    @if ($related->count())
                        <div class="grs-card">
                            <div class="grs-card-head"><i class="bi bi-collection-fill"></i> More from this Issue</div>
                            @foreach ($related as $r)
                                <div class="grs-article">
                                    <h4><a href="{{ url('article/' . $r->slug) }}">{{ $r->name }}</a></h4>
                                    <div class="grs-article-meta"><span><i class="bi bi-person-circle"></i>{{ Str::limit($r->aname, 80) }}</span></div>
                                </div>
                            @endforeach
                            @if ($issue)
                                <div class="grs-card-body pt-2 text-end">
                                    <a href="{{ url('issues/' . $issue->id) }}" class="fw-semibold">View full issue <i class="bi bi-arrow-right"></i></a>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>

                <!-- ======= Sidebar ======= -->
                <div class="col-lg-4">
                    @if ($pdfUrl)
                        <div class="grs-card grs-art-download">
                            <div class="grs-card-body text-center">
                                <i class="bi bi-file-earmark-pdf-fill grs-art-pdf-icon"></i>
                                <a class="grs-btn grs-btn-gold w-100 justify-content-center" onclick="onDowload({{ $article->id }})" href="{{ $pdfUrl }}" download="{{ $a('fileOriginalName') ?: $article->name }}">
                                    Download Full Article <i class="bi bi-download"></i>
                                </a>
                                <a class="d-inline-block mt-2 small fw-semibold" href="{{ $pdfUrl }}" target="_blank" rel="noopener">Open PDF in browser <i class="bi bi-box-arrow-up-right"></i></a>
                                <div class="small text-muted mt-1">{{ $article->count ?? 0 }} downloads</div>
                            </div>
                        </div>
                    @endif

                    <div class="grs-card">
                        <div class="grs-card-head"><i class="bi bi-info-circle-fill"></i> Article Information</div>
                        <div class="grs-card-body">
                            <table class="grs-glance">
                                <tbody>
                                    @foreach (array_filter([
                                        'Article No.' => $a('sr_no'),
                                        // 'Type' => $a('designation'),
                                        'Pages' => $a('page'),
                                        'Language' => $a('language') ?: $journal->language,
                                        'Licence' => $a('licence'),
                                        'Published' => $publishedDateDisplay,
                                    ]) as $label => $value)
                                        <tr><th>{{ $label }}</th><td>{{ $value }}</td></tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @if ($a('googleScholar'))
                                <a href="{{ $article->googleScholar }}" target="_blank" rel="noopener" class="grs-btn grs-btn-navy grs-btn-sm w-100 justify-content-center mt-3"><i class="bi bi-mortarboard-fill"></i> View on Google Scholar</a>
                            @endif
                            <a href="{{ url('article/' . $article->slug . '.xml') }}" class="grs-btn grs-btn-navy grs-btn-sm w-100 justify-content-center mt-3"><i class="bi bi-filetype-xml"></i> OJS XML Metadata</a>
                        </div>
                    </div>

                    <div class="grs-card">
                        <div class="grs-card-head"><i class="bi bi-journal-richtext"></i> Published In</div>
                        <div class="grs-card-body">
                            <div class="d-flex gap-3 align-items-start">
                                @if ($journal->photo)
                                    <span class="grs-book"><img src="{{ url('assets/journals/img/' . $journal->photo) }}" alt="{{ $journal->j_name }}" style="width:80px;height:108px;object-fit:cover"></span>
                                @endif
                                <div class="small">
                                    <a href="{{ url('journal-details/' . $journal->slug) }}" class="fw-semibold d-block mb-1" style="color:var(--grs-navy)">{{ $journal->j_name }}</a>
                                    @if ($journal->issn)<div>ISSN (Online): <strong>{{ $journal->issn }}</strong></div>@endif
                                    @if ($journal->frequency)<div>Frequency: {{ $journal->frequency }}</div>@endif
                                    @if ($journal->publisher)<div>Publisher: {{ $journal->publisher }}</div>@endif
                                </div>
                            </div>
                            <a href="{{ url('manuscript') }}?journal={{ $journal->j_id }}" class="grs-btn grs-btn-gold grs-btn-sm w-100 justify-content-center mt-3">Submit to this Journal <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>

                    <div class="grs-card">
                        <div class="grs-card-head"><i class="bi bi-share-fill"></i> Share this Article</div>
                        <div class="grs-card-body grs-art-share">
                            <a href="https://wa.me/?text={{ $shareTitle }}%20{{ $shareUrl }}" target="_blank" rel="noopener" aria-label="Share on WhatsApp"><i class="bi bi-whatsapp"></i></a>
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" target="_blank" rel="noopener" aria-label="Share on LinkedIn"><i class="bi bi-linkedin"></i></a>
                            <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareTitle }}" target="_blank" rel="noopener" aria-label="Share on X"><i class="bi bi-twitter-x"></i></a>
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener" aria-label="Share on Facebook"><i class="bi bi-facebook"></i></a>
                            <button type="button" data-grs-copy-text="{{ url()->current() }}" aria-label="Copy link"><i class="bi bi-link-45deg"></i></button>
                        </div>
                    </div>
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

        // Copy citation / link to clipboard
        document.querySelectorAll('[data-grs-copy], [data-grs-copy-text]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var text = btn.dataset.grsCopyText || document.querySelector(btn.dataset.grsCopy).textContent.trim();
                navigator.clipboard.writeText(text).then(function () {
                    var label = btn.querySelector('span');
                    var icon = btn.querySelector('i');
                    var oldIcon = icon.className, oldLabel = label ? label.textContent : '';
                    icon.className = 'bi bi-check2';
                    if (label) label.textContent = 'Copied!';
                    setTimeout(function () { icon.className = oldIcon; if (label) label.textContent = oldLabel; }, 1800);
                });
            });
        });
    </script>
@endpush
