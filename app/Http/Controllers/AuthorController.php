<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\FileController;
use App\Models\Author;
use Illuminate\Http\Request;


class AuthorController extends Controller
{
    public function api_search(Request $request) {
        try {
        
        $authorName = $request->input('author');
        $selected = explode(",", $request->input('selected'));
        $authors = Author::where('name', 'ilike', '%' . $authorName . '%');
        if (isset($selected)  && !empty($request->input('selected')))
        {
            $authors->orWhereIn('id',$selected);
        }
        $authors = $authors->get();
        return response()->json($authors);

        } catch (e){
            \Log::alert('Error found: :message', ['message' => $e->getMessage()]);
            return response()->json([]);
        }
    }

    public function show($id)
    {

        $author = Author::with('books')->findOrFail($id);


        foreach ($author->books as $book) {
            $book->avgRating = $book->reviews->avg('rating');

            $path = 'images/covers/' . $book->isbn . '.jpg';
            $book->cover = file_exists(public_path($path)) ? asset($path) : asset('images/covers/noBookCover.jpg');
        }

        return view('pages.author', compact('author'));
    }

    public function addAuthor(Request $request){
        try{
            $this->authorize('addAuthor');
            $request->validate([
                'file' => 'required|image|mimes:jpg,png,jpeg',
                'name' => 'required|string|max:250|min:3',
                'biography' => 'required|string|max:2000'
            ]);
            $author = Author::create([
                'name' => e($request->name),
                'biography' => e($request->biography)
            ]);
            DB::beginTransaction();
            $author->save();

            $request->merge([
                'type' => 'author',
                'id' => $author->id,
            ]);

            $fileController = new FileController();
            $fileController->upload($request);
            DB::commit();
            return redirect()->route('Admin.Page')->with('message', 'Author added successfully.');

        }catch (e){
            DB::rollback();
            \Log::error("Error Adding Author :message", ['message' => e->getMessage]);
            return redirect()->route('Admin.Page')->with('error', 'An error occurred while adding the author.');
        }
        return redirect()->route('Admin.Page')->with('error', 'An error occurred while adding the author.');
    }

    public function editAuthor(Request $request) {
        try {
            $request->validate([
                'file' => 'nullable|image|mimes:jpg,png,jpeg',
                'name' => 'required|string|max:250',
                'biography' => 'required|string|max:2000'
            ]);
            $author =  Author::findOrFail($request->author_id);
            $this->authorize('editAuthor');

            DB::beginTransaction();
            $author->update([
                'name' => e($request->name),
                'biography' => e($request->biography),
            ]);

            DB::commit();

            if ($request->hasFile('file')) {
                $fileController = new FileController();
                $request->merge([
                    'type' => 'author',
                    'id' => $author->id
                ]);
                $fileController->remove($request);
                $fileController->upload($request);

            }
            return redirect()->route('Admin.Page')->with('message', 'Author edited successfully!');
        } catch (e) {
            return redirect()->route('Admin.Page')->with('error', 'An error occurred while editing the author.');
        }
    }
}