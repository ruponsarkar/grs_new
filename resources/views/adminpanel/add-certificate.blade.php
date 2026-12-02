@extends('adminpanel/layout')

@section('title', 'Certificates | ' . $journal->j_name)
@section('breadcrumb', 'Journals')

@section('content')
  @include('adminpanel.partials.journal-tabs', ['journal' => $journal, 'active' => 'certificates'])

  <div class="row g-4">
    <div class="col-lg-4">
      <form class="ga-card" action="{{ url('add-certificate') }}" method="post" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="id" value="{{ $journal->j_id }}">
        <div class="ga-card-head"><h2><i class="fas fa-upload"></i>Upload certificate</h2></div>
        <div class="ga-card-body">
          <label class="form-label" for="title">Title <span class="text-danger">*</span></label>
          <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}" placeholder="e.g. Impact Factor Certificate 2025" required>
          <label class="form-label mt-3" for="certFile">Image <span class="text-danger">*</span></label>
          <input class="form-control" type="file" name="file" id="certFile" accept=".jpg,.jpeg,.png,.webp" required>
          <div class="ga-help">JPG, PNG or WebP, max 6 MB.</div>
          <img id="certPreview" class="ga-cert-preview d-none" alt="">
          <button class="btn btn-primary w-100 mt-3" type="submit"><i class="fas fa-upload me-1"></i> Upload</button>
        </div>
      </form>
    </div>

    <div class="col-lg-8">
      <div class="ga-card">
        <div class="ga-card-head"><h2><i class="fas fa-certificate"></i>Certificates on the website</h2><span class="ms-auto small text-muted">{{ $datas->count() }}</span></div>
        <div class="ga-card-body">
          @if ($datas->count())
            <div class="ga-thumb-grid">
              @foreach ($datas as $data)
                <div class="ga-thumb">
                  <a href="{{ url('assets/certificate/' . $data->file) }}" target="_blank"><img src="{{ url('assets/certificate/' . $data->file) }}" alt="{{ $data->title ?? '' }}"></a>
                  <div class="ga-thumb-foot">
                    <span class="ga-ellipsis small fw-semibold" title="{{ $data->title ?? '' }}">{{ $data->title ?? 'Certificate' }}</span>
                    <a class="btn btn-sm btn-outline-danger ga-confirm" data-confirm="Remove this certificate?" href="{{ url('delete_certificate/' . $data->id) }}" title="Remove"><i class="fas fa-trash-alt"></i></a>
                  </div>
                </div>
              @endforeach
            </div>
          @else
            <div class="ga-empty"><i class="fas fa-certificate"></i>No certificates yet.</div>
          @endif
        </div>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  document.getElementById('certFile').addEventListener('change', function () {
    var img = document.getElementById('certPreview');
    if (this.files[0]) { img.src = URL.createObjectURL(this.files[0]); img.classList.remove('d-none'); }
  });
</script>
@endpush
