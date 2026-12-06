@extends('layout')
@section('title', $title)
@section('content')
<section class="container py-5">
  <div class="row justify-content-center"><div class="col-lg-10">
    <div class="grs-card grs-content-page">
      <div class="grs-card-head"><i class="bi bi-file-earmark-text"></i> {{ $title }}</div>
      <div class="grs-card-body p-4 p-md-5">
        @if ($data && $data->data)
          <div class="policy-page-content">{!! $data->data !!}</div>
        @else
          <p class="text-muted mb-0">This policy page is being prepared. Please check back soon.</p>
        @endif
      </div>
    </div>
  </div></div>
</section>
@endsection
