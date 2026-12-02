{{--
  Add / edit article form.  $article = null when adding.  $action = form URL.
  Field names match addArticleData() / updateArticleData().
--}}
@php
  $isEdit = !empty($article);
  $v = function ($f) use ($article) { return old($f, $article->$f ?? ''); };
@endphp

<form action="{{ $action }}" method="post" enctype="multipart/form-data" class="ga-article-form">
  @csrf
  @if ($isEdit)
    <input type="hidden" name="id" value="{{ $article->id }}">
  @endif

  <div class="ga-form-section">
    <h3><span>1</span> Article</h3>
    <div class="row g-3">
      <div class="col-12">
        <label class="form-label" for="aName">Title <span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="aName" name="name" value="{{ $v('name') }}" required maxlength="500">
      </div>
      <div class="col-md-8">
        <label class="form-label" for="aAuthors">Authors <span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="aAuthors" name="aname" value="{{ $v('aname') }}" placeholder="Author One, Author Two" required maxlength="500">
        <div class="ga-help">Separate authors with commas.</div>
      </div>
      <div class="col-md-4">
        <label class="form-label" for="aType">Article type</label>
        <input type="text" class="form-control" id="aType" name="designation" value="{{ $v('designation') }}" list="typeList" placeholder="Research Article">
        <datalist id="typeList"><option>Research Article</option><option>Review Article</option><option>Short Communication</option><option>Case Report</option><option>Letter to Editor</option></datalist>
      </div>
      <div class="col-md-3">
        <label class="form-label" for="aSr">Article no.</label>
        <input type="text" class="form-control" id="aSr" name="sr_no" value="{{ $v('sr_no') }}">
      </div>
      <div class="col-md-3">
        <label class="form-label" for="aPage">Pages</label>
        <input type="text" class="form-control" id="aPage" name="page" value="{{ $v('page') }}" placeholder="1-10" maxlength="100">
      </div>
      <div class="col-md-3">
        <label class="form-label" for="aLang">Language</label>
        <input type="text" class="form-control" id="aLang" name="language" value="{{ $v('language') }}" placeholder="English">
      </div>
      <div class="col-md-3">
        <label class="form-label" for="aLic">Licence</label>
        <input type="text" class="form-control" id="aLic" name="licence" value="{{ $v('licence') }}" list="licList" placeholder="CC BY-NC 4.0">
        <datalist id="licList"><option>CC BY 4.0</option><option>CC BY-NC 4.0</option><option>CC BY-NC-ND 4.0</option></datalist>
      </div>
      <div class="col-12">
        <label class="form-label" for="aKw">Keywords</label>
        <input type="text" class="form-control" id="aKw" name="keywords" value="{{ $v('keywords') }}" placeholder="keyword one, keyword two">
      </div>
      <div class="col-12">
        <label class="form-label" for="aAbs">Abstract</label>
        <textarea class="form-control" id="aAbs" name="abstract" rows="6">{{ $v('abstract') }}</textarea>
      </div>
    </div>
  </div>

  <div class="ga-form-section">
    <h3><span>2</span> Dates</h3>
    <div class="row g-3">
      @foreach (['received' => 'Received', 'revised' => 'Revised', 'accepted' => 'Accepted', 'published_date' => 'Published'] as $f => $label)
        <div class="col-6 col-md-3">
          <label class="form-label" for="d_{{ $f }}">{{ $label }}</label>
          <input type="text" class="form-control" id="d_{{ $f }}" name="{{ $f }}" value="{{ $v($f) }}" placeholder="15 Mar {{ date('Y') }}">
        </div>
      @endforeach
    </div>
  </div>

  <div class="ga-form-section">
    <h3><span>3</span> Links</h3>
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label" for="aDoi">DOI link</label>
        <input type="text" class="form-control" id="aDoi" name="doi" value="{{ $v('doi') }}" placeholder="https://doi.org/…" maxlength="50">
        <div class="ga-help">Max 50 characters.</div>
      </div>
      <div class="col-md-6">
        <label class="form-label" for="aGs">Google Scholar link</label>
        <input type="text" class="form-control" id="aGs" name="googleScholar" value="{{ $v('googleScholar') }}" placeholder="https://scholar.google.com/…">
      </div>
      <div class="col-md-6">
        <label class="form-label" for="aCited">Cited by</label>
        <input type="text" class="form-control" id="aCited" name="cited_by" value="{{ $v('cited_by') }}">
      </div>
    </div>
  </div>

  <div class="ga-form-section">
    <h3><span>4</span> Full-text file</h3>
    @if ($isEdit && $article->file)
      <div class="small mb-2"><i class="fas fa-file-pdf text-danger me-1"></i> Current file:
        <a href="{{ url('assets/articles/' . $article->file) }}" target="_blank">{{ $article->fileOriginalName ?: $article->file }}</a>
      </div>
    @endif
    <input type="file" class="form-control" name="file" accept=".pdf,.docx" {{ $isEdit ? '' : 'required' }}>
    <div class="ga-help">PDF or DOCX. {{ $isEdit ? 'Leave empty to keep the current file.' : '' }}</div>
  </div>

  <div class="d-flex justify-content-end gap-2 mt-3">
    @if (!empty($cancelUrl))
      <a href="{{ $cancelUrl }}" class="btn btn-outline-secondary">Cancel</a>
    @endif
    <button type="submit" class="btn ga-btn-gold"><i class="fas fa-save me-1"></i> {{ $isEdit ? 'Save article' : 'Add article' }}</button>
  </div>
</form>
