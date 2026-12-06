{{--
  Add / edit journal form.  $journal = null when adding.
  Field names match adminPanelController::journalRules() / journalFields().
--}}
@php
  $isEdit = !empty($journal);
  $v = function ($field, $column) use ($journal) { return old($field, $journal->$column ?? ''); };
@endphp

@push('styles')
  <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
@endpush

<div class="row g-4">
  <div class="col-xl-8">
    <form method="POST" action="{{ $isEdit ? url('updateJournalsData/' . $journal->j_id) : url('addJournal') }}" enctype="multipart/form-data" id="journalForm">
      @csrf

      <div class="ga-card">
        <div class="ga-card-head"><h2><i class="fas fa-book"></i>Journal identity</h2></div>
        <div class="ga-card-body">
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label" for="jname">Journal name <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="jname" name="jname" value="{{ $v('jname', 'j_name') }}" placeholder="e.g. GRS Journal of Multidisciplinary Research and Studies" required>
            </div>
            <div class="col-md-6">
              <label class="form-label" for="abbr">Abbreviated title</label>
              <input type="text" class="form-control" id="abbr" name="abbr" value="{{ $v('abbr', 'abbr_title') }}" placeholder="e.g. GRSJMRS">
            </div>
            <div class="col-md-6">
              <label class="form-label" for="shortName">URL name <span class="text-danger">*</span></label>
              <div class="input-group">
                <span class="input-group-text small">/journal-details/</span>
                <input type="text" class="form-control" id="shortName" name="shortName" value="{{ $v('shortName', 'slug') }}" placeholder="grsjmrs" pattern="[A-Za-z0-9_-]+" required>
              </div>
              <div class="ga-help">
                Letters, numbers and dashes only.
                @if ($isEdit)
                  <strong>Changing this changes the journal's web address</strong>, and old links stop working.
                @else
                  Filled in from the abbreviated title if left empty.
                @endif
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="ga-card">
        <div class="ga-card-head"><h2><i class="fas fa-info-circle"></i>Publication details</h2></div>
        <div class="ga-card-body">
          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label" for="issn">ISSN (Online)</label>
              <input type="text" class="form-control" id="issn" name="issn" value="{{ $v('issn', 'issn') }}" placeholder="0000-0000">
            </div>
            <div class="col-md-4">
              <label class="form-label" for="frequency">Frequency</label>
              <input type="text" class="form-control" id="frequency" name="frequency" value="{{ $v('frequency', 'frequency') }}" list="freqList" placeholder="Bi-Annual">
              <datalist id="freqList"><option>Monthly</option><option>Bi-Monthly</option><option>Quarterly</option><option>Tri-Annual</option><option>Bi-Annual</option><option>Annual</option></datalist>
            </div>
            <div class="col-md-4">
              <label class="form-label" for="starting_year">Starting year</label>
              <input type="text" class="form-control" id="starting_year" name="starting_year" value="{{ $v('starting_year', 'starting_year') }}" placeholder="{{ date('Y') }}">
            </div>
            <div class="col-md-4">
              <label class="form-label" for="language">Language</label>
              <input type="text" class="form-control" id="language" name="language" value="{{ $v('language', 'language') }}" placeholder="English">
            </div>
            <div class="col-md-4">
              <label class="form-label" for="format">Format</label>
              <input type="text" class="form-control" id="format" name="format" value="{{ $v('format', 'format') }}" list="formatList" placeholder="Online">
              <datalist id="formatList"><option>Online</option><option>Print</option><option>Online &amp; Print</option></datalist>
            </div>
            <div class="col-md-4">
              <label class="form-label" for="subject">Subject area</label>
              <input type="text" class="form-control" id="subject" name="subject" value="{{ $v('subject', 'subject') }}" placeholder="Multidisciplinary">
            </div>
            <div class="col-md-4">
              <label class="form-label" for="chief">Chief editor</label>
              <input type="text" class="form-control" id="chief" name="chief" value="{{ $v('chief', 'chief_editor') }}">
            </div>
            <div class="col-md-4">
              <label class="form-label" for="publisher">Publisher</label>
              <input type="text" class="form-control" id="publisher" name="publisher" value="{{ $v('publisher', 'publisher') ?: ($isEdit ? '' : 'GRS Publisher') }}">
            </div>
            <div class="col-md-4">
              <label class="form-label" for="country">Country of origin</label>
              <input type="text" class="form-control" id="country" name="country" value="{{ $v('country', 'country_of_origin') ?: ($isEdit ? '' : 'India') }}">
            </div>
          </div>
        </div>
      </div>

      @unless ($isEdit)
        <div class="ga-card">
          <div class="ga-card-head"><h2><i class="fas fa-image"></i>Cover image <span class="text-danger">*</span></h2></div>
          <div class="ga-card-body">
            <input type="file" class="form-control" name="photo" id="coverInput" accept=".jpg,.jpeg,.png,.webp" required>
            <div class="ga-help">Portrait image, around 600×800 px. JPG, PNG or WebP, max 4 MB.</div>
          </div>
        </div>
      @endunless

      <div class="ga-card">
        <div class="ga-card-head"><h2><i class="fas fa-bullseye"></i>Aims &amp; scope</h2></div>
        <div class="ga-card-body">
          <textarea class="form-control" id="aimEditor" name="aim">{{ old('aim', $journal->aim_and_scope ?? '') }}</textarea>
        </div>
      </div>

      <div class="ga-save-bar">
        <a href="{{ url('Checkjournals') }}" class="btn btn-outline-secondary">Cancel</a>
        <button type="submit" class="btn ga-btn-gold"><i class="fas fa-save me-1"></i> {{ $isEdit ? 'Save changes' : 'Add journal' }}</button>
      </div>
    </form>
  </div>

  <div class="col-xl-4">
    <div class="ga-sticky">
      <div class="ga-card">
        <div class="ga-card-head"><h2><i class="fas fa-eye"></i>Preview</h2></div>
        <div class="ga-card-body">
          <div class="ga-jpreview">
            <img id="pvCover" src="{{ $isEdit && $journal->photo ? url('assets/journals/img/' . $journal->photo) : '' }}" alt="" class="{{ $isEdit && $journal->photo ? '' : 'd-none' }}">
            <div id="pvCoverEmpty" class="ga-jpreview-empty {{ $isEdit && $journal->photo ? 'd-none' : '' }}"><i class="fas fa-image"></i></div>
            <div>
              <div class="ga-jpreview-title" id="pvName">{{ $v('jname', 'j_name') ?: 'Journal name' }}</div>
              <div class="small text-muted" id="pvIssn">{{ $v('issn', 'issn') ? 'ISSN: ' . $v('issn', 'issn') : '' }}</div>
              <div class="small text-muted" id="pvFreq">{{ $v('frequency', 'frequency') }}</div>
              <div class="small mt-2" style="color:var(--ga-blue)" id="pvUrl">/journal-details/{{ $v('shortName', 'slug') ?: '…' }}</div>
            </div>
          </div>
        </div>
      </div>

      @if ($isEdit)
        <form class="ga-card" action="{{ url('updateJournalPhoto/' . $journal->j_id) }}" method="post" enctype="multipart/form-data">
          @csrf
          <div class="ga-card-head"><h2><i class="fas fa-image"></i>Change cover</h2></div>
          <div class="ga-card-body">
            <input type="file" class="form-control" name="photo" id="coverInput" accept=".jpg,.jpeg,.png,.webp" required>
            <div class="ga-help">Portrait image, around 600×800 px. Max 4 MB.</div>
            <button class="btn btn-primary w-100 mt-3" type="submit"><i class="fas fa-upload me-1"></i> Upload new cover</button>
          </div>
        </form>
      @endif
    </div>
  </div>
</div>

@push('scripts')
  <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
  <script>
    $('#aimEditor').summernote({
      placeholder: 'Describe the aims and scope of the journal…', height: 320,
      toolbar: [['style', ['style']], ['font', ['bold', 'italic', 'underline', 'clear']], ['para', ['ul', 'ol', 'paragraph']], ['insert', ['link', 'table']], ['view', ['codeview']]]
    });

    (function () {
      var $ = function (id) { return document.getElementById(id); };
      var bind = function (id, out, fmt) { var el = $(id); if (el) el.addEventListener('input', function () { $(out).textContent = fmt(el.value); }); };
      bind('jname', 'pvName', function (v) { return v || 'Journal name'; });
      bind('issn', 'pvIssn', function (v) { return v ? 'ISSN: ' + v : ''; });
      bind('frequency', 'pvFreq', function (v) { return v; });
      bind('shortName', 'pvUrl', function (v) { return '/journal-details/' + (v || '…'); });

      // Suggest the URL name from the abbreviation while it hasn't been typed by hand
      var slug = $('shortName'), abbr = $('abbr'), touched = !!slug.value;
      slug.addEventListener('input', function () { touched = true; });
      abbr.addEventListener('input', function () {
        if (touched) return;
        slug.value = abbr.value.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
        $('pvUrl').textContent = '/journal-details/' + (slug.value || '…');
      });

      // Cover preview
      var cover = $('coverInput');
      if (cover) cover.addEventListener('change', function () {
        if (!cover.files[0]) return;
        $('pvCover').src = URL.createObjectURL(cover.files[0]);
        $('pvCover').classList.remove('d-none');
        $('pvCoverEmpty').classList.add('d-none');
      });
    })();
  </script>
@endpush
