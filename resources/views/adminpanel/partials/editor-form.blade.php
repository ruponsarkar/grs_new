{{-- Add / edit editor form. $editor = null when adding; $journals = journal list; $preselect = journal id --}}
@php
  $isEdit = !empty($editor);
  $v = function ($f, $col = null) use ($editor) { $col = $col ?: $f; return old($f, $editor->$col ?? ''); };
  $currentJournal = old('journal', $editor->j_id ?? ($preselect ?? ''));
@endphp
<form action="{{ $isEdit ? url('edit_editor/updateEditors/' . $editor->id) : url('editors') }}" method="post" enctype="multipart/form-data">
  @csrf
  <div class="row g-3">
    <div class="col-md-3 text-center">
      <img id="edPreview" class="ga-avatar-lg {{ $isEdit && $editor->image ? '' : 'd-none' }}" src="{{ $isEdit && $editor->image ? url('assets/img/editor-img/' . $editor->image) : '' }}" alt="">
      <div id="edPreviewEmpty" class="ga-avatar-lg ga-avatar-empty {{ $isEdit && $editor->image ? 'd-none' : '' }}"><i class="fas fa-user"></i></div>
      <label class="btn btn-sm btn-outline-secondary mt-2 w-100">
        <i class="fas fa-camera me-1"></i> {{ $isEdit ? 'Change photo' : 'Choose photo' }}
        <input type="file" name="photo" id="edPhoto" accept=".jpg,.jpeg,.png,.webp" class="d-none" {{ $isEdit ? '' : 'required' }}>
      </label>
      <div class="ga-help">Square photo works best.{{ $isEdit ? '' : ' Required.' }}</div>
    </div>
    <div class="col-md-9">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label" for="edName">Full name <span class="text-danger">*</span></label>
          <input type="text" class="form-control" id="edName" name="name" value="{{ $v('name') }}" placeholder="Dr. Full Name" required>
        </div>
        <div class="col-md-6">
          <label class="form-label" for="edUni">University / institution</label>
          <input type="text" class="form-control" id="edUni" name="university" value="{{ $v('university') }}">
        </div>
        <div class="col-md-6">
          <label class="form-label" for="edJournal">Journal <span class="text-danger">*</span></label>
          <select class="form-select" id="edJournal" name="journal" required>
            <option value="">Select a journal</option>
            @foreach ($journals as $j)
              <option value="{{ $j->j_id }}" {{ (string) $currentJournal === (string) $j->j_id ? 'selected' : '' }}>{{ $j->j_name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label d-block">Role <span class="text-danger">*</span></label>
          @php $role = old('type', $editor->type ?? 'ass'); @endphp
          <div class="btn-group w-100" role="group">
            <input type="radio" class="btn-check" name="type" id="roleChief" value="chief" {{ $role === 'chief' ? 'checked' : '' }} required>
            <label class="btn btn-outline-primary" for="roleChief">Editor-in-Chief</label>
            <input type="radio" class="btn-check" name="type" id="roleAss" value="ass" {{ $role !== 'chief' ? 'checked' : '' }}>
            <label class="btn btn-outline-primary" for="roleAss">Associate Editor</label>
          </div>
        </div>
        <div class="col-12">
          <label class="form-label" for="edProfile">Profile link</label>
          <input type="text" class="form-control" id="edProfile" name="profile" value="{{ $v('profile') }}" placeholder="https://orcid.org/… or university page">
        </div>
        <div class="col-12">
          <label class="form-label" for="edDetails">Short bio <span class="text-muted small">(optional)</span></label>
          <textarea class="form-control" id="edDetails" name="details" rows="3">{{ $v('details') }}</textarea>
        </div>
      </div>
    </div>
  </div>
  <div class="d-flex justify-content-end gap-2 mt-3">
    @if ($isEdit)<a href="{{ url('addEditors') }}" class="btn btn-outline-secondary">Cancel</a>@endif
    <button type="submit" class="btn ga-btn-gold"><i class="fas fa-save me-1"></i> {{ $isEdit ? 'Save editor' : 'Add editor' }}</button>
  </div>
</form>

@push('scripts')
<script>
  document.getElementById('edPhoto').addEventListener('change', function () {
    if (!this.files[0]) return;
    var img = document.getElementById('edPreview');
    img.src = URL.createObjectURL(this.files[0]);
    img.classList.remove('d-none');
    document.getElementById('edPreviewEmpty').classList.add('d-none');
  });
</script>
@endpush
