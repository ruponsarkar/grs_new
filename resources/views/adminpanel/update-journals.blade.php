@extends('adminpanel/layout')

@section('title', 'Edit ' . $journal->j_name)
@section('breadcrumb', 'Journals')

@section('content')
  @include('adminpanel.partials.journal-tabs', ['journal' => $journal, 'active' => 'details'])
  @include('adminpanel.partials.journal-form', ['journal' => $journal])
@endsection
