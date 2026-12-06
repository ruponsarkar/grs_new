@extends('layout')
@section('title', 'Peer Review Policy')
@section('content')
    @include('partials.content-page-card', ['content' => $data->data])

@endsection
