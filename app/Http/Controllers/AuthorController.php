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
