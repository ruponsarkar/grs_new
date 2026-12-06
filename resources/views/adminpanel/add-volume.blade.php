@extends('adminpanel/layout')

@section('title', 'Volumes & Issues')
@section('breadcrumb', 'Volumes & Issues')

@php
  $sel = $selectedJournal ? $journal->firstWhere('j_id', $selectedJournal) : null;
  $shown = $sel ? $volume->where('j_id', $sel->j_id) : $volume;
  $grouped = $shown->groupBy('j_id');
@endphp

@section('content')

@if ($sel)
  @include('adminpanel.partials.journal-tabs', ['journal' => $sel, 'active' => 'volumes'])
@endif

<div class="row g-4">
  <div class="col-lg-4">
    <div class="ga-sticky">
      <form class="ga-card" action="{{ url('addVolume') }}" method="post">
        @csrf
        <div class="ga-card-head"><h2><i class="fas fa-plus-circle"></i>Add volume</h2></div>
        <div class="ga-card-body">
          <label class="form-label" for="vJournal">Journal <span class="text-danger">*</span></label>
          <select name="journal" id="vJournal" class="form-select" required>
            <option value="">Select a journal</option>
            @foreach ($journal as $data)
              <option value="{{ $data->j_id }}" {{ (string) old('journal', $selectedJournal) === (string) $data->j_id ? 'selected' : '' }}>{{ $data->j_name }}{{ $data->active ? '' : ' (hidden)' }}</option>
            @endforeach
          </select>
          <label class="form-label mt-3" for="vName">Volume name <span class="text-danger">*</span></label>
          <input type="text" name="name" id="vName" class="form-control" value="{{ old('name') }}" placeholder="e.g. Volume 3 ({{ date('Y') }})" required>
          <button class="btn btn-primary w-100 mt-3" type="submit"><i class="fas fa-plus me-1"></i> Add volume</button>
        </div>
      </form>

      <div class="ga-card">
        <div class="ga-card-body small text-muted">
          <strong class="d-block mb-1" style="color:var(--ga-navy)"><i class="fas fa-info-circle me-1"></i> How publishing works</strong>
          Journal &rarr; <strong>Volume</strong> &rarr; <strong>Issue</strong> &rarr; <strong>Articles</strong>.
          Add a volume here, open it to add issues, then open an issue to add its articles.
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-8">
    <div class="ga-toolbar">
      <select class="form-select w-auto" onchange="location.href='{{ url('add-volume') }}' + (this.value ? '?journal=' + this.value : '')">
        <option value="">All journals</option>
        @foreach ($journal as $data)
          <option value="{{ $data->j_id }}" {{ (string) $selectedJournal === (string) $data->j_id ? 'selected' : '' }}>{{ $data->j_name }}</option>
        @endforeach
      </select>
      <div class="ga-search ms-auto"><i class="fas fa-search"></i><input type="search" class="form-control" id="vSearch" placeholder="Search volumes…"></div>
    </div>

    @forelse ($grouped as $jid => $vols)
      <div class="ga-card ga-vgroup">
        <div class="ga-card-head">
          <h2><i class="fas fa-book"></i>{{ $vols->first()->j_name }}</h2>
          <span class="ms-auto small text-muted">{{ $vols->count() }} {{ Str::plural('volume', $vols->count()) }}</span>
        </div>
        <div class="ga-table-wrap">
          <table class="table table-hover">
            <thead><tr><th>Volume</th><th class="text-center">Issues</th><th class="text-center">Articles</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
              @foreach ($vols as $data)
                <tr class="ga-vrow" data-text="{{ strtolower($data->name . ' ' . $data->j_name) }}">
                  <td><a href="{{ url('add-issues/' . $data->id) }}" class="fw-semibold">{{ $data->name }}</a></td>
                  <td class="text-center">{{ $issueCounts[$data->id] ?? 0 }}</td>
                  <td class="text-center">{{ $articleCounts[$data->id] ?? 0 }}</td>
                  <td class="text-end text-nowrap">
                    <a href="{{ url('add-issues/' . $data->id) }}" class="btn btn-sm btn-primary"><i class="fas fa-folder-open me-1"></i> Issues</a>
                    <button type="button" class="btn btn-sm btn-outline-secondary" title="Rename" data-bs-toggle="modal" data-bs-target="#renameVolume" data-id="{{ $data->id }}" data-name="{{ $data->name }}"><i class="fas fa-pen"></i></button>
                    <a href="{{ url('all_issues/' . $data->id) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="View on website"><i class="fas fa-external-link-alt"></i></a>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    @empty
      <div class="ga-card"><div class="ga-empty"><i class="fas fa-layer-group"></i>No volumes yet{{ $sel ? ' for this journal' : '' }}. Add one using the form.</div></div>
    @endforelse
  </div>
</div>

<!-- Rename volume -->
<div class="modal fade" id="renameVolume" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form class="modal-content" method="post" action="{{ url('update-volume') }}">
      @csrf
      <div class="modal-header"><h2 class="modal-title">Rename volume</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
      <div class="modal-body">
        <input type="hidden" name="id" id="rvId">
        <label class="form-label" for="rvName">Volume name</label>
        <input type="text" class="form-control" name="name" id="rvName" required>
      </div>
      <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary" type="submit">Save</button></div>
    </form>
  </div>
</div>

@endsection

@push('scripts')
<script>
  document.getElementById('renameVolume').addEventListener('show.bs.modal', function (e) {
    document.getElementById('rvId').value = e.relatedTarget.dataset.id;
    document.getElementById('rvName').value = e.relatedTarget.dataset.name;
  });
  document.getElementById('vSearch').addEventListener('input', function () {
    var q = this.value.trim().toLowerCase();
    document.querySelectorAll('.ga-vrow').forEach(function (r) { r.style.display = !q || r.dataset.text.indexOf(q) !== -1 ? '' : 'none'; });
  });
</script>
@endpush
