@extends('layout')

@section('title', 'Google Language Translator')

@section('content')
    <section class="container">
        {!! $data->data !!}
    </section>


@endsection
