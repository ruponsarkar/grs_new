<?xml version="1.0" encoding="UTF-8"?>
<articles xmlns="http://pkp.sfu.ca" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:schemaLocation="http://pkp.sfu.ca native.xsd">
  <article locale="en" status="3" current_publication_id="{{ $article->id }}" stage="production">
    <id type="internal" advice="ignore">{{ $article->id }}</id>
    <publication version="1" status="3"@if($primaryContactId) primary_contact_id="{{ $primaryContactId }}"@endif url_path="{{ $article->slug }}" seq="0" access_status="0"@if($publicationDate) date_published="{{ $publicationDate }}"@endif>
      <id type="internal" advice="ignore">{{ $article->id }}</id>
      @if($article->doi)<id type="doi">{{ $article->doi }}</id>@endif
      <title locale="en">{{ $article->name }}</title>
      @if($article->abstract)<abstract locale="en">{{ strip_tags($article->abstract) }}</abstract>@endif
      @if($article->article_type ?? $article->designation)<type locale="en">{{ $article->article_type ?? $article->designation }}</type>@endif
      @if($article->keywords)
        <keywords locale="en">
          @foreach(array_filter(array_map('trim', preg_split('/[,;]/', $article->keywords)), 'strlen') as $keyword)
            <keyword><name>{{ $keyword }}</name></keyword>
          @endforeach
        </keywords>
      @endif
      <authors>
        @foreach($authors as $author)
          <author include_in_browse="true" user_group_ref="Author" seq="{{ $loop->index }}" id="{{ $author->id }}" contributor_type="author" primary_contact="{{ $author->is_corresponding ? 'true' : 'false' }}">
            <givenname locale="en">{{ $author->given_name ?: $author->author_name }}</givenname>
            @if($author->family_name)<familyname locale="en">{{ $author->family_name }}</familyname>@endif
            @foreach(array_filter(array_map('trim', explode(';', (string) $author->affiliation)), 'strlen') as $affiliation)
              <affiliation><name locale="en">{{ $affiliation }}</name></affiliation>
            @endforeach
            @if($author->country)<country>{{ $author->country }}</country>@endif
            @if($author->email)<email>{{ $author->email }}</email>@endif
            <contributor_roles><contributor_role_id>1</contributor_role_id></contributor_roles>
          </author>
        @endforeach
      </authors>
      @if($article->page)<pages>{{ $article->page }}</pages>@endif
    </publication>
  </article>
</articles>
