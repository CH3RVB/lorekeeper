@extends('world.layout')

@section('world-title')
    Tags
@endsection

@section('content')
    {!! breadcrumbs(['World' => 'world', 'Tags' => 'world/tags']) !!}

    <h1>Tags</h1>

    <p>This is a list of all tags on the site, used to organize/categorize various parts of content.</p>

    @foreach ($tags as $tag)
        <span class="badge badge-pill badge-primary h5" style="font-size:1.3em; {{  tagInfo($tag) && tagInfo($tag)->color ? 'background-color: #' . tagInfo($tag)->color . ';' : '' }}">
            <a href="/world/tags/{{ $tag }}" style="{{ tagInfo($tag) && tagInfo($tag)->text_color ? 'color: #' . tagInfo($tag)->text_color . ';' : '' }}">{{ $tag }}</a>
        </span>
    @endforeach
@endsection
