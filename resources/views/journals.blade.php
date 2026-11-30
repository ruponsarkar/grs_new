@extends('layout')

@section('title', 'Our Journals')

@section('content')

    <section class="grs-page-banner">
        <div class="container">
            <h1>Our Journals</h1>
            <p>Peer-reviewed, open access journals for the global research community</p>
            <div class="grs-gold-rule"></div>
        </div>
    </section>

    <section class="grs-section">
        <div class="container">
            <div class="row g-4">
                @forelse ($allJournals as $data)
                    <div class="col-lg-6">
                        <div class="grs-journal-card">
                            <span class="grs-book"><img src="{{ url('assets/journals/img/' . $data->photo) }}" alt="{{ $data->j_name }} cover" style="width:130px;height:175px"></span>
                            <div class="grs-jc-body">
                                <h3>{{ $data->j_name }}</h3>
                                <table class="grs-glance" style="font-size:.88rem">
                                    <tbody>
                                        @foreach ([
                                            'Abbr. Title' => $data->abbr_title,
                                            'ISSN (Online)' => $data->issn,
                                            'Frequency' => $data->frequency,
                                            'Chief Editor' => $data->chief_editor,
                                            'Language' => $data->language,
                                            'Country' => $data->country_of_origin,
                                        ] as $label => $value)
                                            @if ($value)
                                                <tr><th style="padding:.3rem .25rem">{{ $label }}</th><td style="padding:.3rem .25rem">{{ $value }}</td></tr>
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                                <a href="{{ url('journal-details/' . $data->slug) }}" class="grs-btn grs-btn-navy grs-btn-sm mt-3 align-self-end">View Journal <i class="bi bi-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted text-center">No journals available.</p>
                @endforelse
            </div>
        </div>
    </section>

@endsection
