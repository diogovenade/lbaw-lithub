<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Book;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        try{
            $request->validate([
                'book_id' => 'required|exists:book,id',
                'rating' => 'required|integer|min:1|max:5',
                'comment' => 'nullable|string|max:1000',
            ], [
                'comment.string' => 'The comment must be a valid text string.',
                'comment.max' => 'The comment cannot exceed 1000 characters.',
            ]);
            $book = Book::find($request->book_id);
            $this->authorize('storeReview',$book);
            Review::create([
                'book_id' => $request->book_id,
                'user_id' => Auth::id(),
                'rating' => $request->rating,
                'comment' => $request->comment,
                'date' => now(),
            ]);
            return redirect()->back()->with('success', 'Review submitted successfully!');
        } catch(e){
            return redirect()->back()->with('error', 'Could nor submin review');
        }
    }

    public function delete(Review $review)
    {
        try {
            $this->authorize('removeReview',$review);
            if (Auth::id() === $review->user_id || Auth::user()->is_admin) {
                $review->delete();
                return redirect()->back()->with('success', 'Review deleted successfully!');
            }
        }catch (e){
            return redirect()->back()->with('error', 'You are not authorized to delete this review.');
        }
    }

    public function update(Request $request, Review $review)
    {
        try{
            DB::beginTransaction();
            $request->validate([
                'comment' => 'nullable|string|max:1000',
                'rating' => 'required|integer|min:1|max:5',
            ], [
                'comment.string' => 'The comment must be a valid text string.',
                'comment.max' => 'The comment cannot exceed 1000 characters.',
                'rating.required' => 'Please provide a rating for the book.',
            ]);
            $review->comment = $request->comment;
            $review->rating = $request->rating;
            $review->update();
            DB::commit();
            $this->authorize('updateReview',$review);                
            return redirect()->back()->with('success', 'Review updated successfully!');

        }catch(e){
            DB::rollback();
            return redirect()->back()->with('error', 'Could not update this review.');
        }
    }
}
