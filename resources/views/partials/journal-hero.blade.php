{{-- Journal banner. Expects: $journal, optional $indexed (bool), optional $crumbs (array label => url|null) --}}
<section class="grs-journal-hero">
    <div class="container">
        @if (!empty($crumbs))
            <nav class="grs-crumbs" aria-label="Breadcrumb">
                <a href="{{ url('/') }}">Home</a>
                <a href="{{ url('journal-details/' . $journal->slug) }}">{{ $journal->abbr_title ?: 'Journal' }}</a>
                @foreach ($crumbs as $label => $link)
                    @if ($link)
                        <a href="{{ $link }}">{{ $label }}</a>
                    @else
                        <span>{{ $label }}</span>
                    @endif
                @endforeach
            </nav>
        @endif
        <div class="row align-items-center gy-4">
            <div class="col-lg-9">
                <h1><a href="{{ url('journal-details/' . $journal->slug) }}" class="text-white">{{ $journal->j_name }}</a></h1>
                <div class="grs-jh-tags">
                    <span>Open Access</span><span>Peer Reviewed</span>
                    @if (!empty($indexed))
                        <span>Indexed</span>
                    @endif
                </div>
                <div class="grs-gold-rule"></div>
            </div>
            <div class="col-lg-3 text-lg-end">
                @if ($journal->issn)
                    <div class="grs-badge">
                        <i class="bi bi-award-fill"></i>
                        <small>ISSN (Online)</small>
                        <strong>{{ $journal->issn }}</strong>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
