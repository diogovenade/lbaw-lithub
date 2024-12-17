<?php

namespace App\Http\Controllers;
use App\Http\Controllers\FileController;
use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    public function api_search(Request $request) {

        $authorName = $request->input('author');
        $selected = explode(",", $request->input('selected'));
        $authors = Author::where('name', 'ilike', '%' . $authorName . '%');
        if (isset($selected)  && !empty($request->input('selected')))
        {
            $authors->orWhereIn('id',$selected);
        }
        $authors = $authors->get();

        return response()->json($authors);
    }

    public function show($id)
    {
        $author = Author::with('books')->findOrFail($id);
        return view('pages.author', compact('author'));
    }

    public function addAuthor(Request $request){
        try{

        $request->validate([
            'file' => 'required|image|mimes:jpg,png,jpeg',
            'name' => 'required|string|max:250',
            'biography' => 'required|string|max:2000'
        ]);
        $author = Author::create([
            'name' => e($request->name),
            'biography' => e($request->biography)
        ]);
        $author->save();

        $request->merge([
            'type' => 'author',
            'id' => $author->id,
        ]);

        $fileController = new FileController();
        $fileController->upload($request);
        return redirect()->route('Admin.Page')->with('success', 'Author added successfully.');

    }catch (e){
    }
    return redirect()->route('Admin.Page')->with('error', 'An error occurred while adding the author.');

}

}