@extends('adminpanel/layout')
@section('title', 'Pages')
@section('breadcrumb', 'Pages')

@section('content')
<div class="ga-card">
  <div class="ga-card-head"><h2><i class="fas fa-file-signature"></i>Website pages</h2></div>
  <div class="ga-card-body">
    <p class="text-muted small mb-3">Choose a page to edit its content. Changes appear on the public website as soon as you save.</p>
    @include('adminpanel.pages._page-picker')
  </div>
</div>
@endsection
