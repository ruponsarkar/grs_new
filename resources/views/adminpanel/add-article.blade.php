@extends('adminpanel/layout')

@section('title', $issue->name . ' | Articles')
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
  <span>{{ $issue->name }}</span>
</div>

<div class="ga-card">
  <div class="ga-card-head">
    <h2><i class="fas fa-file-alt"></i>Articles in {{ $issue->name }}</h2>
    <div class="ga-head-actions">
      <a href="{{ url('issues/' . $issue->id) }}" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="fas fa-external-link-alt me-1"></i> View issue</a>
      <button class="btn btn-sm ga-btn-gold" type="button" data-bs-toggle="collapse" data-bs-target="#addArticle" aria-expanded="{{ $errors->any() ? 'true' : 'false' }}"><i class="fas fa-plus me-1"></i> Add article</button>
    </div>
  </div>

  <div class="collapse {{ $errors->any() || $article->isEmpty() ? 'show' : '' }}" id="addArticle">
    <div class="ga-card-body ga-collapse-body">
      @include('adminpanel.partials.article-form', ['article' => null, 'action' => url('addArticleData/' . $id)])
    </div>
  </div>

  @if ($article->count())
    <div class="ga-table-wrap">
      <table class="table table-hover">
        <thead><tr><th>#</th><th>Article</th><th>Type</th><th>Pages</th><th class="text-center">Downloads</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
          @foreach ($article as $data)
            <tr>
              <td class="text-muted">{{ $loop->iteration }}</td>
              <td style="min-width: 300px">
                <div class="fw-semibold" style="color: var(--ga-navy)">{{ $data->name }}</div>
                <div class="small text-muted">{{ Str::limit($data->aname, 90) }}</div>
                @if ($data->doi)
                  <a href="{{ $data->doi }}" target="_blank" class="small">{{ $data->doi }}</a>
                @endif
              </td>
              <td class="small">{{ $data->article_type ?? $data->designation }}</td>
              <td class="small text-nowrap">{{ $data->page }}</td>
              <td class="text-center">{{ $data->count ?? 0 }}</td>
              <td class="text-end text-nowrap">
                <a href="{{ url('update-article/' . $data->id) }}" class="btn btn-sm btn-primary"><i class="fas fa-pen me-1"></i> Edit</a>
                @if ($data->file)
                  <a href="{{ url('assets/articles/' . $data->file) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="Open file"><i class="fas fa-file-pdf"></i></a>
                @endif
                @if ($data->slug)
                  <a href="{{ url('article/' . $data->slug) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="View on website"><i class="fas fa-external-link-alt"></i></a>
                @endif
                <a href="{{ url('delete-article/' . $data->id) }}" class="btn btn-sm btn-outline-danger ga-confirm" data-confirm="Remove this article from the website?" title="Remove"><i class="fas fa-trash-alt"></i></a>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @else
    <div class="ga-empty"><i class="fas fa-file-alt"></i>No articles in this issue yet. Use the form above to add the first one.</div>
  @endif
</div>

@endsection
