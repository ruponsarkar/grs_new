@extends('layout')
@section('title', 'Open Access Policy')
@section('content')
    @include('partials.content-page-card', ['content' => $data->data])

@endsection
