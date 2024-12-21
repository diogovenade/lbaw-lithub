<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:book,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ], [
            'comment.string' => 'The comment must be a valid text string.',
            'comment.max' => 'The comment cannot exceed 1000 characters.',
        ]);

        Review::create([
            'book_id' => $request->book_id,
            'user_id' => Auth::id(),
            'rating' => $request->rating,
            'comment' => $request->comment,
            'date' => now(),
        ]);

        return redirect()->back()->with('success', 'Review submitted successfully!');
    }

    public function delete(Review $review)
    {

        if (Auth::id() === $review->user_id || Auth::user()->is_admin) {
            $review->delete();
            return redirect()->back()->with('success', 'Review deleted successfully!');
        }

        return redirect()->back()->with('error', 'You are not authorized to delete this review.');
    }

    public function update(Request $request, Review $review)
    {
        if (Auth::id() === $review->user_id) {
            $request->validate([
                'comment' => 'nullable|string|max:1000',
                'rating' => 'required|integer|min:1|max:5',
            ], [
                'comment.string' => 'The comment must be a valid text string.',
                'comment.max' => 'The comment cannot exceed 1000 characters.',
                'rating.required' => 'Please provide a rating for the book.',
            ]);

            return redirect()->back()->with('success', 'Review updated successfully!');
        }

        return redirect()->back()->with('error', 'You are not authorized to update this review.');
    }
}
