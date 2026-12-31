<?php
namespace App\Services;

use App\Models\ModelTag;
use App\Models\ModelTagInfo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TagService extends Service {
    /*
    |--------------------------------------------------------------------------
    | Tag Service
    |--------------------------------------------------------------------------
    |
    | Handles the creation and editing of tags on objects
    |
    */

    /**
     * edits tags on an object.
     *
     * @param mixed     $data
     * @param mixed     $object_model
     * @param mixed     $object_id
     * @param mixed     $data
     * @param bool|true $log
     */
    public function editTags($object_model, $object_id, $data, $log = true)
    {
        DB::beginTransaction();

        try {
            // first delete all tags for the object
            $object = $object_model::find($object_id);
            if (! $object) {
                throw new \Exception('Object not found.');
            }

            $tags = $object->modelTags;
            if (count($tags) > 0) {
                $tags->each(function ($tag) {
                    $tag->delete();
                });
            }

            if (isset($data['tags'])) {
                foreach (explode(',', $data['tags']) as $tag) {
                    $t = new ModelTag([
                        'object_model'     => $object_model,
                        'object_id'        => $object_id,
                        'tag'              => $tag,
                    ]);

                    if (! $t->save()) {
                        throw new \Exception('Failed to save tag.');
                    }
                }
            }

            // log the action
            if ($log && ! $this->logAdminAction(Auth::user(), 'Edited Tags', 'Edited ' . $object->displayName . ' tags')) {
                throw new \Exception('Failed to log admin action.');
            }

            return $this->commitReturn(true);
        } catch (\Exception $e) {
            $this->setError('error', $e->getMessage());
        }

        return $this->rollbackReturn(false);
    }

    /**********************************************************************************************

       TAG INFO

     **********************************************************************************************/

    /**
     * Create a tag info.
     *
     * @param array                 $data
     * @param \App\Models\User\User $user
     *
     * @return bool|ModelTagInfo
     */
    public function createTagInfo($data, $user)
    {
        DB::beginTransaction();

        try {

            if (isset($data['description']) && $data['description']) {
                $data['parsed_description'] = parse($data['description']);
            }

            if (isset($data['color'])) {
                $data['color'] = str_replace('#', '', $data['color']);
            }

            if (isset($data['text_color'])) {
                $data['text_color'] = str_replace('#', '', $data['text_color']);
            }

            $tag = ModelTagInfo::create($data);

            // log the action
            if (! $this->logAdminAction($user, 'Created Tag Info', 'Created ' . $tag->displayName)) {
                throw new \Exception('Failed to log admin action.');
            }

            return $this->commitReturn($tag);
        } catch (\Exception $e) {
            $this->setError('error', $e->getMessage());
        }

        return $this->rollbackReturn(false);
    }

    /**
     * Update a tag.
     *
     * @param ModelTagInfo             $tag
     * @param array                 $data
     * @param \App\Models\User\User $user
     *
     * @return bool|ModelTagInfo
     */
    public function updateTagInfo($tag, $data, $user)
    {
        DB::beginTransaction();

        try {

            if (isset($data['description']) && $data['description']) {
                $data['parsed_description'] = parse($data['description']);
            }

            if (isset($data['color'])) {
                $data['color'] = str_replace('#', '', $data['color']);
            }

                        if (isset($data['text_color'])) {
                $data['text_color'] = str_replace('#', '', $data['text_color']);
            }

            $tag->update($data);

            // log the action
            if (! $this->logAdminAction($user, 'Updated Tag Info', 'Updated ' . $tag->displayName)) {
                throw new \Exception('Failed to log admin action.');
            }

            return $this->commitReturn($tag);
        } catch (\Exception $e) {
            $this->setError('error', $e->getMessage());
        }

        return $this->rollbackReturn(false);
    }

    /**
     * Delete a tag.
     *
     * @param ModelTagInfo $tag
     *
     * @return bool
     */
    public function deleteTagInfo($tag, $user)
    {
        DB::beginTransaction();

        try {
            // log the action
            if (! $this->logAdminAction($user, 'Deleted Tag Info', 'Deleted ' . $tag->tag)) {
                throw new \Exception('Failed to log admin action.');
            }
            $tag->delete();

            return $this->commitReturn(true);
        } catch (\Exception $e) {
            $this->setError('error', $e->getMessage());
        }

        return $this->rollbackReturn(false);
    }
}
