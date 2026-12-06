@extends('layout')

@section('title', 'Publication Ethics and Malpractice Statement')

@section('content')
    @include('partials.content-page-card', ['content' => $data->data])


@endsection
