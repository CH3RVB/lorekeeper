@if ($cs && !isset($data['item_id']))
    <div class="card-header h2">Item Update</div>
    <div class="card-body">
        <p>This will prepare a request to approve a design update for your character, which will allow you to upload a new masterlist image, list their new traits and spend items/currency on the design. You will be able to edit the contents of your
            request as much as you like before submission. Staff will be able to view the draft and provide feedback. </p>
        <p>Please select a character to update. After you've made your selection, click "save draft" to lock in your choice. <strong>You cannot change the character after it's set,</strong> but you may always delete this draft instead.</p>
        <div class="form-group">
            {!! Form::select('item_id', $charSelect, null, ['class' => 'form-control char-select', 'placeholder' => 'Select Character']) !!}
        </div>
    </div>
@else
    <div class="card-header h2">{{ !$cs ? 'Item Submission' : 'Item Update' }} Request</div>
    <div class="card-body">
        <p>{{ !$cs ? 'Item submission' : 'Item update' }} requests allow you to submit updates for an onsite item, or upload a new item to the site. </p>
    </div>

    @if ((isset($staffView) && $staffView && Auth::check() && $submission->status == 'Pending'))

        <h3>Basic Information</h3>

        <div class="form-group">
            {!! Form::label('Name') !!}
            {!! Form::text('name', $data['name'] ?? null, ['class' => 'form-control']) !!}
        </div>

        <div class="form-group">
            <div class="row">
                <div class="col-md">
                    {!! Form::label('World Page Image (Optional)') !!} {!! add_help('This image is used only on the world information pages.') !!}
                    <div>{!! Form::file('image') !!}</div>
                    <div class="text-muted">Recommended size: 100px x 100px</div>
                    @if ($submission->getData()['image'])
                        <div class="form-check">
                            {!! Form::checkbox('remove_image', 1, false, ['class' => 'form-check-input']) !!}
                            {!! Form::label('remove_image', 'Remove current image', ['class' => 'form-check-label']) !!}
                        </div>
                    @endif
                </div>
                @if ($submission->getData()['image'])
                    <div class="col-md">
                        <img src="{{ $submission->getData()['image'] }}" class="img-fluid" style="max-height:{{ Config::get('lorekeeper.settings.masterlist_thumbnails.width') }}px">
                    </div>
                @endif
            </div>
        </div>

        <div class="row">
            <div class="col-md">
                <div class="form-group">
                    {!! Form::label('Item Category (Optional)') !!}
                    {!! Form::select('item_category_id', $item_categories, $data['item_category_id'] ?? null, ['class' => 'form-control']) !!}
                </div>
            </div>
            @if (Config::get('lorekeeper.extensions.item_entry_expansion.extra_fields'))
                <div class="col-md">
                    <div class="form-group">
                        {!! Form::label('Item Rarity (Optional)') !!} {!! add_help('This should be a number.') !!}
                        {!! Form::number('rarity', $data['data']['rarity'] ?? '', ['class' => 'form-control']) !!}
                    </div>
                </div>
            @endif
        </div>

        @if (Config::get('lorekeeper.extensions.item_entry_expansion.extra_fields'))
            <div class="row">
                <div class="col-md">
                    <div class="form-group">
                        {!! Form::label('Reference Link (Optional)') !!} {!! add_help('An optional link to an additional reference') !!}
                        {!! Form::text('reference_url', $data['reference_url'] ?? null, ['class' => 'form-control']) !!}
                    </div>
                </div>
                <div class="col-md">
                    {!! Form::label('Item Artist (Optional)') !!} {!! add_help('Provide the artist\'s username if they are on site or, failing that, a link.') !!}
                    <div class="row">
                        <div class="col-md">
                            <div class="form-group">
                                {!! Form::select('artist_id', $userOptions, $data['artist_id'] ?? null, ['class' => 'form-control mr-2 selectize', 'placeholder' => 'Select a User']) !!}
                            </div>
                        </div>
                        <div class="col-md">
                            <div class="form-group">
                                {!! Form::text('artist_url', $data['artist_url'] ?? null, ['class' => 'form-control mr-2', 'placeholder' => 'Artist URL']) !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <div class="form-group">
            {!! Form::label('Description (Optional)') !!}
            {!! Form::textarea('description', $data['description'] ?? null, ['class' => 'form-control wysiwyg']) !!}
        </div>

        @if (Config::get('lorekeeper.extensions.item_entry_expansion.extra_fields'))
            <div class="form-group">
                {!! Form::label('Uses (Optional)') !!} {!! add_help('A short description of the item\'s use(s). Supports raw HTML if need be, but keep it brief.') !!}
                {!! Form::text('uses', $data['data']['uses'] ?? null, ['class' => 'form-control']) !!}
            </div>
        @endif

        <div class="row">
            <div class="col-md form-group">
                {!! Form::checkbox('allow_transfer', 1, $data['allow_transfer'] ?? 1, ['class' => 'form-check-input', 'data-toggle' => 'toggle']) !!}
                {!! Form::label('allow_transfer', 'Allow User → User Transfer', ['class' => 'form-check-label ml-3']) !!} {!! add_help('If this is off, users will not be able to transfer this item to other users. Non-account-bound items can be account-bound when granted to users directly.') !!}
            </div>
            @if (Config::get('lorekeeper.extensions.item_entry_expansion.extra_fields'))
                <div class="col-md form-group">
                    {!! Form::checkbox('is_released', 1, $data['is_released'] ?? 1, ['class' => 'form-check-input', 'data-toggle' => 'toggle']) !!}
                    {!! Form::label('is_released', 'Is Released', ['class' => 'form-check-label ml-3']) !!} {!! add_help('If this is off, users will not be able to view information for the item/it will be hidden from view. This is overridden by the item being owned at any point by anyone on the site.') !!}
                </div>
            @endif
        </div>

        @if (Config::get('lorekeeper.extensions.item_entry_expansion.extra_fields'))
            <h3>Availability Information</h3>
            <div class="row">
                <div class="col-md">
                    <div class="form-group">
                        {!! Form::label('release', 'Source (Optional)') !!} {!! add_help('The original and/or general source of the item. Should be brief.') !!}
                        {!! Form::text('release', $data['data']['release'] ?? null, ['class' => 'form-control']) !!}
                    </div>
                </div>
                <div class="col-md">
                    <div class="form-group">
                        {!! Form::label('prompts[]', 'Drop Location(s) (Optional)') !!} {!! add_help('You can select up to 10 prompts at once.') !!}
                        {!! Form::select('prompts[]', $prompts, $data['data']['prompts'] ?? null, ['id' => 'promptsList', 'class' => 'form-control', 'multiple']) !!}
                    </div>
                </div>
            </div>
        @endif

        @if (Config::get('lorekeeper.extensions.item_entry_expansion.resale_function'))
            <h3>Resale Information</h3>
            <p>The currency and amount users will be able to sell this item from their inventory for. If quantity is not set, the item will be unable to be sold.</p>
            <div class="row">
                <div class="col-md">
                    <div class="form-group">
                        {!! Form::label('item_currency_id', 'Currency') !!}
                        {!! Form::select('item_currency_id', $userCurrencies, isset($data['data']['resell']) && App\Models\Currency\Currency::where('id', $submission->getData()['resell']->flip()->pop())->first() ? $submission->getData()['resell']->flip()->pop() : null, [
                            'class' => 'form-control',
                        ]) !!}
                    </div>
                </div>
                <div class="col-md">
                    <div class="form-group">
                        {!! Form::label('item_currency_quantity', 'Quantity') !!}
                        {!! Form::text('item_currency_quantity', isset($data['data']['resell']) ? $submission->getData()['resell']->pop() : null, ['class' => 'form-control']) !!}
                    </div>
                </div>
            </div>
        @endif
    @else
        <div class="row">
            <div class="col-sm">
            </div>
            <div class="col-lg-6 col-lg-10">
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="row world-entry">
                            @if ($submission->getData()['image'])
                                <div class="col-md-3 world-entry-image"><a href="{{ $submission->getData()['image'] }}" data-lightbox="entry" data-title="{{ $data['name'] }}"><img src="{{ $submission->getData()['image'] }}" class="world-entry-image"
                                            alt="{{ $data['name'] }}" /></a>
                                </div>
                            @endif
                            <div class="{{ $submission->getData()['image'] ? 'col-md-9' : 'col-12' }}">
                                <h1>{!! $data['name'] !!}</h1>
                                <div class="row">
                                    @if (isset($data['item_category_id']) && $submission->getData()['category'])
                                        <div class="col-md">
                                            <p><strong>Category:</strong> {!! $submission->getData()['category']->name !!}</p>
                                        </div>
                                    @endif
                                    @if (Config::get('lorekeeper.extensions.item_entry_expansion.extra_fields'))
                                        @if (isset($data['data']['rarity']) && $data['data']['rarity'])
                                            <div class="col-md">
                                                <p><strong>Rarity:</strong> {!! $data['data']['rarity'] !!}</p>
                                            </div>
                                        @endif
                                        @if (isset($submission->getData()['artist']) && $submission->getData()['artist'])
                                            <div class="col-md">
                                                <p><strong>Artist:</strong> {!! $submission->getData()['artist'] !!}</p>
                                            </div>
                                        @endif
                                    @endif
                                    @if (isset($data['data']['resell']) && $data['data']['resell'] && Config::get('lorekeeper.extensions.item_entry_expansion.resale_function'))
                                        <div class="col-md">
                                            <p><strong>Resale Value:</strong> {!! $submission->getData()['currency']->display($submission->getData()['resell']->pop()) !!}</p>
                                        </div>
                                    @endif
                                </div>
                                <div class="world-entry-text">
                                    @if (isset($data['reference_url']) && $data['reference_url'] && Config::get('lorekeeper.extensions.item_entry_expansion.extra_fields'))
                                        <p><strong>Reference Link:</strong> <a href="{{ $data['reference_url'] }}">{{ $data['reference_url'] }}</a></p>
                                    @endif
                                    {!! $data['parsed_description'] !!}
                                    @if (((isset($data['data']['uses']) && $data['data']['uses']) || (isset($data['data']['release']) && $data['data']['release']) || (isset($data['data']['prompts']) && $data['data']['prompts'])) && Config::get('lorekeeper.extensions.item_entry_expansion.extra_fields'))

                                        @if (isset($data['data']['uses']) && $data['data']['uses'])
                                            <p><strong>Uses:</strong> {!! $data['data']['uses'] !!}</p>
                                        @endif
                                        @if ((isset($data['data']['release']) && $data['data']['release']) || $shops->count() || (isset($data['data']['prompts']) && $data['data']['prompts']))
                                            <h5>Availability</h5>
                                            <div class="row">
                                                @if (isset($data['data']['release']) && $data['data']['release'])
                                                    <div class="col">
                                                        <p><strong>Source:</strong></p>
                                                        <p>{!! $data['data']['release'] !!}</p>
                                                    </div>
                                                @endif
                                                @if (isset($data['data']['prompts']) && $data['data']['prompts'])
                                                    <div class="col">
                                                        <p><strong>Drops From:</strong></p>
                                                        <div class="row">
                                                            @foreach ($submission->getData()['prompts'] as $prompt)
                                                                <span class="badge" style="font-size:95%; background-color: #fefcf6; margin:5px;"><a href="{{ $prompt->url }}">{{ $prompt->name }}</a></span>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm">
            </div>
        </div>
    @endif

    <script>
        $(document).ready(function() {
            $('.selectize').selectize();

            $('#promptsList').selectize({
                maxItems: 10
            });

        });
    </script>
@endif
