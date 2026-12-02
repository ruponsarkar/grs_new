@extends('adminpanel/layout')

@section('title', 'Add Journal')
@section('breadcrumb', 'Add Journal')

@section('content')
  @include('adminpanel.partials.journal-form', ['journal' => null])
@endsection
