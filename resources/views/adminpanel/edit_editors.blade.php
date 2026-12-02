@extends('adminpanel/layout')

@section('title', 'Edit Editor')
@section('breadcrumb', 'Editorial Board')

@section('content')
<div class="ga-crumbs"><a href="{{ url('addEditors') }}">Editorial Board</a><span>{{ $editors->name }}</span></div>
<div class="ga-card">
  <div class="ga-card-head"><h2><i class="fas fa-user-edit"></i>Edit editor</h2></div>
  <div class="ga-card-body">
    @include('adminpanel.partials.editor-form', ['editor' => $editors, 'journals' => $journal])
  </div>
</div>
@endsection
