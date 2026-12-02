@extends('adminpanel/layout')

@section('title', $volume->name . ' | Issues')
@section('breadcrumb', 'Volumes & Issues')

@section('content')

<div class="ga-crumbs">
  <a href="{{ url('add-volume') }}">Volumes</a>
  @if ($journal)
    <a href="{{ url('add-volume?journal=' . $journal->j_id) }}">{{ $journal->abbr_title ?: $journal->j_name }}</a>
  @endif
  <span>{{ $volume->name }}</span>
</div>

<div class="row g-4">
  <div class="col-lg-4">
    <div class="ga-sticky">
      <form class="ga-card" action="{{ url('add-issues/' . $id) }}" method="post">
        @csrf
        <div class="ga-card-head"><h2><i class="fas fa-plus-circle"></i>Add issue</h2></div>
        <div class="ga-card-body">
          <div class="small text-muted mb-2">To <strong>{{ $volume->name }}</strong>{{ $journal ? ' of ' . $journal->j_name : '' }}</div>
          <label class="form-label" for="iName">Issue name <span class="text-danger">*</span></label>
          <input type="text" class="form-control" id="iName" name="name" value="{{ old('name') }}" placeholder="e.g. Issue {{ $issues->count() + 1 }} (Jan–Jun {{ date('Y') }})" required>
          <button class="btn btn-primary w-100 mt-3" type="submit"><i class="fas fa-plus me-1"></i> Add issue</button>
        </div>
      </form>
      <a href="{{ url('all_issues/' . $volume->id) }}" target="_blank" class="btn btn-outline-secondary w-100"><i class="fas fa-external-link-alt me-1"></i> View volume on website</a>
    </div>
  </div>

  <div class="col-lg-8">
    <div class="ga-card">
      <div class="ga-card-head"><h2><i class="fas fa-folder-open"></i>Issues in {{ $volume->name }}</h2><span class="ms-auto small text-muted">{{ $issues->count() }}</span></div>
      @if ($issues->count())
        <ul class="ga-list ga-issue-list">
          @foreach ($issues as $data)
            <li>
              <span class="ga-rank">{{ $loop->iteration }}</span>
              <div class="ga-ellipsis">
                <a href="{{ url('add-article/' . $data->id) }}" class="fw-semibold">{{ $data->name }}</a>
                <div class="small text-muted">{{ $articleCounts[$data->id] ?? 0 }} {{ Str::plural('article', $articleCounts[$data->id] ?? 0) }}</div>
              </div>
              <a href="{{ url('add-article/' . $data->id) }}" class="btn btn-sm btn-primary text-nowrap"><i class="fas fa-file-alt me-1"></i> Articles</a>
              <button type="button" class="btn btn-sm btn-outline-secondary" title="Rename" data-bs-toggle="modal" data-bs-target="#renameIssue" data-id="{{ $data->id }}" data-name="{{ $data->name }}"><i class="fas fa-pen"></i></button>
              <a href="{{ url('issues/' . $data->id) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="View on website"><i class="fas fa-external-link-alt"></i></a>
              <a href="{{ url('delete-issues/' . $data->id) }}" class="btn btn-sm btn-outline-danger ga-confirm" data-confirm="Remove &quot;{{ $data->name }}&quot;? Its articles will no longer be listed under it." title="Remove"><i class="fas fa-trash-alt"></i></a>
            </li>
          @endforeach
        </ul>
      @else
        <div class="ga-empty"><i class="fas fa-folder-open"></i>No issues in this volume yet.</div>
      @endif
    </div>
  </div>
</div>

<!-- Rename issue -->
<div class="modal fade" id="renameIssue" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form class="modal-content" method="post" action="{{ url('update-issues') }}">
      @csrf
      <div class="modal-header"><h2 class="modal-title">Rename issue</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
      <div class="modal-body">
        <input type="hidden" name="id" id="riId">
        <label class="form-label" for="riName">Issue name</label>
        <input type="text" class="form-control" name="name" id="riName" required>
      </div>
      <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary" type="submit">Save</button></div>
    </form>
  </div>
</div>

@endsection

@push('scripts')
<script>
  document.getElementById('renameIssue').addEventListener('show.bs.modal', function (e) {
    document.getElementById('riId').value = e.relatedTarget.dataset.id;
    document.getElementById('riName').value = e.relatedTarget.dataset.name;
  });
</script>
@endpush
