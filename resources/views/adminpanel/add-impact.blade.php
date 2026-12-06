@extends('adminpanel/layout')

@section('title', 'Impact Factor | ' . $journal->j_name)
@section('breadcrumb', 'Journals')

@section('content')
  @include('adminpanel.partials.journal-tabs', ['journal' => $journal, 'active' => 'impact'])

  <div class="row g-4">
    <div class="col-lg-4">
      <form class="ga-card" action="{{ url('add-impact') }}" method="post">
        @csrf
        <input type="hidden" name="id" value="{{ $journal->j_id }}">
        <div class="ga-card-head"><h2><i class="fas fa-plus-circle"></i>Add impact factor</h2></div>
        <div class="ga-card-body">
          <label class="form-label" for="name">Name &amp; value <span class="text-danger">*</span></label>
          <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" placeholder="e.g. SJIF 2025: 5.12" required>
          <label class="form-label mt-3" for="link">Link to verify</label>
          <input type="url" class="form-control" id="link" name="link" value="{{ old('link') }}" placeholder="https://">
          <div class="ga-help">Shown on the journal page exactly as written. Use the link to point to the issuing organisation's listing.</div>
          <button class="btn btn-primary w-100 mt-3" type="submit"><i class="fas fa-plus me-1"></i> Add</button>
        </div>
      </form>
    </div>

    <div class="col-lg-8">
      <div class="ga-card">
        <div class="ga-card-head"><h2><i class="fas fa-trophy"></i>Impact factors on the website</h2><span class="ms-auto small text-muted">{{ $datas->count() }}</span></div>
        @if ($datas->count())
          <ul class="ga-list">
            @foreach ($datas as $i => $data)
              <li>
                <span class="ga-rank">{{ $i + 1 }}</span>
                <div class="ga-ellipsis">
                  <div class="fw-semibold">{{ $data->name }}</div>
                  @if ($data->link)
                    <a href="{{ $data->link }}" target="_blank" rel="noopener" class="small">{{ $data->link }}</a>
                  @else
                    <span class="small text-muted">No link</span>
                  @endif
                </div>
                <a class="btn btn-sm btn-outline-danger ga-confirm" data-confirm="Remove this impact factor?" href="{{ url('delete_impact/' . $data->id) }}" title="Remove"><i class="fas fa-trash-alt"></i></a>
              </li>
            @endforeach
          </ul>
        @else
          <div class="ga-empty"><i class="fas fa-trophy"></i>No impact factors yet.</div>
        @endif
      </div>
    </div>
  </div>
@endsection
