@extends('layout')

@section('title', 'Google Language Translator')

@section('content')
    @include('partials.content-page-card', ['content' => $data->data])


@endsection
