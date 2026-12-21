<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\TagService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TagController extends Controller {
    /**
     * Creates or edits an object's tags.
     *
     * @param App\Services\TagService $service
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function postCreateEditTags(Request $request, TagService $service) {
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
}
