<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Book;
use App\Models\Publisher;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Helpers\EnumHelper;


class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        $purchaseHistory = $user->orders()->with('orderBooks.book')->get();
        return view('user.profile', ['user' => $user, 'purchaseHistory' => $purchaseHistory]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'address' => 'nullable|string|max:255',
            'new_password' => 'nullable|string|min:8|confirmed',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->has('remove_profile_picture')) {
            $user->profile_picture = null;
        } elseif ($request->hasFile('profile_picture')) {
            $profilePicturePath = $request->file('profile_picture')->store('profile_pictures', 'public');
            $user->profile_picture = $profilePicturePath;
        }

        

        $user->name = $request->input('name');
        $user->email = $request->input('email');
        $user->address = $request->input('address');

        if ($request->filled('new_password')) {
            $user->password = bcrypt($request->input('new_password'));
        }

        $user->save();

        return redirect()->route('user.profile', $user->id)->with('success', 'Profile updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        //
    }

    public function showAdmin()
    {
        $this->authorize('showAdmin',Auth::user());
        if (!Auth::check())
        {
            return redirect('/login');
        }
        else
        {
            if (!Auth::user()->is_admin)
            {
                return redirect('/');
            }
            return view('user.admin');   
        }
    }

    public function showAddBookForm()
    {
        $this->authorize('addBook', Auth::user());

        $editorOptions   = Publisher::publishers();
        $bindingOptions  = EnumHelper::getBinding();
        $languageOptions = EnumHelper::getLanguge();
        $genresOptions   = Category::genres();
        return view('admin.addBook',compact('bindingOptions','editorOptions','languageOptions','genresOptions'));
    }

    public function showEditBookForm(Request $request, $id)
    {
        

        if (!Auth::check() || !Auth::user()->is_admin || !Book::where('id', $id)->exists()){
            return redirect('/');
        }

        $book = Book::findOrFail($id);
        $editorOptions   = Publisher::publishers();
        $bindingOptions  = EnumHelper::getBinding();
        $languageOptions = EnumHelper::getLanguge();
        $genresOptions   = Category::genres();
        return view('admin.editBook', compact('book','bindingOptions','editorOptions','languageOptions','genresOptions'));
    }

    public function deleteUser(Request $request, $id)
    {
        $currentUser = auth()->user();
        if ($currentUser && $currentUser->is_admin) {

            $userToDelete = User::find($id);

            // Check if the user to delete exists and is not an admin
            if ($userToDelete && !$userToDelete->is_admin) {

                // Delete the user
                $userToDelete->delete();

                // Return a success response
                return response()->json(['message' => 'User deleted successfully.'], 200);

            } else {
                // Return a response if the user doesn't exist or is an admin
                return back()->with(['message' => 'User does not exist or cannot be deleted.'], 400);
            }

        } else {
        // Return a response if the current user is not an admin
        return back()->with(['message' => 'You are not authorized to perform this action.'], 403);
        }
    }
}
