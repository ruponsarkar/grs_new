@extends('layout')

@section('title', 'Research Guidelines')

@section('content')
    @include('partials.content-page-card', ['content' => $data->data])


@endsection
