@extends('layout')
@section('title', 'Editors Guidelines')
@section('content')

    @include('partials.content-page-card', ['content' => $data->data])

@endsection
