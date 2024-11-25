<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    public function show($id)
    {
        $book = Book::findOrFail($id);
        $avgRating = $book->averageRating();
        return view('pages.book', compact('book', 'avgRating'));
    }

    public function addBook(Request $request)
    {
        try {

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
            'stock'     => 'required|numeric|min:1',
            'price'     => 'required|numeric|min:0.01',
        ]);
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
    
        $fileName = $book->isbn . '.' . $coverFile->getClientOriginalExtension(); // Using the book isbn as the filename
    
        $coverFile->storeAs('covers', $fileName, 'public');

        return redirect()->route('mainpage')
                ->with('success', 'You have successfully added a new book!');
        
        } catch (\Exception $e) {
                \Log::error('Error adding book: ', ['message' => $e->getMessage()]);
                return redirect()->route('mainpage')
                    ->with('error', 'An error occurred while adding the book.');
            };
    }
}