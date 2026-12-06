@extends('layout')

@section('title', 'Writing a good research paper')

@section('content')
    @include('partials.content-page-card', ['content' => $data->data])


@endsection
