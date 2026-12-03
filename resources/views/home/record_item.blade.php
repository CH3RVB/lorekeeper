<div class="row world-entry">
    <div class="col-md-3 world-entry-image">
        @if ($item->imageUrl)
            <a href="{{ $item->imageUrl }}" data-lightbox="entry" data-title="{{ $item->name }}"><img src="{{ $item->imageUrl }}" class="world-entry-image {{ $check ? 'record-locked' : '' }}" alt="{{ $item->name }}" /></a>
        @endif
    </div>
    <div class="{{ $item->imageUrl || $item->itemShops->count() ? 'col-md-9' : 'col-12' }}">
        <x-admin-edit title="Item" :object="$item" />
        <h3>
            {!! $item->displayName !!}
            <a href="{{ $item->url }}" class="world-entry-search text-muted">
                <i class="fa-solid fa-filter" data-toggle="tooltip" title="Search in Encyclopedia"></i>
            </a>
        </h3>

        <div class="world-entry-text">

            {!! $item->parsed_description !!}
            @if ($item->children->count())
                <h3>Item Variants</h3>
                {{ $completed }} / {{ $item->children->count() }} variants collected
                @if ($allDone)
                    <i class="fas fa-star text-success" data-toggle="tooltip" title="Complete!"></i>
                @endif
                <div class="row">
                    @foreach ($item->children as $variant)
                        <div class="col-md-3 world-entry-image">
                            @php
                                $varcheck = !$user->items()->where('item_id', $variant->id)->exists();
                            @endphp
                            @if ($variant->imageUrl)
                                <a href="{{ $variant->imageUrl }}" data-lightbox="entry" data-title="{{ $variant->name }}">
                                    <img src="{{ $variant->imageUrl }}" class="world-entry-image {{ $varcheck ? 'record-locked' : '' }}" alt="{{ $variant->name }}" /></a>
                                @include('widgets._object_block', ['object' => $variant])
                            @endif
                            {!! $varcheck ? '<p class="text-danger mb-0">Not Unlocked</p>' : '' !!}
                            {!! $variant->displayName !!}
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
