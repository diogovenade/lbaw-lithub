<?php

namespace App\Http\Controllers;
use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    public function api_search(Request $request) {

        $authorName = $request->input('author');
        $selected = explode(",", $request->input('selected'));
        $authors = Author::where('name', 'like', '%' . $authorName . '%');
        if (isset($selected)  && !empty($request->input('selected')))
        {
            $authors->orWhereIn('id',$selected);
        }
        $authors = $authors->get();

        return response()->json($authors);
    }
}
