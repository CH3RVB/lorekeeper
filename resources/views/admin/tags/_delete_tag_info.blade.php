@if ($tag)
    {!! Form::open(['url' => 'admin/tags/tag-info/delete/' . $tag->id]) !!}

    <p>You are about to delete the tag info <strong>{{ $tag->tag }}</strong>. This is not reversible.</p>
    <p>Are you sure you want to delete <strong>{{ $tag->tag }}</strong>?</p>

    <div class="text-right">
        {!! Form::submit('Delete Info', ['class' => 'btn btn-danger']) !!}
    </div>

    {!! Form::close() !!}
@else
    Invalid info selected.
@endif
