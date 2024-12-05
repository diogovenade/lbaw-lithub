<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Book;
use App\Models\Publisher;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Helpers\EnumHelper;


class UserController extends Controller
{

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        if (Auth::id() !== $user->id && !Auth::user()->is_admin) {
            abort(403, 'Unauthorized action.');
        }

        $purchaseHistory = $user->orders()->with('orderBooks.book')->get();
        return view('user.profile', ['user' => $user, 'purchaseHistory' => $purchaseHistory]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        if (Auth::id() !== $user->id && !Auth::user()->is_admin) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'address' => 'nullable|string|max:255',
            'new_password' => 'nullable|string|min:8|confirmed',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->has('remove_profile_picture')) {
            if ($user->profile_picture && Storage::disk('public')->exists('images/' . $user->profile_picture)) {
                Storage::disk('public')->delete('images/' . $user->profile_picture);
            }
            $user->profile_picture = null;
        } elseif ($request->hasFile('profile_picture')) {
            $file = $request->file('profile_picture');
            $filename = 'profile_' . $user->id . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('images/', $filename, 'public');
            $user->profile_picture = $filename;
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

    public function showAddBookForm(Int $id = null)
    {
        $this->authorize('addBook', Auth::user());
        $book = null;
        if (isset($id))
        {
            $book = Book::findOrFail($id);
        }
        $editorOptions   = Publisher::publishers();
        $bindingOptions  = EnumHelper::getBinding();
        $languageOptions = EnumHelper::getLanguge();
        $genresOptions   = Category::genres();
        return view('admin.addBook',compact('bindingOptions','editorOptions','languageOptions','genresOptions','book'));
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
        return view('admin.addBook', compact('book','bindingOptions','editorOptions','languageOptions','genresOptions'));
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

    public function edit($id) {
        $user = User::findOrFail($id);
        return view('admin.editUser', compact('user'));
    }

}
