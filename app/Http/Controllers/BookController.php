<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Book;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\Wishlist;
use App\Http\Controllers\FileController;

use App\Models\Notification;

class BookController extends Controller
{
    public function show($id)
    {
        $book = Book::findOrFail($id);
        $avgRating = $book->averageRating();
        $inWishlist = false;
        $isAdmin = Auth::check() && Auth::user()->is_admin;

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
        try {
            $request->validate([
                'book_id' => 'required|exists:book,id',
                'cover' => 'nullable|image|mimes:jpg,jpeg,png',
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
                'discount_percentage' => 'nullable|numeric|min:0|max:100',
                'discount_end_date' => 'nullable|date|after_or_equal:today',
            ]);

            DB::beginTransaction();
            $existingBook = Book::where('isbn', $request->isbn)
                                ->where('id', '!=', intval($request->book_id))
                                ->first();
            if ($existingBook) {
                return redirect()->route('EditBookForm',['id' => $request->book_id])
                    ->with('error', 'A book with the same ISBN already exists.');
            }

            $book = Book::findOrFail($request->book_id);
            $this->authorize('editBook');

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
            if ($request->filled('discount_percentage') && $request->filled('discount_end_date')) {
        
                $discount = $book->discount()->updateOrCreate([], [
                    'percentage' => $request->discount_percentage,
                    'end_date' => $request->discount_end_date,
                    'start_date' => now(),
                ]);
                $book->discount()->associate($discount);

            } else {
                $book->discount()->dissociate();
            }
            $book->publisher_id = $request->editor;
            $book->save();
            $book->authors()->sync($request->authors);
            $book->categories()->sync($request->genres);

            if (!$book->is_sold){
                $response = $book->updateNotSold()->getData();;
                if (!$response->success) {
                    \Log::error('Failed to update Not Sold status: ', ['error' => $response->message]);
                    DB::rollBack();
                    return redirect()->route('EditBookForm', ['id' => $book->id])
                    ->with('error', 'Failed to update Not Sold status: ' . $response->message);
                }
            }

            $request->merge([
                'type' => 'cover',
                'id' => $book->id,
                'file' => $request->cover
            ]);
            $fileController = new FileController();
            if (isset($request->cover) && isset($book->cover))
            {
                $fileController->remove($request);
                $fileController->upload($request);
            }else if (isset($request->cover)){
                $fileController->upload($request);
            }

            DB::commit();

            return redirect()->route('Admin.Page')->with('success', 'Book edited successfully!');
        } catch (ValidationException $e) {
            \Log::error('Validation error: ', ['Exception' => $e->getMessage()]);
            if (!isset($request->book_id)){
                return redirect()->route('Admin.Page')
                ->with('error', 'An unexpected error occurred. Please try again later.');
            }
            return redirect()->route('EditBookForm',['id' => $request->book_id])
                ->withInput()
                ->withErrors($e->validator->errors());
        } catch (AuthorizationException $e) {
            \Log::error('Authorization error: ', ['Exception' => $e->getMessage()]);
            return redirect()->route('Admin.Page')
                ->with('error', 'You do not have permission to edit this book.');
        } catch (ModelNotFoundException $e) {
            \Log::error('Model not found error: ', ['Exception' => $e->getMessage()]);
            return redirect()->route('Admin.Page')
                ->with('error', 'The book you are trying to edit does not exist.');
        } catch (\Exception $e) {
            \Log::error('Unexpected error: ', ['Exception' => $e->getMessage()]);
            return redirect()->route('Admin.Page')
                ->with('error', 'An unexpected error occurred. Please try again later.');
        }
    }

    public function addBook(Request $request)
    {
        try{
            $request->validate([
                'cover' => 'nullable|image|mimes:jpg,jpeg,png',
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
                'discount_percentage' => 'nullable|numeric|min:0|max:100',
                'discount_end_date' => 'nullable|date|after_or_equal:today',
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
                return redirect()->route('EditBookForm',['id' => $request->book_id])
                    ->with('error', 'A book with the same ISBN already exists.');
            }

            DB::beginTransaction();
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
                'is_sold'   => $request->is_sold,
            ]);
            $book->publisher_id = $request->editor;
            $book->save();
            $book->authors()->attach($request->authors);
            $book->categories()->attach($request->genres);

            if ($request->filled('discount_percentage') && $request->filled('discount_end_date')) {
        
                $discount = $book->discount()->updateOrCreate([], [
                    'percentage' => $request->discount_percentage,
                    'end_date' => $request->discount_end_date,
                    'start_date' => now(),
                ]);
                $book->discount()->associate($discount);

            }

            $request->merge([
                'type' => 'cover',
                'id' => $book->id,
                'file' => $request->cover
            ]);
            $fileController = new FileController();
            if (isset($request->cover))
            {
                $fileController->upload($request);
            }

            DB::commit();

            return redirect()->route('Admin.Page')->with('success', 'Book added successfully!');

            
        }catch (\Exception $e) {
                DB::rollBack();
                \Log::error('Error adding book: ', ['message' => $e->getMessage()]);
                return redirect()->route('Admin.Page')
                    ->with('error', 'An error occurred while adding the book.');
        };
    }
}