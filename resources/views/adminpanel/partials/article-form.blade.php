{{--
  Add / edit article form.  $article = null when adding.  $action = form URL.
  Field names match addArticleData() / updateArticleData().
--}}
@php
  $isEdit = !empty($article);
  $v = function ($f) use ($article) { return old($f, $f === 'article_type' ? ($article->article_type ?? $article->designation ?? '') : ($article->$f ?? '')); };
  $authorRows = old('authors', $articleAuthors ?? [['author_name' => '', 'affiliation' => '', 'is_corresponding' => false]]);
  $savedCorresponding = collect($authorRows)->search(function ($row) { return (bool) data_get($row, 'is_corresponding', false); });
  $correspondingIndex = old('corresponding_author', $savedCorresponding === false ? null : $savedCorresponding);
  $dateInput = function ($field) use ($v) {
    $value = trim((string) $v($field));
    if ($value === '' || preg_match('/^\d{4}$/', $value)) return '';
    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) return $value;
    try { return \Carbon\Carbon::parse($value)->format('Y-m-d'); } catch (\Throwable $e) { return ''; }
  };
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
      <div class="col-12">
        <div class="d-flex align-items-center justify-content-between mb-2"><label class="form-label mb-0">Authors <span class="text-danger">*</span></label><button class="btn btn-sm btn-outline-primary" type="button" id="addArticleAuthor"><i class="fas fa-plus me-1"></i>Add author</button></div>
        <input type="hidden" id="legacyArticleAuthors" name="aname" value="{{ $v('aname') }}">
        <div id="articleAuthorsList">
          @foreach ($authorRows as $index => $author)
            <div class="row g-2 align-items-end mb-3 article-author-row border-bottom pb-3" data-author-row>
              <div class="col-md-3"><label class="form-label small">First name</label><input class="form-control author-name" name="authors[{{ $index }}][given_name]" value="{{ data_get($author, 'given_name', '') }}" maxlength="255" placeholder="First name"></div>
              <div class="col-md-3"><label class="form-label small">Last name</label><input class="form-control" name="authors[{{ $index }}][family_name]" value="{{ data_get($author, 'family_name', '') }}" maxlength="255" placeholder="Last name"></div>
              <div class="col-md-3"><label class="form-label small">Country</label><input class="form-control" name="authors[{{ $index }}][country]" value="{{ data_get($author, 'country', '') }}" maxlength="100" placeholder="Country"></div>
              <div class="col-md-3"><label class="form-check small mb-2"><input class="form-check-input" type="radio" name="corresponding_author" value="{{ $index }}" {{ (string) $correspondingIndex === (string) $index ? 'checked' : '' }}> Primary contact / corresponding</label></div>
              <div class="col-md-8"><label class="form-label small">Affiliation(s)</label><input class="form-control" name="authors[{{ $index }}][affiliation]" value="{{ data_get($author, 'affiliation', '') }}" maxlength="2000" placeholder="Department, institution, city, country; second affiliation"></div>
              <div class="col-md-3"><label class="form-label small">Email</label><input class="form-control" type="email" name="authors[{{ $index }}][email]" value="{{ data_get($author, 'email', '') }}" maxlength="255" placeholder="Optional"></div>
              <div class="col-md-1"><button type="button" class="btn btn-sm btn-outline-danger remove-author" aria-label="Remove author"><i class="fas fa-times"></i></button></div>
            </div>
          @endforeach
        </div>
        <div class="ga-help">Author fields follow OJS contributor metadata (given name, family name, affiliation, country, sequence, and primary contact). Separate multiple affiliations for one author with a semicolon. The primary contact is marked with an asterisk; repeated affiliations are numbered and grouped on the article page.</div>
        @error('aname')<div class="text-danger small">{{ $message }}</div>@enderror
        @error('authors')<div class="text-danger small">{{ $message }}</div>@enderror
      </div>
      <div class="col-md-4">
        <label class="form-label" for="aType">Article type</label>
        <input type="text" class="form-control" id="aType" name="article_type" value="{{ $v('article_type') }}" list="typeList" placeholder="Research Article">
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
          <input type="date" class="form-control" id="d_{{ $f }}" name="{{ $f }}" value="{{ $dateInput($f) }}">
          @if ($isEdit && !$dateInput($f) && $v($f))<input type="hidden" name="legacy_{{ $f }}" value="{{ $v($f) }}">@endif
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

@push('scripts')
<script>
(function () {
  var list = document.getElementById('articleAuthorsList');
  var add = document.getElementById('addArticleAuthor');
  if (!list || !add) return;
  var form = list.closest('form');
  var nextIndex = Array.prototype.reduce.call(list.querySelectorAll('[data-author-row]'), function (max, row) {
    var input = row.querySelector('.author-name');
    var match = input && input.name.match(/authors\[(\d+)\]/);
    return match ? Math.max(max, parseInt(match[1], 10) + 1) : max;
  }, 0);
  add.addEventListener('click', function () {
    var index = nextIndex++;
    var row = document.createElement('div');
    row.className = 'row g-2 align-items-end mb-3 article-author-row border-bottom pb-3';
    row.setAttribute('data-author-row', '');
    row.innerHTML = '<div class="col-md-3"><label class="form-label small">First name</label><input class="form-control author-name" name="authors[' + index + '][given_name]" maxlength="255" placeholder="First name"></div>' +
      '<div class="col-md-3"><label class="form-label small">Last name</label><input class="form-control" name="authors[' + index + '][family_name]" maxlength="255" placeholder="Last name"></div>' +
      '<div class="col-md-3"><label class="form-label small">Country</label><input class="form-control" name="authors[' + index + '][country]" maxlength="100" placeholder="Country"></div>' +
      '<div class="col-md-3"><label class="form-check small mb-2"><input class="form-check-input" type="radio" name="corresponding_author" value="' + index + '"> Primary contact / corresponding</label></div>' +
      '<div class="col-md-8"><label class="form-label small">Affiliation(s)</label><input class="form-control" name="authors[' + index + '][affiliation]" maxlength="2000" placeholder="Department, institution, city, country; second affiliation"></div>' +
      '<div class="col-md-3"><label class="form-label small">Email</label><input class="form-control" type="email" name="authors[' + index + '][email]" maxlength="255" placeholder="Optional"></div>' +
      '<div class="col-md-1"><button type="button" class="btn btn-sm btn-outline-danger remove-author" aria-label="Remove author"><i class="fas fa-times"></i></button></div>';
    list.appendChild(row);
    row.querySelector('.author-name').focus();
  });
  list.addEventListener('click', function (event) {
    var remove = event.target.closest('.remove-author');
    if (remove) remove.closest('[data-author-row]').remove();
  });
  form.addEventListener('submit', function () {
    var names = Array.prototype.map.call(list.querySelectorAll('[data-author-row]'), function (row) {
      return [row.querySelector('[name$="[given_name]"]').value.trim(), row.querySelector('[name$="[family_name]"]').value.trim()].filter(Boolean).join(' ');
    }).filter(Boolean);
    document.getElementById('legacyArticleAuthors').value = names.join(', ');
  });
})();
</script>
@endpush
