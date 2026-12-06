@extends('layout')

@section('title', 'Manuscript Preparation Guidelines')

@section('content')
    @include('partials.content-page-card', ['content' => $data->data])


@endsection
