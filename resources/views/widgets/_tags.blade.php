@if ($object->hasTags)
    <div class="text-center">
        @foreach ($object->modelTags as $tag)
            <span class="badge badge-pill badge-primary h5" style="font-size:1em; {{ tagInfo($tag->tag) && tagInfo($tag->tag)->color ? 'background-color: #' . tagInfo($tag->tag)->color . ';' : '' }}">
                <a href="{{ $tag->url }}" style="{{ tagInfo($tag->tag) && tagInfo($tag->tag)->text_color ? 'color: #' . tagInfo($tag->tag)->text_color . ';' : '' }}">{{ $tag->tag }}</a>
            </span>
        @endforeach
    </div>
@endif
