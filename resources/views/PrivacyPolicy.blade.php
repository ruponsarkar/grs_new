@extends('layout')
@section('title', 'Privacy Policy')
@section('content')
    @include('partials.content-page-card', ['content' => $data->data])

@endsection
