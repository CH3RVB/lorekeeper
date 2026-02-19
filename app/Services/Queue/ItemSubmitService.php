<?php
namespace App\Services\Queue;

use App\Models\Currency\Currency;
use App\Models\Item\Item;
use App\Models\Item\ItemCategory;
use App\Models\Prompt\Prompt;
use App\Models\User\User;
use App\Services\Service;
use DB;
use Illuminate\Support\Facades\Config;
use Intervention\Image\Facades\Image;

class ItemSubmitService extends Service
{

    /**
     * Retrieves any data that should be used in the queue type editing form on the admin side
     *
     * @return array
     */
    public function getEditData()
    {

        return [

        ];
    }

    /**
     * Retrieves any data that should be used in the queue type on the user side
     *
     * @return array
     */
    public function getActData($queue, $submission)
    {

        $cs = (isset($q->data['item_edits']) && $q->data['item_edits'] == true) ? true : false;

        return [
            'item_categories' => [null => 'No category'] + ItemCategory::orderBy('sort', 'DESC')->pluck('name', 'id')->toArray(),
            'prompts'         => Prompt::where('is_active', 1)->orderBy('id')->pluck('name', 'id'),
            'userCurrencies'  => Currency::where('is_user_owned', 1)->orderBy('sort_user', 'DESC')->pluck('name', 'id'),
            'userOptions'     => User::query()->orderBy('name')->pluck('name', 'id')->toArray(),
            'cs'              => $cs,
        ];
    }

    /**
     * Processes the data attribute of the queue and returns it in the preferred format.
     *
     * @param  string  $tag
     * @return mixed
     */
    public function getData($data)
    {
        return $data;
    }

    /**
     * Processes the data attribute of the queue and returns it in the preferred format.
     *
     * @param  string  $tag
     * @return mixed
     */
    public function getSubmissionData($queue, $submission, $data)
    {
        $data['item'] = isset($data['item_id']) ? Item::find($data['item_id']) : null;

        $data['category'] = isset($data['item_category_id']) ? ItemCategory::find($data['item_category_id']) : null;

        //image
        if ($queue->customImageExists($submission->id)) {
            $data['image'] = $queue->customImageUrl($submission->id);
        } elseif (isset($data['item_id']) && $submission->getData()['item']->has_image && ! isset($data['has_image'])) {
            $data['image'] = $submission->getData()['item']->imageUrl;
        } else {
            $data['image'] = null;
        }

        //artist
        if (! $data['artist_url'] && ! $data['artist_id']) {
            $data['artist'] = null;
        }

        // Check to see if the artist exists on site
        $artist = checkAlias($data['artist_url'], false);
        if (is_object($artist)) {
            $data['artist_id']  = $artist->id;
            $data['artist_url'] = null;
        }

        if ($data['artist_id']) {
            $data['artist'] = User::find($data['artist_id'])->displayName;
        } else if ($data['artist_url']) {
            $data['artist'] = prettyProfileLink($data['artist_url']);
        }

        $data['resell'] = isset($data['data']['resell']) ? collect($data['data']['resell']) : null;

        $data['currency'] = isset($data['data']['resell']) ? Currency::find(collect($data['data']['resell'])->flip()->pop()) : null;

        $data['prompts'] = isset($data['data']['prompts']) ? Prompt::whereIn('id', $data['data']['prompts'])->get() : null;

        return $data;
    }

    /**
     * Processes the data attribute of the queue and returns it in the preferred format.
     *
     * @param  object  $queue
     * @param  array   $data
     * @return bool
     */
    public function updateData($queue, $data)
    {

        return [
            'item_edits' => isset($data['item_edits']),
        ];
    }

    /**
     * Acts upon the item when used from the inventory.
     *
     * @param  \App\Models\User\UserItem  $stacks
     * @param  \App\Models\User\User      $user
     * @param  array                      $data
     * @return bool
     */
    public function submit($queue, $data, $user, $submission)
    {
        DB::beginTransaction();

        try {

            if ((isset($data['item_category_id']) && $data['item_category_id']) != null && ! ItemCategory::where('id', $data['item_category_id'])->exists()) {
                throw new \Exception("The selected item category is invalid.");
            }

            return $this->commitReturn(true);
        } catch (\Exception $e) {
            $this->setError('error', $e->getMessage());
        }
        return $this->rollbackReturn(false);
    }

    /**
     * Acts upon the item when used from the inventory.
     *
     * @param  \App\Models\User\UserItem  $stacks
     * @param  \App\Models\User\User      $user
     * @param  array                      $data
     * @return bool
     */
    public function processSubmit($queue, $data, $user, $submission)
    {

        $update    = isset($queue->data['item_edits']) && $queue->data['item_edits'] == true ? true : false;
        $newSubmit = ! isset($submission->data['queue']);

        //enforce the user selects an item if req'd
        if ($update && $newSubmit && ! isset($data['item_id'])) {
            throw new \Exception("You must select an item to update.");
        } elseif ($update && $newSubmit && isset($data['item_id'])) {
            //if it's an update queue and item is selected, validate and get all its data.
            $item = Item::find($data['item_id']);
            if (! $item) {
                throw new \Exception('Please select a valid item.');
            }

            //dupe item info
            return [
                'item_category_id'   => $item->item_category_id,
                'name'               => $item->name,
                'has_image'          => $item->has_image,
                'description'        => $item->description,
                'parsed_description' => $item->parsed_description,
                'allow_transfer'     => $item->allow_transfer,
                'data'               => $item->data,
                'reference_url'      => $item->reference_url,
                'artist_alias'       => $item->artist_alias,
                'artist_url'         => $item->artist_url,
                'artist_id'          => $item->artist_id,
                'is_released'        => $item->is_released,
            ];
        } else {

            if (! $update && Item::where('name', $data['name'])->exists()) {
                throw new \Exception("The name has already been taken.");
            }

            if (isset($data['description']) && $data['description']) {
                $data['parsed_description'] = parse($data['description']);
            } else {
                $data['parsed_description'] = null;
            }

            if (! isset($data['allow_transfer'])) {
                $data['allow_transfer'] = 0;
            }

            if (! isset($data['is_released']) && Config::get('lorekeeper.extensions.item_entry_expansion.extra_fields')) {
                $data['is_released'] = 0;
            } else {
                $data['is_released'] = 1;
            }
            if (isset($data['remove_image'])) {
                if (isset($data['item_id'])) {
                    $item = Item::find($data['item_id']);
                    if ($item->has_image && $data['remove_image']) {
                        //don't delete the image just yet.
                    }
                } elseif ($queue->customImageExists($submission->id) && $data['remove_image']) {
                    //it's a temp image anyway so we can delete this one.
                    $this->deleteImage($queue->customImagePath, $queue->CustomImageFileName($submission->id));
                }
                $data['has_image'] = 0;
                unset($data['remove_image']);
            }
            //the extra data
            $data['data'] = [
                'rarity'  => isset($data['rarity']) && $data['rarity'] ? $data['rarity'] : null,
                'uses'    => isset($data['uses']) && $data['uses'] ? $data['uses'] : null,
                'release' => isset($data['release']) && $data['release'] ? $data['release'] : null,
                'prompts' => isset($data['prompts']) && $data['prompts'] ? $data['prompts'] : null,
                'resell'  => isset($data['item_currency_quantity']) ? [$data['item_currency_id'] => $data['item_currency_quantity']] : null,
            ];
            $imagee = null;
            if (isset($data['image'])) {
                $data['has_image'] = 1;
                $imagee            = $this->handleImage($data['image'], $queue->customImagePath, $queue->CustomImageFileName($submission->id));
                if (! $imagee) {
                    throw new \Exception('Error occurred while processing item image.');
                }
                unset($data['image']);
            } else {
                $data['has_image'] = 0;
            }
            return [
                'item_category_id'   => $data['item_category_id'],
                'name'               => $data['name'],
                'has_image'          => $data['has_image'],
                'description'        => $data['description'],
                'parsed_description' => $data['parsed_description'],
                'allow_transfer'     => $data['allow_transfer'],
                'data'               => $data['data'],
                'reference_url'      => $data['reference_url'] ?? null,
                'artist_alias'       => $data['artist_alias'] ?? null,
                'artist_url'         => $data['artist_url'] ?? null,
                'artist_id'          => $data['artist_id'] ?? null,
                'is_released'        => $data['is_released'],
            ];
        }

    }

    /**
     * Approve
     *
     * @param  \App\Models\User\UserItem  $stacks
     * @param  \App\Models\User\User      $user
     * @param  array                      $data
     * @return bool
     */
    public function approve($queue, $data, $user, $submission)
    {
        DB::beginTransaction();

        try {
            //determine if we create or update

            $update = isset($queue->data['item_edits']) && $queue->data['item_edits'] == true ? true : false;

            //doublecheck item selection
            if ($update && ! isset($data['item_id'])) {
                throw new \Exception("No item selected. Error.");
            } elseif ($update && isset($data['item_id'])) {
                //if it's an update queue and item is selected, update it.

                $item = $submission->getData()['item'];

                $item->update($data);
            } else {
                //it's a new item, create it.
                $item = Item::create($data);
            }

            if ($queue->customImageExists($submission->id)) {
                //copy the image
                //we're not gonna delete the original for archival sake
                $image = Image::make($queue->customImagePath . '/' . $queue->CustomImageFileName($submission->id));

                if (! $image) {
                    throw new \Exception("Failed to copy image.");
                }
                $image->save($item->imagePath . '/' . $item->imageFileName, 100, 'png');
                if (! $image) {
                    throw new \Exception("Failed to handle image.");
                }
            }

            $item->update([
                'data' => json_encode([
                    'rarity'  => isset($data['data']['rarity']) && $data['data']['rarity'] ? $data['data']['rarity'] : null,
                    'uses'    => isset($data['data']['uses']) && $data['data']['uses'] ? $data['data']['uses'] : null,
                    'release' => isset($data['data']['release']) && $data['data']['release'] ? $data['data']['release'] : null,
                    'prompts' => isset($data['data']['prompts']) && $data['data']['prompts'] ? $data['data']['prompts'] : null,
                    'resell'  => isset($data['data']['currency_quantity']) ? [$data['data']['currency_id'] => $data['data']['currency_quantity']] : null,
                ]), // rarity, availability info (original source, purchase locations, drop locations)
            ]);

            return $this->commitReturn(true);
        } catch (\Exception $e) {
            $this->setError('error', $e->getMessage());
        }
        return $this->rollbackReturn(false);
    }

}
