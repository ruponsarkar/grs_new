@extends('layout')
@section('title', 'Authors Guidelines')

@section('content')

    @include('partials.content-page-card', ['content' => $data->data])



@endsection
