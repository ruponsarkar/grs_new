@extends('adminpanel/layout')

@section('title', 'Editorial Board')
@section('breadcrumb', 'Editorial Board')

@php
  $journalNames = $journal->pluck('j_name', 'j_id');
  $sel = $selectedJournal ? $journal->firstWhere('j_id', $selectedJournal) : null;
@endphp

@section('content')

@if ($sel)
  @include('adminpanel.partials.journal-tabs', ['journal' => $sel, 'active' => 'editors'])
@endif

<div class="ga-card">
  <div class="ga-card-head">
    <h2><i class="fas fa-user-plus"></i>Add editor</h2>
    <div class="ga-head-actions">
      <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#addEditor">Show / hide form</button>
    </div>
  </div>
  <div class="collapse {{ $errors->any() || $editors->isEmpty() || $sel ? 'show' : '' }}" id="addEditor">
    <div class="ga-card-body">
      @include('adminpanel.partials.editor-form', ['editor' => null, 'journals' => $journal, 'preselect' => $selectedJournal])
    </div>
  </div>
</div>

<div class="ga-toolbar">
  <select class="form-select w-auto" id="edJ">
    <option value="">All journals</option>
    @foreach ($journal as $j)
      <option value="{{ $j->j_id }}" {{ (string) $selectedJournal === (string) $j->j_id ? 'selected' : '' }}>{{ $j->j_name }}</option>
    @endforeach
  </select>
  <div class="ga-tabs" id="edRole">
    <button type="button" class="active" data-r="">All <span>{{ $editors->count() }}</span></button>
    <button type="button" data-r="chief">Chief <span>{{ $editors->where('type', 'chief')->count() }}</span></button>
    <button type="button" data-r="ass">Associate <span>{{ $editors->where('type', 'ass')->count() }}</span></button>
  </div>
  <div class="ga-search ms-auto"><i class="fas fa-search"></i><input type="search" class="form-control" id="edQ" placeholder="Search name or university…"></div>
</div>

@if ($editors->count())
  <div class="ga-people">
    @foreach ($editors as $data)
      <div class="ga-card ga-person" data-j="{{ $data->j_id }}" data-r="{{ $data->type }}" data-text="{{ strtolower($data->name . ' ' . $data->university) }}">
        <img src="{{ url('assets/img/editor-img/' . $data->image) }}" alt="" onerror="this.src='{{ url('admin/assets/img/avatar5.png') }}'">
        <div class="min-w-0 flex-grow-1">
          <span class="ga-pill {{ $data->type === 'chief' ? 'ga-pill-draft' : 'ga-pill-published' }}">{{ $data->type === 'chief' ? 'Editor-in-Chief' : 'Associate Editor' }}</span>
          <h3>{{ $data->name }}</h3>
          @if ($data->university)<div class="small text-muted">{{ $data->university }}</div>@endif
          <div class="small mt-1" style="color: var(--ga-navy)"><i class="fas fa-book me-1"></i>{{ $journalNames[$data->j_id] ?? 'Unknown journal' }}</div>
          @if ($data->profile)
            <a href="{{ $data->profile }}" target="_blank" rel="noopener" class="small"><i class="fas fa-link me-1"></i>Profile</a>
          @endif
        </div>
        <div class="ga-person-actions">
          <a href="{{ url('edit_editor/' . $data->id) }}" class="btn btn-sm btn-primary" title="Edit"><i class="fas fa-pen"></i></a>
          <a href="{{ url('delete_editors/' . $data->id) }}" class="btn btn-sm btn-outline-danger ga-confirm" data-confirm="Remove {{ $data->name }} from the editorial board?" title="Remove"><i class="fas fa-trash-alt"></i></a>
        </div>
      </div>
    @endforeach
  </div>
  <div class="ga-empty d-none" id="edNone"><i class="fas fa-users"></i>No editors match.</div>
@else
  <div class="ga-card"><div class="ga-empty"><i class="fas fa-users"></i>No editors yet.</div></div>
@endif

@endsection

@push('scripts')
<script>
  (function () {
    var cards = document.querySelectorAll('.ga-person'), j = document.getElementById('edJ'), q = document.getElementById('edQ'), r = '';
    function apply() {
      var n = 0, qv = q.value.trim().toLowerCase();
      cards.forEach(function (c) {
        var ok = (!j.value || c.dataset.j === j.value) && (!r || c.dataset.r === r) && (!qv || c.dataset.text.indexOf(qv) !== -1);
        c.style.display = ok ? '' : 'none'; if (ok) n++;
      });
      var none = document.getElementById('edNone'); if (none) none.classList.toggle('d-none', n > 0);
    }
    j.addEventListener('change', apply); q.addEventListener('input', apply);
    document.querySelectorAll('#edRole button').forEach(function (b) {
      b.addEventListener('click', function () {
        document.querySelectorAll('#edRole button').forEach(function (x) { x.classList.remove('active'); });
        b.classList.add('active'); r = b.dataset.r; apply();
      });
    });
    apply();
  })();
</script>
@endpush
