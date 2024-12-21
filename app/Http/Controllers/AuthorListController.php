<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Author;

class AuthorListController extends Controller
{
    public function view(Request $request) {
        // Get all authors by default
        $authors = Author::all();
        return view('pages.authorlist', compact('authors'));
    }

    // Filter authors by the first letter of their name
    public function filterByLetter($letter) 
    {
        // Validate that the letter is a single character and alphabetic
        $validatedLetter = strtoupper($letter); 
        if (!ctype_alpha($validatedLetter) || strlen($validatedLetter) > 1) {
            return redirect()->back()->with('error', 'Invalid letter provided.');
        }
    
        try {
            // Retrieve authors whose names start with the given letter
            $authors = Author::where('name', 'ilike', $validatedLetter . '%')->get();
    
            // Check if authors are found
            if ($authors->isEmpty()) {
                return view('pages.authorlist', compact('authors'))->with('message', 'No authors found for the selected letter.');
            }
    
            return view('pages.authorlist', compact('authors'));
        } catch (\Exception $e) {
            \Log::error("An error occurred while filtering authors :message", ['message'=>e->gerMessage()]);
            return redirect()->back()->with('error', 'An error occurred while filtering authors.');
        }
    }
}
