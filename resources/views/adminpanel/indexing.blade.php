@extends('adminpanel/layout')

@section('title', 'Indexing | ' . $journal->j_name)
@section('breadcrumb', 'Indexing')

@section('content')
  @include('adminpanel.partials.journal-tabs', ['journal' => $journal, 'active' => 'indexing'])

  <div class="row g-4">
    <div class="col-lg-4">
      <div class="ga-sticky">
        @include('adminpanel.partials.indexing-add', ['journals' => $journals, 'fixedJournal' => $journal])
      </div>
    </div>

    <div class="col-lg-8">
      <div class="ga-card">
        <div class="ga-card-head"><h2><i class="fas fa-chart-bar"></i>Indexing logos on the website</h2><span class="ms-auto small text-muted">{{ $indexing->count() }}</span></div>
        <div class="ga-card-body">
          @if ($indexing->count())
            <div class="ga-thumb-grid ga-thumb-logos">
              @foreach ($indexing as $data)
                <div class="ga-thumb">
                  <div class="ga-thumb-img"><img src="{{ url('assets/indexing/img/' . $data->img) }}" alt=""></div>
                  <div class="ga-thumb-foot">
                    @if ($data->link)
                      <a href="{{ $data->link }}" target="_blank" rel="noopener" class="ga-ellipsis small" title="{{ $data->link }}">{{ preg_replace('#^https?://(www\.)?#', '', $data->link) }}</a>
                    @else
                      <span class="small text-muted ga-ellipsis">No link</span>
                    @endif
                    <button type="button" class="btn btn-sm btn-outline-secondary" title="Edit" data-bs-toggle="modal" data-bs-target="#editIndexing" data-id="{{ $data->id }}" data-link="{{ $data->link }}" data-img="{{ url('assets/indexing/img/' . $data->img) }}"><i class="fas fa-pen"></i></button>
                    <a href="{{ url('DeleteIndexing/' . $data->id) }}" class="btn btn-sm btn-outline-danger ga-confirm" data-confirm="Remove this indexing logo?" title="Remove"><i class="fas fa-trash-alt"></i></a>
                  </div>
                </div>
              @endforeach
            </div>
          @else
            <div class="ga-empty"><i class="fas fa-chart-bar"></i>No indexing logos for this journal yet.</div>
          @endif
        </div>
      </div>
    </div>
  </div>

  <!-- Edit indexing -->
  <div class="modal fade" id="editIndexing" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <form class="modal-content" method="post" action="{{ url('UpdateIndexing') }}" enctype="multipart/form-data">
        @csrf
        <div class="modal-header"><h2 class="modal-title">Edit indexing</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
        <div class="modal-body">
          <input type="hidden" name="id" id="eiId">
          <div class="ga-logo-preview mb-3"><img id="eiImg" alt=""></div>
          <label class="form-label" for="eiLink">Indexing page link</label>
          <input type="text" class="form-control" name="link" id="eiLink" placeholder="https://">
          <label class="form-label mt-3" for="eiPhoto">Replace logo <span class="text-muted small">(optional)</span></label>
          <input type="file" class="form-control" name="photo" id="eiPhoto" accept=".jpg,.jpeg,.png,.webp">
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary" type="submit">Save</button></div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  document.getElementById('editIndexing').addEventListener('show.bs.modal', function (e) {
    var b = e.relatedTarget;
    document.getElementById('eiId').value = b.dataset.id;
    document.getElementById('eiLink').value = b.dataset.link || '';
    document.getElementById('eiImg').src = b.dataset.img;
    document.getElementById('eiPhoto').value = '';
  });
</script>
@endpush
