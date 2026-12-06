@extends('adminpanel/layout')

@section('title', 'Edit Article')
@section('breadcrumb', 'Volumes & Issues')

@section('content')

<div class="ga-crumbs">
  <a href="{{ url('add-volume') }}">Volumes</a>
  @if ($journal)
    <a href="{{ url('add-volume?journal=' . $journal->j_id) }}">{{ $journal->abbr_title ?: $journal->j_name }}</a>
  @endif
  @if ($volume)
    <a href="{{ url('add-issues/' . $volume->id) }}">{{ $volume->name }}</a>
  @endif
  @if ($issue)
    <a href="{{ url('add-article/' . $issue->id) }}">{{ $issue->name }}</a>
  @endif
  <span>Edit article</span>
</div>

<div class="ga-card">
  <div class="ga-card-head">
    <h2><i class="fas fa-pen"></i>Edit article</h2>
    @if ($articles->slug)
      <div class="ga-head-actions"><a href="{{ url('article/' . $articles->slug) }}" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="fas fa-external-link-alt me-1"></i> View on website</a></div>
    @endif
  </div>
  <div class="ga-card-body">
    @include('adminpanel.partials.article-form', [
      'article' => $articles,
      'action' => url('update-article/update-article-data/' . $articles->id),
      'cancelUrl' => $issue ? url('add-article/' . $issue->id) : url('add-volume'),
    ])
  </div>
</div>

@endsection
