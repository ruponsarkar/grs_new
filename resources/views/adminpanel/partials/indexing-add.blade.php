{{-- Add-indexing form. $journals = list; $fixedJournal = journal object to lock the choice (or null) --}}
<form class="ga-card" action="{{ url('addIndexing') }}" method="post" enctype="multipart/form-data">
  @csrf
  <div class="ga-card-head"><h2><i class="fas fa-plus-circle"></i>Add indexing</h2></div>
  <div class="ga-card-body">
    @if ($fixedJournal)
      <input type="hidden" name="journal" value="{{ $fixedJournal->j_id }}">
    @else
      <label class="form-label" for="ixJournal">Journal <span class="text-danger">*</span></label>
      <select name="journal" id="ixJournal" class="form-select" required>
        <option value="">Select a journal</option>
        @foreach ($journals as $data)
          <option value="{{ $data->j_id }}" {{ (string) old('journal') === (string) $data->j_id ? 'selected' : '' }}>{{ $data->j_name }}</option>
        @endforeach
      </select>
    @endif
    <label class="form-label {{ $fixedJournal ? '' : 'mt-3' }}" for="ixLink">Indexing page link</label>
    <input type="text" name="link" id="ixLink" class="form-control" value="{{ old('link') }}" placeholder="https://">
    <div class="ga-help">Where visitors can verify the listing.</div>
    <label class="form-label mt-3" for="ixPhoto">Logo <span class="text-danger">*</span></label>
    <input type="file" name="photo" id="ixPhoto" class="form-control" accept=".jpg,.jpeg,.png,.webp" required>
    <div class="ga-logo-preview d-none" id="ixPrev"><img alt=""></div>
    <button class="btn btn-primary w-100 mt-3" type="submit"><i class="fas fa-plus me-1"></i> Add</button>
  </div>
</form>

@push('scripts')
<script>
  document.getElementById('ixPhoto').addEventListener('change', function () {
    if (!this.files[0]) return;
    var box = document.getElementById('ixPrev');
    box.querySelector('img').src = URL.createObjectURL(this.files[0]);
    box.classList.remove('d-none');
  });
</script>
@endpush
