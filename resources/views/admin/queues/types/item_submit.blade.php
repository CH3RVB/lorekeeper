<h3>Item Submission</h3>
<p>This will allow users to submit or manage items.</p>
<p>Due to the nature of this queue, it is highly recommended to limit access/be aware of how much information users will be able to see (especially if edits are turned on). Users will be able to access data that may be unreleased or unintended.</p>

<div class="form-group">
    {!! Form::checkbox('item_edits', 1, $data['item_edits'] ?? 1, ['class' => 'form-check-input', 'data-toggle' => 'toggle']) !!}
    {!! Form::label('item_edits', 'Item Edit/Selection', ['class' => 'form-check-label ml-3']) !!} {!! add_help('If this is turned on, users will be able to select an item to edit, instead of submitting a new item.') !!}
</div>
