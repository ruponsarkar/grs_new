@php
    $S = \App\Support\SiteSettings::class;
    $heroImg = $S::get('hero_image') ? url('assets/homeAssets/' . $S::get('hero_image')) : url('assets/img/slide/6.jpg');
    $socials = array_filter([
        'facebook' => $S::get('social_facebook'),
        'linkedin' => $S::get('social_linkedin'),
        'youtube' => $S::get('social_youtube'),
        'twitter-x' => $S::get('social_x'),
        'instagram' => $S::get('social_instagram'),
    ]);
@endphp
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ url('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ url('favicon-32.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ url('apple-touch-icon.png') }}">

    <meta property="og:type" content="website" />
    <meta property="og:title" content="GRS Publisher" />
    <meta property="og:description" content="{{ $S::get('meta_description') }}" />
    <meta name="description" content="@yield('meta_description', $S::get('meta_description'))" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,400;1,500;1,600&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="{{ url('assets/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ url('assets/vendor/animate.css/animate.min.css') }}" rel="stylesheet">
    <link href="{{ url('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ url('assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    {{-- Legacy styles kept for inner pages that still use the old classes --}}
    <link href="{{ url('assets/css/styles.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/grs-theme.css') }}" rel="stylesheet">

    <title>@yield('title') | GRS Publisher</title>
    @stack('styles')
</head>

<body class="grs-body" style="--grs-hero-img: url('{{ $heroImg }}')">

    <!-- ======= Top bar ======= -->
    <div class="grs-topbar">
        <div class="container">
            <div class="grs-tb-left">
                <a href="mailto:{{ $S::get('contact_email') }}"><i class="bi bi-envelope-fill"></i>{{ $S::get('contact_email') }}</a>
                <span class="grs-tb-sep d-none d-sm-block"></span>
                <a href="https://wa.me/{{ $S::digits('whatsapp') }}" target="_blank" rel="noopener"><i class="bi bi-whatsapp"></i>{{ $S::get('whatsapp') }}</a>
            </div>
            <div class="grs-tb-right d-none d-md-flex">
                <a href="{{ url('authorGuidlines') }}">Author Guidelines</a>
                <span class="grs-tb-sep"></span>
                <a href="{{ url('PublicationEthicsandMalpracticeStatement') }}">Publication Ethics</a>
                <span class="grs-tb-sep"></span>
                <a href="{{ url('contactUs') }}">Contact Us</a>
                @if ($socials)
                    <span class="grs-tb-sep"></span>
                    <span class="grs-socials">
                        @foreach ($socials as $icon => $link)
                            <a href="{{ $link }}" target="_blank" rel="noopener" aria-label="{{ ucfirst(str_replace('-', ' ', $icon)) }}"><i class="bi bi-{{ $icon }}"></i></a>
                        @endforeach
                    </span>
                @endif
            </div>
        </div>
    </div>

    <!-- ======= Header ======= -->
    <header class="grs-header">
        <div class="container">
            <a href="{{ url('/') }}" class="grs-brand">
                <img src="{{ url('assets/homeAssets/' . $logo) }}" alt="GRS Publisher logo">
                <div class="grs-brand-text">
                    <div class="grs-brand-name">GRS</div>
                    <div class="grs-brand-sub">PUBLISHER</div>
                    <div class="grs-brand-tag">{{ $S::get('brand_tagline') }}</div>
                </div>
            </a>

            <nav class="grs-nav" aria-label="Main">
                <ul>
                    <li><a class="{{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Home</a></li>
                    <li><a class="{{ request()->is('about') ? 'active' : '' }}" href="{{ url('about') }}">About Us</a></li>
                    <li class="grs-dropdown">
                        <a class="{{ request()->is('journals', 'journal-details/*', 'all_issues/*', 'issues/*', 'article/*', 'current-issue') ? 'active' : '' }}" href="{{ url('journals') }}">Our Journals <i class="bi bi-chevron-down"></i></a>
                        <ul>
                            @foreach ($navJournals ?? [] as $nj)
                                <li><a href="{{ url('journal-details/' . $nj->slug) }}">{{ $nj->j_name }}</a></li>
                            @endforeach
                            <li><a href="{{ url('journals') }}"><strong>View all journals &rarr;</strong></a></li>
                        </ul>
                    </li>
                    <li><a class="{{ request()->is('payment') ? 'active' : '' }}" href="{{ url('payment') }}">Payment</a></li>
                    <li><a class="{{ request()->is('contactUs') ? 'active' : '' }}" href="{{ url('contactUs') }}">Contact Us</a></li>
                    <li class="grs-dropdown">
                        <a class="{{ request()->is('authorGuidlines', 'submission-guidelines', 'peer-review-process', 'article-processing-charges', 'copyright-policy', 'OpenAccessPolicy') ? 'active' : '' }}" href="{{ url('authorGuidlines') }}">For Authors <i class="bi bi-chevron-down"></i></a>
                        <ul>
                            <li><a href="{{ url('authorGuidlines') }}">Author Guidelines</a></li>
                            <li><a href="{{ url('submission-guidelines') }}">Submission Guidelines</a></li>
                            <li><a href="{{ url('peer-review-process') }}">Peer Review Process</a></li>
                            <li><a href="{{ url('article-processing-charges') }}">Article Processing Charges</a></li>
                            <li><a href="{{ url('copyright-policy') }}">Copyright Policy</a></li>
                            <li><a href="{{ url('OpenAccessPolicy') }}">Open Access Policy</a></li>
                        </ul>
                    </li>
                    <li class="grs-dropdown">
                        <a class="{{ request()->is('publication-ethics', 'terms-and-conditions', 'cancellation-refund-policy', 'correction-policy', 'plagiarism-policy', 'waiver-policy') ? 'active' : '' }}" href="{{ url('publication-ethics') }}">Publication Policies <i class="bi bi-chevron-down"></i></a>
                        <ul>
                            <li><a href="{{ url('publication-ethics') }}">Publication Ethics</a></li>
                            <li><a href="{{ url('terms-and-conditions') }}">Terms and Conditions</a></li>
                            <li><a href="{{ url('cancellation-refund-policy') }}">Cancellation and Refund Policy</a></li>
                            <li><a href="{{ url('correction-policy') }}">Correction Policy</a></li>
                            <li><a href="{{ url('plagiarism-policy') }}">Plagiarism Policy</a></li>
                            <li><a href="{{ url('waiver-policy') }}">Waiver Policy</a></li>
                        </ul>
                    </li>
                    <li class="d-xl-none"><a href="{{ url('manuscript') }}"><strong>Submit Manuscript &rarr;</strong></a></li>
                </ul>
                <div class="grs-cta-wrap d-none d-xl-block">
                    <a href="{{ url('manuscript') }}" class="grs-btn grs-btn-gold">Submit Manuscript <i class="bi bi-arrow-right"></i></a>
                </div>
                <button class="grs-nav-toggle" type="button" aria-label="Toggle menu" aria-expanded="false"><i class="bi bi-list"></i></button>
            </nav>
        </div>
        <svg class="grs-header-curve" viewBox="0 0 1440 22" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0,0 H1440 V3 C1000,6 600,19 0,15 Z" fill="#fff" />
            <path d="M0,15 C600,19 1000,6 1440,3" fill="none" stroke="#f5b82e" stroke-width="3" vector-effect="non-scaling-stroke" />
        </svg>
    </header>

    <main>
        @yield('content')
    </main>

    <!-- ======= Footer band ======= -->
    <section class="grs-footer-band">
        <div class="container-fluid px-0">
            <div class="row g-0">
                <div class="col-md-6 col-lg-3"><i class="bi bi-unlock-fill"></i><span>Open Access<br>for Global Knowledge</span></div>
                <div class="col-md-6 col-lg-3"><i class="bi bi-globe2"></i><span>Quality Research<br>for a Better Tomorrow</span></div>
                <div class="col-md-6 col-lg-3"><i class="bi bi-people-fill"></i><span>Trusted by Researchers<br>Worldwide</span></div>
                <div class="col-md-6 col-lg-3 grs-fb-tag"><strong>GRS Publisher</strong><span>Committed to Academic Excellence</span></div>
            </div>
        </div>
    </section>

    <!-- ======= Footer ======= -->
    <footer class="grs-footer">
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-4">
                    <a href="{{ url('/') }}" class="grs-brand mb-3">
                        <img src="{{ url('assets/homeAssets/' . $logo) }}" alt="GRS Publisher logo" style="background:#fff;border-radius:8px;padding:4px">
                        <div class="grs-brand-text">
                            <div class="grs-brand-name" style="color:#fff">GRS</div>
                            <div class="grs-brand-sub" style="color:#fff">PUBLISHER</div>
                        </div>
                    </a>
                    <p class="mb-3">{{ $S::get('footer_about') }}</p>
                    @if ($socials)
                        <div class="grs-socials grs-socials-lg mb-3">
                            @foreach ($socials as $icon => $link)
                                <a href="{{ $link }}" target="_blank" rel="noopener" aria-label="{{ ucfirst(str_replace('-', ' ', $icon)) }}"><i class="bi bi-{{ $icon }}"></i></a>
                            @endforeach
                        </div>
                    @endif
                    <a rel="license" href="https://creativecommons.org/licenses/by-nc/4.0/" class="d-flex align-items-start gap-2">
                        <img alt="Creative Commons License" src="{{ url('assets/img/li.png') }}" style="height:31px">
                        <small><i>Work is licensed under a Creative Commons Attribution-NonCommercial 4.0 International License.</i></small>
                    </a>
                </div>
                <div class="col-6 col-lg-2">
                    <h5>Quick Links</h5>
                    <ul>
                        <li><a href="{{ url('about') }}">About Us</a></li>
                        <li><a href="{{ url('journals') }}">Our Journals</a></li>
                        <li><a href="{{ url('manuscript') }}">Submit Manuscript</a></li>
                        <li><a href="{{ url('contactUs') }}">Contact Us</a></li>
                        <li><a href="{{ url('PrivacyPolicy') }}">Privacy Policy</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-2">
                    <h5>For Authors</h5>
                    <ul>
                        <li><a href="{{ url('authorGuidlines') }}">Author Guidelines</a></li>
                        <li><a href="{{ url('submission-guidelines') }}">Submission Guidelines</a></li>
                        <li><a href="{{ url('PeerReviewPolicy') }}">Peer Review</a></li>
                        <li><a href="{{ url('OpenAccessPolicy') }}">Open Access</a></li>
                        <li><a href="{{ url('ProcessingFee') }}">Publication Fee</a></li>
                        <li><a href="{{ url('Join_editor') }}">Join as Editor</a></li>
                        <li><a href="{{ url('join_reviewer') }}">Join as Reviewer</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 grs-contact">
                    <h5>Contact Information</h5>
                    <p><i class="bi bi-geo-alt-fill"></i>{!! $S::html('address') !!}</p>
                    <p><i class="bi bi-envelope-fill"></i><a href="mailto:{{ $S::get('contact_email') }}">{{ $S::get('contact_email') }}</a></p>
                    <p><i class="bi bi-telephone-fill"></i><a href="tel:+{{ $S::digits('contact_phone') }}">{{ $S::get('contact_phone') }}</a></p>
                    <p><i class="bi bi-whatsapp"></i><a href="https://wa.me/{{ $S::digits('whatsapp') }}" target="_blank" rel="noopener">{{ $S::get('whatsapp') }}</a></p>
                    <p><i class="bi bi-person-badge-fill"></i>Principal Contact: Director, GRS &ndash; <a href="mailto:{{ $S::get('director_email') }}">{{ $S::get('director_email') }}</a></p>
                </div>
            </div>
        </div>
        <div class="grs-footer-bottom">
            &copy; {{ date('Y') }} <strong>GRS Publisher</strong>. All Rights Reserved.
        </div>
    </footer>

    <a href="#" class="grs-to-top" aria-label="Back to top"><i class="bi bi-arrow-up-short"></i></a>

    <script src="{{ url('assets/vendor/aos/aos.js') }}"></script>
    <script src="{{ url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ url('assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
    <script src="{{ url('assets/js/grs.js') }}"></script>
    @stack('scripts')
</body>

</html>
