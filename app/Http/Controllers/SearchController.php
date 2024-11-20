<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function search(Request $request) {
        $query  = $request->input('q');
        $type   = $request->input('searchType');
        return view('pages.searchPage', ['q' => $query, 'type' => $type]);
    }
}
