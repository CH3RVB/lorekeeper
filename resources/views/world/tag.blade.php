@extends('world.layout')

@section('world-title')
    {{ $tag }}
@endsection

@section('content')
    {!! breadcrumbs(['World' => 'world', 'Tags' => 'world/tags', $tag => 'world/tags/' . $tag]) !!}

    <h1>{{ $tag }}</h1>

    <p>This is a list of all models with the tag {{ $tag }}.</p>

    @if ($info && isset($info->parsed_description))
        <x-admin-edit title="Info" :object="$info" />
        <hr class="w-50">
        {!! $info->parsed_description !!}
        <hr class="w-50">
    @endif

    {!! $models->render() !!}
    @foreach ($models as $model)
        <div class="card mb-3">
            <div class="card-body">
                @switch($model->object_model)
                    @case('App\Models\Item\Item')
                        @include('world._item_entry', ['item' => $model->taggable])
                    @break

                    @default
                        <p class="alert alert-danger">Hrm, it seems like the page wasn't configured to have a visible <strong>{{ class_basename($model->object_model) }}</strong> entry. </p>
                    @break
                @endswitch
            </div>
        </div>
    @endforeach
    {!! $models->render() !!}

    <div class="text-center mt-4 small text-muted">{{ $models->total() }} result{{ $models->total() == 1 ? '' : 's' }} found.</div>
@endsection
