@extends('layout')
@section('title', 'Reviews Guidelines')
@section('content')
    @include('partials.content-page-card', ['content' => $data->data])

@endsection
