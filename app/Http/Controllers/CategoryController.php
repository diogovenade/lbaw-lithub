<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;


class CategoryController extends Controller
{
    public function api_search(Request $request) {

        $genre = $request->input('genre');
        $selected = explode(",", $request->input('selected'));
        $genres = Category::where('name', 'ilike', '%' . $genre . '%');
        if (isset($selected)  && !empty($request->input('selected')))
        {
            $genres->orWhereIn('id',$selected);
        }
        $genres = $genres->get();

        return response()->json($genres);
    }
}
