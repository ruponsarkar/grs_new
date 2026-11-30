@extends('adminpanel/layout')
@section('title', 'Edit ' . $pages[$type][0])
@section('breadcrumb', 'Pages')

@push('styles')
  <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
@endpush

@section('content')
<div class="ga-card">
  <div class="ga-card-head"><h2><i class="fas fa-file-signature"></i>Website pages</h2></div>
  <div class="ga-card-body">
    @include('adminpanel.pages._page-picker', ['type' => $type])
  </div>
</div>

<form action="{{ url('savePageData') }}" method="post" class="ga-card">
  @csrf
  <input type="hidden" name="type" value="{{ $type }}">
  <div class="ga-card-head">
    <h2><i class="fas fa-pen"></i>{{ $pages[$type][0] }}</h2>
    <div class="ga-head-actions">
      <a href="{{ url($pages[$type][1]) }}" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="fas fa-external-link-alt me-1"></i> View page</a>
      <button class="btn btn-sm ga-btn-gold"><i class="fas fa-save me-1"></i> Save</button>
    </div>
  </div>
  <div class="ga-card-body">
    @if (!$data)
      <div class="ga-flash ga-flash-ok mb-3" style="background:#fff8e6;color:#8a6100;border-color:#f3dc9f"><i class="fas fa-info-circle"></i><div>This page has no content yet. Write it below and save to publish it.</div></div>
    @endif
    <textarea class="form-control" id="pageEditor" name="data">{{ $data->data ?? '' }}</textarea>
  </div>
</form>
@endsection

@push('scripts')
  <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
  <script>
    $('#pageEditor').summernote({
      placeholder: 'Write the page content here…',
      tabsize: 2,
      height: 480,
      toolbar: [
        ['style', ['style']],
        ['font', ['bold', 'italic', 'underline', 'clear']],
        ['para', ['ul', 'ol', 'paragraph']],
        ['insert', ['link', 'picture', 'table', 'hr']],
        ['view', ['codeview', 'fullscreen']]
      ]
    });
  </script>
@endpush
