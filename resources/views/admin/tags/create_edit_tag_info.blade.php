@extends('admin.layout')

@section('admin-title')
    Tag Info
@endsection

@section('admin-content')
    {!! breadcrumbs(['Admin Panel' => 'admin', 'Tag Info' => 'admin/tags/tag-info', ($tag->id ? 'Edit' : 'Create') . ' Tag Info' => $tag->id ? 'admin/tags/tag-info/edit/' . $tag->id : 'admin/tags/tag-info/create']) !!}

    <h1>{{ $tag->id ? 'Edit' : 'Create' }} Tag Info
        @if ($tag->id)
            <a href="#" class="btn btn-danger float-right delete-tag-button">Delete Tag Info</a>
        @endif
    </h1>

    {!! Form::open(['url' => $tag->id ? 'admin/tags/tag-info/edit/' . $tag->id : 'admin/tags/tag-info/create']) !!}

    <h3>Basic Information</h3>

    <div class="form-group">
        {!! Form::label('Tag') !!}
        {!! Form::text('tag', $tag->tag, ['class' => 'form-control']) !!}
    </div>

    <div class="row">
        <div class="col">
            {!! Form::label('Background Colour (Hex code; optional)') !!}
            <div class="input-group cp">
                {!! Form::text('color', $tag->color, ['class' => 'form-control']) !!}
                <span class="input-group-append">
                    <span class="input-group-text colorpicker-input-addon"><i></i></span>
                </span>
            </div>
        </div>

        <div class="col">
            {!! Form::label('Text Colour (Hex code; optional)') !!}
            <div class="input-group cp">
                {!! Form::text('text_color', $tag->text_color, ['class' => 'form-control']) !!}
                <span class="input-group-append">
                    <span class="input-group-text colorpicker-input-addon"><i></i></span>
                </span>
            </div>
        </div>
    </div>

    <div class="form-group">
        {!! Form::label('Description (Optional)') !!}
        {!! Form::textarea('description', $tag->description, ['class' => 'form-control wysiwyg']) !!}
    </div>


    <div class="text-right">
        {!! Form::submit($tag->id ? 'Edit' : 'Create', ['class' => 'btn btn-primary']) !!}
    </div>

    {!! Form::close() !!}

    @if ($tag->id)
        <h3>Preview</h3>
        <span class="badge badge-pill badge-primary h5" style="font-size:1.3em; {{ $tag->color ? 'background-color: #' . $tag->color . ';' : '' }}">
            <a href="{{ $tag->url }}" style="{{ $tag->text_color ? 'color: #' . $tag->text_color . ';' : '' }}">{{ $tag->tag }}</a>
        </span>
        <hr class="w-50">
        {!! $tag->parsed_description !!}
        <hr class="w-50">
    @endif
@endsection

@section('scripts')
    @parent
    @include('js._tinymce_wysiwyg')
    <script>
        $(document).ready(function() {
            $('.delete-tag-button').on('click', function(e) {
                e.preventDefault();
                loadModal("{{ url('admin/tags/tag-info/delete') }}/{{ $tag->id }}", 'Delete Tag Info');
            });
        });
    </script>
@endsection
