    {!! Form::open(['url' => 'admin/tags']) !!}
    {!! Form::hidden('object_model', get_class($object)) !!}
    {!! Form::hidden('object_id', $object->id) !!}

    <div class="row justify-content-center">
        <div class="col">
            <h2>Tags</h2>

            <p>
                Tags are optional organizational tools that can be used to label and sort models independent of categories. You can
                view a list of all models with a given tag, and search by them.
            </p>

             {!! isset($info) ? '<div class="alert alert-info">' . $info . '</div>' : '' !!}

            @if (in_array(\App\Traits\Taggable::class, class_uses_recursive(get_class($object))))
                <div class="form-group">
                    {!! Form::label('tags', 'Tags (Optional)') !!} {!! add_help('Enter one or more tags.') !!}
                    {!! Form::text('tags', null, [
                        'class' => 'form-control tag-list',
                        'multiple',
                        'data-init-value' => $object->entryTags,
                    ]) !!}
                </div>
            @else
                <p class="alert alert-danger">This model is not configured to be taggable. Add the Taggable trait to the model first.</p>
            @endif
        </div>
    </div>


    <div class="text-right">
        {!! Form::submit('Edit', ['class' => 'btn btn-primary']) !!}
    </div>

    {!! Form::close() !!}

    <script>
        $(document).ready(function() {

            $.ajax({
                url: "/world/get-tags",
                type: "GET",
                dataType: 'json',

                error: function(jqXHR, textStatus, errorThrown) {
                    alert("AJAX call failed, couldn't get tags: " + textStatus + ", " + errorThrown);
                },
                success: function(options) {
                    //console.log(options);
                    $('.tag-list').selectize({
                        plugins: ["restore_on_backspace", "remove_button"],
                        delimiter: ",",
                        valueField: 'tag',
                        labelField: 'tag',
                        searchField: 'tag',
                        persist: false,
                        create: true,
                        preload: true,
                        options: options,
                        onInitialize: function() {
                            var existingOptions = JSON.parse(this.$input.attr(
                                'data-init-value'));
                            var self = this;
                            if (Object.prototype.toString.call(existingOptions) ===
                                "[object Array]") {
                                existingOptions.forEach(function(existingOption) {
                                    self.addOption(existingOption);
                                    self.addItem(existingOption[self.settings
                                        .valueField]);
                                });
                            } else if (typeof existingOptions === 'object') {
                                self.addOption(existingOptions);
                                self.addItem(existingOptions[self.settings.valueField]);
                            }
                        }
                    });
                },
            });
        });
    </script>
