@extends('layout')
@section('title', 'Processing fees')
@section('content')
    @include('partials.content-page-card', ['content' => $data->data])

@endsection
