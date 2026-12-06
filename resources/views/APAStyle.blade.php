@extends('layout')

@section('title', 'APA Style (6th Edition)')

@section('content')
    @include('partials.content-page-card', ['content' => $data->data])


@endsection
