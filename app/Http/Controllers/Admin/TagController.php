<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ModelTagInfo;
use App\Services\TagService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TagController extends Controller
{
    /**
     * Creates or edits an object's tags.
     *
     * @param TagService $service
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function postCreateEditTags(Request $request, TagService $service)
    {
        $data = $request->only([
            'object_model', 'object_id', 'tags',
        ]);
        if ($service->editTags($data['object_model'], $data['object_id'], $data, Auth::user())) {
            flash('Tags updated successfully.')->success();
        } else {
            foreach ($service->errors()->getMessages()['error'] as $error) {
                flash($error)->error();
            }
        }

        return redirect()->back();
    }

    /**********************************************************************************************

    Tag Info

     **********************************************************************************************/

    /**
     * Shows the tag index.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function getIndex()
    {
        return view('admin.tags.tag_info', [
            'tags' => ModelTagInfo::orderBy('id', 'DESC')->paginate(20),
        ]);
    }

    /**
     * Shows the create tag page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function getCreateTagInfo()
    {
        return view('admin.tags.create_edit_tag_info', [
            'tag' => new ModelTagInfo,
        ]);
    }

    /**
     * Shows the edit tag page.
     *
     * @param int $id
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function getEditTagInfo($id)
    {
        $tag = ModelTagInfo::find($id);
        if (! $tag) {
            abort(404);
        }

        return view('admin.tags.create_edit_tag_info', [
            'tag' => $tag,
        ]);
    }

    /**
     * Creates or edits a tag.
     *
     * @param TagService $service
     * @param int|null                $id
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function postCreateEditTagInfo(Request $request, TagService $service, $id = null)
    {

        $data = $request->only(['tag', 'description','color','text_color',]);
        if ($id && $service->updateTagInfo(ModelTagInfo::find($id), $data, Auth::user())) {
            flash('Tag updated successfully.')->success();
        } elseif (! $id && ($tag = $service->createTagInfo($data, Auth::user()))) {
            flash('Tag created successfully.')->success();

            return redirect()->to('admin/tags/tag-info/edit/' . $tag->id);
        } else {
            foreach ($service->errors()->getMessages()['error'] as $error) {
                flash($error)->error();
            }
        }

        return redirect()->back();
    }

    /**
     * Gets the tag deletion modal.
     *
     * @param int $id
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function getDeleteTagInfo($id)
    {
        $tag = ModelTagInfo::find($id);

        return view('admin.tags._delete_tag_info', [
            'tag' => $tag,
        ]);
    }

    /**
     * Deletes an tag.
     *
     * @param TagService $service
     * @param int                     $id
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function postDeleteTagInfo(Request $request, TagService $service, $id)
    {
        if ($id && $service->deleteTagInfo(ModelTagInfo::find($id), Auth::user())) {
            flash('Tag deleted successfully.')->success();
        } else {
            foreach ($service->errors()->getMessages()['error'] as $error) {
                flash($error)->error();
            }
        }

        return redirect()->to('admin/tags/tag-info');
    }
}
