<?php

namespace App\Models;

class ModelTag extends Model {
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'object_model', 'object_id', 'tag',
    ];

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'model_tags';

    /**
     * Whether the model contains timestamps to be saved and updated.
     *
     * @var string
     */
    public $timestamps = false;

    /**********************************************************************************************

        RELATIONS

    **********************************************************************************************/

    /**
     * Get the object that this tag is attached to as something that morphMany will accept.
     */
    public function taggable() {
        return $this->morphTo('taggable', 'object_model', 'object_id');
    }

    /**
     * Get the object that this tag is attached to.
     */
    public function object() {
        return $this->morphTo('object', 'object_model', 'object_id');
    }

    /**********************************************************************************************

        SCOPES

    **********************************************************************************************/

    /**
     * Scope a query to only include tags of a specific model.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param mixed                                 $model
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeModel($query, $model) {
        return $query->where('object_model', $model);
    }

    /**
     * Scope a query to only include tags that have a specific...  tag.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param mixed                                 $tag
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeTag($query, $tag) {
        return $query->where('tag', $tag);
    }

    /**********************************************************************************************

        ACCESSORS

    **********************************************************************************************/

    /**
     * Get the tag's url.
     *
     * @return string
     */
    public function getUrlAttribute() {
        return url('world/tags/'.str_replace(' ', '_', $this->tag));
    }

    /**
     * Get the tag as a formatted link.
     *
     * @return string
     */
    public function getDisplayNameAttribute() {
        return '<a href="'.$this->url.'">'.$this->tag.'</a>';
    }

    /**********************************************************************************************

        OTHER FUNCTIONS

    **********************************************************************************************/

    /**
     * Fetch a list of all tags.
     *
     * @return array
     */
    public function listTags() {
        $query = self::pluck('tag')->unique();

        $tags = [];
        foreach ($query as $tag) {
            $tags[$tag] = $tag;
        }

        return $tags;
    }
}
