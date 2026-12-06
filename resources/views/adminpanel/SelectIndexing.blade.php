@extends('adminpanel/layout')

@section('title', 'Indexing')
@section('breadcrumb', 'Indexing')

@section('content')

<div class="row g-4">
  <div class="col-lg-4">
    <div class="ga-sticky">
      @include('adminpanel.partials.indexing-add', ['journals' => $journals, 'fixedJournal' => null])
    </div>
  </div>

  <div class="col-lg-8">
    @forelse ($journals as $j)
      @php $logos = $indexing[$j->j_id] ?? collect(); @endphp
      <div class="ga-card">
        <div class="ga-card-head">
          <h2><i class="fas fa-book"></i>{{ $j->j_name }}</h2>
          <div class="ga-head-actions">
            <span class="small text-muted align-self-center">{{ $logos->count() }} {{ Str::plural('logo', $logos->count()) }}</span>
            <a href="{{ url('indexingList/' . $j->j_id) }}" class="btn btn-sm btn-primary"><i class="fas fa-cog me-1"></i> Manage</a>
          </div>
        </div>
        <div class="ga-card-body">
          @if ($logos->count())
            <div class="ga-logo-strip">
              @foreach ($logos->take(8) as $l)
                <span><img src="{{ url('assets/indexing/img/' . $l->img) }}" alt=""></span>
              @endforeach
              @if ($logos->count() > 8)
                <a href="{{ url('indexingList/' . $j->j_id) }}" class="ga-logo-more">+{{ $logos->count() - 8 }}</a>
              @endif
            </div>
          @else
            <div class="small text-muted">No indexing logos yet.</div>
          @endif
        </div>
      </div>
    @empty
      <div class="ga-card"><div class="ga-empty"><i class="fas fa-book"></i>Add a journal first.</div></div>
    @endforelse
  </div>
</div>

@endsection
