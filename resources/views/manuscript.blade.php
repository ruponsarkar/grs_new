@extends('layout')

@section('title', 'Submit Manuscript')

@section('content')

    <section class="grs-page-banner">
        <div class="container">
            <h1>Submit Your Manuscript</h1>
            <p>Share your research with the global academic community</p>
            <div class="grs-gold-rule"></div>
        </div>
    </section>

    <section class="grs-section">
        <div class="container">
            <div class="row g-4">

                <!-- ======= Form ======= -->
                <div class="col-lg-8">
                    <div class="grs-card">
                        <div class="grs-card-head"><i class="bi bi-send-fill"></i> Manuscript Submission Form</div>
                        <div class="grs-card-body p-4">

                            @if (session()->has('message'))
                                <div class="grs-alert grs-alert-success">
                                    <i class="bi bi-check-circle-fill"></i>
                                    <div>
                                        <strong>Submission received</strong>
                                        <div>{{ session()->get('message') }}</div>
                                    </div>
                                </div>
                            @endif

                            @if ($errors->any())
                                <div class="grs-alert grs-alert-error">
                                    <i class="bi bi-exclamation-triangle-fill"></i>
                                    <div>
                                        <strong>Please correct the following:</strong>
                                        <ul class="mb-0 ps-3">
                                            @foreach ($errors->all() as $e)
                                                <li>{{ $e }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            @endif

                            <form method="POST" action="{{ url('submit_manuscript') }}" enctype="multipart/form-data" class="grs-form" id="manuscriptForm">
                                @csrf

                                <!-- Step 1 -->
                                <div class="grs-form-step">
                                    <div class="grs-step-title"><span>1</span> Submission Details</div>
                                    <div class="row g-3">
                                        <div class="col-md-12">
                                            <label for="journal" class="form-label">Journal <em>*</em></label>
                                            <select class="form-select @error('journal') is-invalid @enderror" id="journal" name="journal" required>
                                                <option value="">Select a journal</option>
                                                @foreach ($journals as $data)
                                                    <option value="{{ $data->j_id }}" {{ old('journal', request('journal')) == $data->j_id ? 'selected' : '' }}>{{ $data->j_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="type" class="form-label">Article Type <em>*</em></label>
                                            <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                                                <option value="">Select article type</option>
                                                @foreach (['Research article', 'Review article', 'Short Communication', 'Case Report', 'Letter to editor'] as $t)
                                                    <option value="{{ $t }}" {{ old('type') === $t ? 'selected' : '' }}>{{ $t }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label d-block">Review Mode <em>*</em></label>
                                            <div class="grs-mode">
                                                @foreach (['Normal Mode' => 'Standard review timeline', 'Fast Track Mode' => 'Expedited review'] as $mode => $hint)
                                                    <label class="grs-mode-opt">
                                                        <input type="radio" name="mode" value="{{ $mode }}" {{ old('mode', 'Normal Mode') === $mode ? 'checked' : '' }} required>
                                                        <span><strong>{{ $mode }}</strong><small>{{ $hint }}</small></span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Step 2 -->
                                <div class="grs-form-step">
                                    <div class="grs-step-title"><span>2</span> Corresponding Author</div>
                                    <div class="row g-3">
                                        <div class="col-md-12">
                                            <label for="author" class="form-label">Full Name <em>*</em></label>
                                            <div class="grs-input-icon">
                                                <i class="bi bi-person"></i>
                                                <input type="text" id="author" name="author" value="{{ old('author') }}" class="form-control @error('author') is-invalid @enderror" placeholder="Full name" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="mail" class="form-label">Email <em>*</em></label>
                                            <div class="grs-input-icon">
                                                <i class="bi bi-envelope"></i>
                                                <input type="email" id="mail" name="mail" value="{{ old('mail') }}" class="form-control @error('mail') is-invalid @enderror" placeholder="you@university.edu" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="mobile" class="form-label">Mobile <em>*</em></label>
                                            <div class="grs-input-icon">
                                                <i class="bi bi-telephone"></i>
                                                <input type="tel" inputmode="numeric" pattern="[0-9]+" id="mobile" name="mobile" value="{{ old('mobile') }}" class="form-control @error('mobile') is-invalid @enderror" placeholder="Country code + number, digits only" required>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <label for="affiliation" class="form-label">Full Affiliation <em>*</em></label>
                                            <textarea id="affiliation" name="affiliation" rows="2" class="form-control @error('affiliation') is-invalid @enderror" placeholder="Department, Institution, City, Country" required>{{ old('affiliation') }}</textarea>
                                        </div>
                                    </div>
                                </div>

                                <!-- Step 3 -->
                                <div class="grs-form-step">
                                    <div class="grs-step-title"><span>3</span> Manuscript</div>
                                    <div class="row g-3">
                                        <div class="col-12">
                                            <label for="manuscript" class="form-label">Manuscript Title <em>*</em></label>
                                            <input type="text" id="manuscript" name="manuscript" value="{{ old('manuscript') }}" class="form-control @error('manuscript') is-invalid @enderror" placeholder="Title of your manuscript" required>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Manuscript File <em>*</em></label>
                                            <label class="grs-drop @error('file') is-invalid @enderror" for="formFile" id="dropZone">
                                                <input name="file" type="file" id="formFile" accept=".pdf,.docx" required>
                                                <i class="bi bi-cloud-arrow-up-fill"></i>
                                                <strong id="dropText">Click to choose a file or drag it here</strong>
                                                <small>PDF or DOCX</small>
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div class="grs-form-foot">
                                    <label class="form-check-label small d-flex gap-2 align-items-start">
                                        <input class="form-check-input mt-1" type="checkbox" required>
                                        <span>I confirm this manuscript is original, not under review elsewhere, and I agree to the
                                            <a href="{{ url('PublicationEthicsandMalpracticeStatement') }}" target="_blank">publication ethics</a> policy.</span>
                                    </label>
                                    <button type="submit" class="grs-btn grs-btn-gold" id="submitBtn">Submit Manuscript <i class="bi bi-send-fill"></i></button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- ======= Sidebar ======= -->
                <div class="col-lg-4">
                    <div class="grs-card">
                        <div class="grs-card-head"><i class="bi bi-signpost-split-fill"></i> Publication Process</div>
                        <div class="grs-card-body">
                            <ol class="grs-process">
                                <li><i class="bi bi-upload"></i><div><strong>Submit</strong><span>Send your manuscript using this form.</span></div></li>
                                <li><i class="bi bi-envelope-check"></i><div><strong>Acknowledgement</strong><span>You receive a manuscript ID by email.</span></div></li>
                                <li><i class="bi bi-people"></i><div><strong>Peer Review</strong><span>Experts evaluate your work.</span></div></li>
                                <li><i class="bi bi-check2-circle"></i><div><strong>Decision</strong><span>Accept, revise, or reject.</span></div></li>
                                <li><i class="bi bi-globe2"></i><div><strong>Publication</strong><span>Published open access online.</span></div></li>
                            </ol>
                        </div>
                    </div>

                    <div class="grs-card">
                        <div class="grs-card-head"><i class="bi bi-list-check"></i> Before You Submit</div>
                        <div class="grs-card-body">
                            <ul class="grs-checklist">
                                <li>Follow the <a href="{{ url('authorGuidlines') }}">author guidelines</a></li>
                                <li>Format per the <a href="{{ url('ManuscriptPreparationGuidelines') }}">preparation guidelines</a></li>
                                <li>Use <a href="{{ url('APAStyle') }}">APA style</a> for references</li>
                                <li>Review the <a href="{{ url('ProcessingFee') }}">publication fee</a></li>
                            </ul>
                        </div>
                    </div>

                    <div class="grs-card">
                        <div class="grs-card-head"><i class="bi bi-headset"></i> Need Help?</div>
                        <div class="grs-card-body small">
                            <p class="mb-2"><i class="bi bi-envelope-fill me-2" style="color:var(--grs-gold-dark)"></i><a href="mailto:{{ \App\Support\SiteSettings::get('contact_email') }}">{{ \App\Support\SiteSettings::get('contact_email') }}</a></p>
                            <p class="mb-3"><i class="bi bi-whatsapp me-2" style="color:#25d366"></i><a href="https://wa.me/{{ \App\Support\SiteSettings::digits('whatsapp') }}" target="_blank" rel="noopener">{{ \App\Support\SiteSettings::get('whatsapp') }}</a></p>
                            <a href="{{ url('/') }}#track" class="grs-btn grs-btn-navy grs-btn-sm w-100 justify-content-center"><i class="bi bi-search"></i> Track Your Manuscript</a>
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
            var input = document.getElementById('formFile');
            var zone = document.getElementById('dropZone');
            var text = document.getElementById('dropText');

            function show() {
                if (input.files.length) {
                    var f = input.files[0];
                    text.textContent = f.name + ' (' + (f.size / 1048576).toFixed(2) + ' MB)';
                    zone.classList.add('has-file');
                }
            }
            input.addEventListener('change', show);
            ['dragenter', 'dragover'].forEach(function (ev) {
                zone.addEventListener(ev, function (e) { e.preventDefault(); zone.classList.add('dragging'); });
            });
            ['dragleave', 'drop'].forEach(function (ev) {
                zone.addEventListener(ev, function (e) { e.preventDefault(); zone.classList.remove('dragging'); });
            });
            zone.addEventListener('drop', function (e) {
                if (e.dataTransfer.files.length) { input.files = e.dataTransfer.files; show(); }
            });

            // Prevent double submission
            document.getElementById('manuscriptForm').addEventListener('submit', function () {
                var btn = document.getElementById('submitBtn');
                btn.disabled = true;
                btn.innerHTML = 'Submitting… <span class="spinner-border spinner-border-sm"></span>';
            });
        })();
    </script>
@endpush
