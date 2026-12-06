@extends('adminpanel/layout')

@section('title', 'Manuscripts')
@section('breadcrumb', 'Manuscripts')

@section('meta')
  <meta name="csrf-token" content="{{ csrf_token() }}">
@endsection

@php
  $statusLabel = function ($s) {
      if ($s === null || $s === '') return 'New';
      return [0 => 'Accepted', 1 => 'Draft', 2 => 'Published', 3 => 'Rejected'][(int) $s] ?? 'New';
  };
  $counts = ['All' => $manuscript->count()];
  foreach (['New', 'Draft', 'Accepted', 'Published', 'Rejected'] as $l) {
      $counts[$l] = $manuscript->filter(function ($m) use ($statusLabel, $l) { return $statusLabel($m->status) === $l; })->count();
  }
@endphp

@section('content')

<div class="ga-card">
  <div class="ga-card-head">
    <div class="ga-tabs" id="statusTabs">
      @foreach ($counts as $label => $n)
        <button type="button" data-filter="{{ $label }}" class="{{ $label === 'All' ? 'active' : '' }}">{{ $label }} <span>{{ $n }}</span></button>
      @endforeach
    </div>
    <div class="ga-head-actions">
      <div class="ga-search"><i class="fas fa-search"></i><input type="search" id="msSearch" class="form-control form-control-sm" placeholder="Search ID, title, author, email…"></div>
    </div>
  </div>

  @if ($manuscript->count())
    <div class="ga-table-wrap">
      <table id="tableManu" class="table table-hover">
        <thead>
          <tr>
            <th>#</th>
            <th>Manuscript</th>
            <th>Author</th>
            <th>Journal</th>
            <th>Type / Mode</th>
            <th>Date</th>
            <th>Status</th>
            <th class="text-end">Action</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($manuscript as $key => $data)
            @php $label = $statusLabel($data->status); @endphp
            <tr class="manuscript-row" data-id="{{ $data->m_id }}" data-muuid="{{ $data->muuid }}" data-status-label="{{ $label }}">
              <td class="text-muted">{{ $key + 1 }}</td>
              <td style="min-width: 260px; max-width: 340px">
                <div class="fw-semibold" style="color: var(--ga-navy)">{{ $data->manuscript }}</div>
                <div class="small text-muted">{{ $data->muuid }}</div>
                <a href="{{ url('viewer/' . $data->m_id) }}" class="small"><i class="fas fa-paperclip"></i> {{ $data->file }}</a>
              </td>
              <td style="min-width: 200px">
                <div class="fw-semibold">{{ $data->author }}</div>
                <div class="small"><a href="mailto:{{ $data->email }}">{{ $data->email }}</a></div>
                <div class="small text-muted">{{ $data->mobile }}</div>
                @if ($data->affiliation)
                  <div class="small text-muted" title="{{ $data->affiliation }}">{{ Str::limit($data->affiliation, 60) }}</div>
                @endif
              </td>
              <td style="min-width: 180px; max-width: 240px" class="small">{{ $data->journal }}</td>
              <td class="small text-nowrap">{{ $data->type }}<br><span class="text-muted">{{ $data->mode }}</span></td>
              <td class="small text-nowrap">{{ $data->date }}</td>
              <td><span class="ga-pill ga-pill-{{ strtolower($label) }}">{{ $label }}</span></td>
              <td class="text-end">
                <button type="button" class="btn btn-sm btn-primary update-status-btn text-nowrap" data-bs-toggle="modal" data-bs-target="#updateStatusModal">
                  <i class="fas fa-pen me-1"></i> Status
                </button>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div class="ga-empty d-none" id="msNoMatch"><i class="fas fa-search"></i>No manuscripts match this filter.</div>
  @else
    <div class="ga-empty"><i class="fas fa-inbox"></i>No manuscripts have been submitted yet.</div>
  @endif
</div>

<!-- Status modal -->
<div class="modal fade" id="updateStatusModal" aria-hidden="true" aria-labelledby="updateStatusModalLabel" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="modal-title" id="updateStatusModalLabel">Update manuscript status</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p class="small text-muted mb-2">Manuscript <strong id="modalMuuid"></strong></p>
        <label for="statusSelect" class="form-label">New status</label>
        <select class="form-select" id="statusSelect" required>
          <option value="" selected disabled>Select status</option>
          <option value="0">Accepted</option>
          <option value="1">Draft</option>
          <option value="2">Published</option>
          <option value="3">Rejected</option>
        </select>
        <div class="text-danger small mt-2 d-none" id="statusError"></div>
        <button type="button" class="btn btn-primary w-100 mt-3" id="statusSave">Save status</button>
      </div>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script>
  (function () {
    var rows = Array.prototype.slice.call(document.querySelectorAll('.manuscript-row'));
    var filter = 'All', term = '';
    var noMatch = document.getElementById('msNoMatch');

    function apply() {
      var shown = 0;
      rows.forEach(function (r) {
        var ok = (filter === 'All' || r.dataset.statusLabel === filter) &&
                 (!term || r.textContent.toLowerCase().indexOf(term) !== -1);
        r.style.display = ok ? '' : 'none';
        if (ok) shown++;
      });
      if (noMatch) noMatch.classList.toggle('d-none', shown > 0);
    }

    document.querySelectorAll('#statusTabs button').forEach(function (b) {
      b.addEventListener('click', function () {
        document.querySelectorAll('#statusTabs button').forEach(function (x) { x.classList.remove('active'); });
        b.classList.add('active');
        filter = b.dataset.filter;
        apply();
      });
    });
    var search = document.getElementById('msSearch');
    if (search) search.addEventListener('input', function () { term = search.value.trim().toLowerCase(); apply(); });

    // Status update
    var current = null;
    rows.forEach(function (r) {
      r.querySelector('.update-status-btn').addEventListener('click', function () {
        current = r;
        document.getElementById('modalMuuid').textContent = r.dataset.muuid;
        document.getElementById('statusSelect').value = '';
        document.getElementById('statusError').classList.add('d-none');
      });
    });

    document.getElementById('statusSave').addEventListener('click', async function () {
      var btn = this, err = document.getElementById('statusError');
      var status = document.getElementById('statusSelect').value;
      if (!current || status === '') { err.textContent = 'Please choose a status.'; err.classList.remove('d-none'); return; }
      btn.disabled = true; btn.textContent = 'Saving…';
      try {
        var res = await fetch('{{ url('manuscript-status') }}', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
          },
          body: JSON.stringify({ selectedID: current.dataset.muuid, selectedRowID: current.dataset.id, selectedStatus: status })
        });
        if (!res.ok) throw new Error('Server returned ' + res.status);
        location.reload();
      } catch (e) {
        err.textContent = 'Could not update the status (' + e.message + '). Please try again.';
        err.classList.remove('d-none');
        btn.disabled = false; btn.textContent = 'Save status';
      }
    });
  })();
</script>
@endpush
