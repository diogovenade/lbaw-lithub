<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\DB;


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

    public function addForm() {
        $this->authorize('alter');
        $existingCategories = Category::categoryNames();
        return view('admin.addCategory',compact('existingCategories'));
    }

    public function add(Request $request) {
        $this->authorize('alter');

        $request->validate([
            'newCategory' => 'required|string|max:50'
        ], [
            'newCategory.required' => 'Please provide a category name. It cannot be empty.',
            'newCategory.string' => 'The category name must be a valid text string.',
            'newCategory.max' => 'The category name should not exceed 50 characters in length.'
        ]);

        $categoryName = trim($request->input('newCategory'));
        $existingCategory = Category::whereRaw('LOWER(name) = ?', [strtolower($categoryName)])->first();
    
        if ($existingCategory) {
            //Cancel if category exists
            return redirect(route('addCategoryForm'))->with('error', 'Category already exists.');
        }

        try {
            DB::beginTransaction();
            $category = new Category();
            $category->name = $categoryName;
            $category->save();
            DB::commit();
            return redirect(route('Admin.Page'))->with('success', 'Category added successfully.');
        } catch (e) {
            \Log::alert(e->getMessage());
            DB::rollback();
            return redirect(route('addCategoryForm'))->with('error', 'Category already exists.');
        }
    }

    public function remForm() {
        $this->authorize('alter');
        $existingCategories = Category::categoryNames();
        return view('admin.remCategory',compact('existingCategories'));
    }

    public function remove(Request $request) {
        $this->authorize('alter');

        $request->validate([
            'categoryToRemove' => 'required|string|max:50'
        ], [
            'categoryToRemove.required' => 'Please specify the category name you want to remove.',
            'categoryToRemove.string' => 'The category name should be a valid text string.',
            'categoryToRemove.max' => 'The category name should not exceed 50 characters in length.'
        ]);

        $categoryName = trim($request->input('categoryToRemove'));
        $existingCategory = Category::whereRaw('LOWER(name) = ?', [strtolower($categoryName)])->first();
    
        if (!$existingCategory) {
            //Cancel if doesnt exists
            return redirect(route('remCategoryForm'))->with('error', "Category doesn't exist.");
        }

        try {
            DB::beginTransaction();
            $existingCategory->delete();
            DB::commit();
            return redirect(route('Admin.Page'))->with('success', 'Category removed successfully.');
        } catch (e) {
            \Log::alert(e->getMessage());
            DB::rollback();
            return redirect(route('addCategoryForm'))->with('error', "Category doesn't exist.");
        }
    }

}
