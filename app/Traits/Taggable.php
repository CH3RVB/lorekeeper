<?php
namespace App\Traits;

use App\Models\ModelTag;

/**
 * Add this trait to any model that you want to have tags.
 */
trait Taggable
{

    /**
     * Get all of the model's tags as a relationship.
     */
    public function modelTags()
    {
        //items kind of fuck up the naming here because they already have tags. so we're getting a little more specific here.
        return $this->morphMany(ModelTag::class, 'taggable', 'object_model', 'object_id');
    }

    /**
     * Determine if a model has any tags.
     */
    public function getHasTagsAttribute()
    {
        return $this->modelTags->count() !== 0;
    }

    /**
     * Get the model's tags for use by the tag entry field.
     *
     * @return string
     */
    public function getEntryTagsAttribute()
    {
        $tags = [];
        foreach ($this->modelTags()->pluck('tag') as $tag) {
            $tags[] = ['tag' => $tag];
        }

        return json_encode($tags);
    }

    /**
     * Checks if the model has a particular tag.
     *
     * @param mixed $tag
     *
     * @return bool
     */
    public function hasModelTag($tag)
    {
        //if model has the "food" tag for example.
        return $this->modelTags()->where('tag', $tag)->exists();
    }

    /**
     * Checks if the model has multiple specific tags.
     *
     * @param array $tags
     *
     * @return bool
     */
    public function hasTheseTags($tags)
    {
        if (! $this->hasTags) {
            return false;
        }

        //using this check, a model will pass if it has all of the specified tags.
        //the check will pass even if the model has tags other than the ones we're checking for.
        foreach ($tags as $tag) {
            if (! in_array($tag, $this->modelTags()->pluck('tag')->toArray())) {
                return false;
            }
        }
        return true;
    }
}
