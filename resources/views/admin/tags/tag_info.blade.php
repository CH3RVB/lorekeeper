@extends('admin.layout')

@section('admin-title')
    Tag Info
@endsection

@section('admin-content')
    {!! breadcrumbs(['Admin Panel' => 'admin', 'Tag Info' => 'admin/tags/tag-info']) !!}

    <h1>Tag Info</h1>

    <p>This is a list of tag info. The information will be shown when clicking to view models tagged with the specific tag. Adding information is optional, but can help in cases when further context is necessary. Info will not be displayed in the tag index by itself, a model with the tag must exist before the information to be viewed.</p>

    <div class="text-right mb-3">
        <a class="btn btn-primary" href="{{ url('admin/tags/tag-info/create') }}"><i class="fas fa-plus"></i> Create New Tag Info</a>
    </div>

        {!! $tags->render() !!}
    @if (!count($tags))
        <p>No info found.</p>
    @else
        <table class="table table-sm">
            <tbody>
                @foreach ($tags as $tag)
                    <tr>
                        <td>
                            {!! $tag->displayName !!}
                        </td>
                        <td class="text-right">
                            <a href="{{ url('admin/tags/tag-info/edit/' . $tag->id) }}" class="btn btn-primary">Edit</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
        {!! $tags->render() !!}

@endsection

@section('scripts')
    @parent
@endsection
