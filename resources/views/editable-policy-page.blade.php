@extends('layout')
@section('title', $title)
@section('content')
<section class="container py-5">
  <div class="row justify-content-center"><div class="col-lg-10">
    <h1 class="mb-4">{{ $title }}</h1>
    @if ($data && $data->data)
      <div class="policy-page-content">{!! $data->data !!}</div>
    @else
      <p class="text-muted">This policy page is being prepared. Please check back soon.</p>
    @endif
  </div></div>
</section>
@endsection
