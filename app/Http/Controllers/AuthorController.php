<<<<<<< HEAD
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
=======
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Author;

class AuthorController extends Controller
{
    public function show($id)
{
    $author = Author::with('books')->findOrFail($id);
    return view('pages.author', compact('author'));
}

} 
>>>>>>> 2c20e9cd98e6693a22de04ff205e45d0a54bc41b
