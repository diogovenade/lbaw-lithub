<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Book;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\Wishlist;

class BookController extends Controller
{
    public function show($id)
    {
        $book = Book::findOrFail($id);
        $avgRating = $book->averageRating();
        $inWishlist = false;
        $isAdmin = Auth::check() && Auth::user()->is_admin;
        
        $path = 'images/covers/' . $book->isbn . '.jpg';
        $book->cover = file_exists(public_path($path)) ? url($path) : url('images/covers/noBookCover.jpg');

        if (!$isAdmin) {
            $userId = Auth::id();
            $inWishlist = Wishlist::where('user_id', $userId)->where('book_id', $id)->exists();
            return view('pages.book', compact('book', 'avgRating', 'inWishlist','isAdmin'));
        } else {
            return view('pages.book', compact('book', 'avgRating','isAdmin'));
        }

    }

    public function editBook(Request $request)
    {
        $request->validate([
            'cover' => 'nullable|image|mimes:jpg|',
            'title' => 'required|string|max:250',
            'authors' => 'required|array|min:1',
            'isbn' => 'required|regex:/^\d{13}$/',
            'language' => 'required|string',
            'editor' => 'required|string',
            'pubdate' => 'required|date',
            'genres' => 'required|array|min:1',
            'width' => 'required|numeric|min:1', 
            'height' => 'required|numeric|min:1',
            'thickness' => 'required|numeric|min:1', 
            'binding' => 'required|string',
            'synopsis' => 'required|string',
            'stock'     => 'required|numeric|min:0',
            'price'     => 'required|numeric|min:0.01',
            'is_sold'   => 'nullable|boolean',
        ], [
            'title.required' => 'Please enter the book title.',
            'title.max' => 'The title can be a maximum of 250 characters.',
            'authors.required' => 'At least one author is required.',
            'isbn.required' => 'Please provide a 13-digit ISBN number.',
            'isbn.regex' => 'The ISBN must be exactly 13 digits.',
            'language.required' => 'Please specify the language of the book.',
            'editor.required' => 'Please enter the publisher name.',
            'pubdate.required' => 'Please provide the publication date.',
            'genres.required' => 'At least one genre is required.',
            'width.required' => 'Please specify the book width.',
            'height.required' => 'Please specify the book height.',
            'thickness.required' => 'Please specify the book thickness.',
            'binding.required' => 'Please specify the type of binding.',
            'synopsis.required' => 'Please provide a synopsis of the book.',
            'stock.required' => 'Please specify the stock quantity.',
            'price.required' => 'Please specify the book price.',
            'is_sold.boolean' => 'Please specify whether the book is sold or not.',
        ]);


        $existingBook = Book::where('isbn', $request->isbn)
                            ->where('id', '!=', intval($request->book_id))
                            ->first();
        if ($existingBook) {
            return redirect()->route('EditBookForm',['id' => $request->id])
                ->with('error', 'A book with the same ISBN already exists.');
        }

        $book = Book::findOrFail($request->book_id);
        $this->authorize('editBook',$book);

        DB::beginTransaction();
        try{


        //Delete previous image isbn
        if ($book->isbn != $request->isbn)
        {
            $oldCoverPath = public_path() . '/images/covers/' . $book->isbn . '.jpg';
            if (file_exists($oldCoverPath)) {
                unlink($oldCoverPath);
            }
        }

        $book->update([
            'title'     => e($request->title),
            'isbn'      => $request->isbn,
            'language'  => e($request->language),
            'pub_date'  => $request->pubdate,
            'width'     => $request->width,
            'height'    => $request->height,
            'thickness' => $request->thickness,
            'binding'   => e($request->binding),
            'synopsis'  => e($request->synopsis),
            'price'     => $request->price,
            'stock'     => $request->stock,
            'is_sold'   => $request->is_sold ?? false,
        ]);
        $book->publisher_id = $request->editor;
        $book->save();
        $book->authors()->sync($request->authors);
        $book->categories()->sync($request->genres);
        DB::commit();
        if ($request->hasFile('cover')) {
            $coverPath = public_path() . '/images/covers/' . $request->isbn . '.jpg';
    
            if (file_exists($coverPath)) {
            unlink($coverPath); // Deletes the old file
            }
    
            $coverFile = $request->file('cover');
            $coverFile->move(public_path() . '/images/covers/', $request->isbn . '.jpg');
        }
        return redirect()->to(session('previous_url'))->with('success', 'Book edited successfully!');
    }catch(\Exception $e) {
        DB::rollBack();
        \Log::error('Debugging data: ', ['Exception: ' => $e->getMessage()]);

        return redirect('/')
            ->with('error', 'An error occurred while updating the book.');
    }
    }

    public function addBook(Request $request)
    {

        $request->validate([
            'cover' => 'required|image|mimes:jpg|',
            'title' => 'required|string|max:250',
            'authors' => 'required|array|min:1',
            'isbn' => 'required|regex:/^\d{13}$/',
            'language' => 'required|string',
            'editor' => 'required|string',
            'pubdate' => 'required|date',
            'genres' => 'required|array|min:1',
            'width' => 'required|numeric|min:1', 
            'height' => 'required|numeric|min:1',
            'thickness' => 'required|numeric|min:1', 
            'binding' => 'required|string',
            'synopsis' => 'required|string',
            'stock'     => 'required|numeric|min:0',
            'price'     => 'required|numeric|min:0.01',
        ], [
            'cover.required' => 'Please upload a cover image.',
            'cover.image' => 'The cover must be an image file.',
            'cover.mimes' => 'The cover must be a JPG image.',
            'title.required' => 'Please enter the book title.',
            'title.max' => 'The title can be a maximum of 250 characters.',
            'authors.required' => 'At least one author is required.',
            'isbn.required' => 'Please provide a 13-digit ISBN number.',
            'isbn.regex' => 'The ISBN must be exactly 13 digits.',
            'language.required' => 'Please specify the language of the book.',
            'editor.required' => 'Please enter the publisher name.',
            'pubdate.required' => 'Please provide the publication date.',
            'genres.required' => 'At least one genre is required.',
            'width.required' => 'Please specify the book width.',
            'height.required' => 'Please specify the book height.',
            'thickness.required' => 'Please specify the book thickness.',
            'binding.required' => 'Please specify the type of binding.',
            'synopsis.required' => 'Please provide a synopsis of the book.',
            'stock.required' => 'Please specify the stock quantity.',
            'price.required' => 'Please specify the book price.',
        ]);

        $existingBook = Book::where('isbn', $request->isbn)
                            ->first();

        if ($existingBook) {
            return redirect()->route('mainpage')
                ->with('error', 'A book with the same ISBN already exists.');
        }

        DB::beginTransaction();
        try{
        $book = Book::create([
            'title'     => e($request->title),
            'isbn'      => $request->isbn,
            'language'  => e($request->language),
            'pub_date'  => $request->pubdate,
            'width'     => $request->width,
            'height'    => $request->height,
            'thickness' => $request->thickness,
            'binding'   => e($request->binding),
            'synopsis'  => e($request->synopsis),
            'price'     => $request->price,
            'stock'     => $request->stock,
        ]);
        $book->publisher_id = $request->editor;
        $book->save();
        $book->authors()->attach($request->authors);
        $book->categories()->attach($request->genres);

        //TODO add check isbn already exists.
        $coverFile = $request->file('cover');
        $coverFile->move(public_path().'/images/covers/',$request->isbn.'.jpg');
        
        DB::commit();

        return redirect()->to(session('previous_url'))->with('success', 'Book added successfully!');

        
        } catch (\Exception $e) {
                DB::rollBack();
                \Log::error('Error adding book: ', ['message' => $e->getMessage()]);
                return redirect()->route('mainpage')
                    ->with('error', 'An error occurred while adding the book.');
            };
    }
}