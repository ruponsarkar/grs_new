@extends('layout')

@section('title', 'About Us')

@section('content')
    @include('partials.content-page-card', ['content' => $data->data])


@endsection
