<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Book;
use App\Models\Author;
use App\Models\Publisher;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Helpers\EnumHelper;
use Illuminate\Support\Facades\DB;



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

        $request->validate(
            [
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255',
                'address' => 'nullable|string|max:255',
                'new_password' => 'nullable|string|min:8|confirmed',
                'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ],
            [
                'name.required' => 'Please enter your full name.',
                'email.required' => 'Your email address is required.',
                'email.email' => 'Please provide a valid email address.',
                'new_password.min' => 'The new password must be at least 8 characters long.',
                'new_password.confirmed' => 'The new password and confirmation password do not match.',
                'profile_picture.image' => 'The uploaded file must be an image.',
                'profile_picture.mimes' => 'Only JPEG, PNG, JPG, and GIF formats are allowed for the profile picture.',
                'profile_picture.max' => 'The profile picture must not exceed 2MB.',
            ]
        );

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

    public function showManageBookForm(Int $id = null)
    {
        $this->authorize('manageBook', Auth::user());
        $book = null;
        if (isset($id))
        {
            $book = Book::findOrFail($id);
        }
        $editorOptions   = Publisher::publishers();
        $bindingOptions  = EnumHelper::getBinding();
        $languageOptions = EnumHelper::getLanguge();
        $genresOptions   = Category::genres();
        return view('admin.manageBook',compact('bindingOptions','editorOptions','languageOptions','genresOptions','book'));
    }

    public function showManageAuthorForm(Int $id = null) {
        $this->authorize('manageAuthor', Auth::user(), $id);
        $author = null;
        if (isset($id))
        {
            $author = Author::findOrFail($id);
        }
        return view('admin.authorForm',compact('author'));
    }


    public function deleteUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        if (Auth::id() !== $user->id && !Auth::user()->is_admin) {
            abort(403, 'Unauthorized action.');
        }
    
        $user->reviews()->update(['user_id' => null]);

        $user->orders()->whereNotIn('status', ['Delivered', 'Cancelled'])->update([
            'status' => 'Cancelled',
            'user_id' => null
        ]);
    

        $user->delete();
    
        if (Auth::user()->is_admin) {
            return redirect()->back()->with('success', 'User has been deleted.');
        } else {
            return redirect('/')->with('success', 'Your account has been deleted.');
        }
    }

    public function edit($id) {
        $user = User::findOrFail($id);
        return view('admin.editUser', compact('user'));
    }


    public function toggleBlock(Request $request) {
        try {
            $request->validate([
                'user_id' => 'required|exists:users,id',
                ]);
            $this->authorize('blockUser',Auth::user(), $request->id);
            $user = User::find($request->user_id);
            $user->is_blocked = !$user->is_blocked;
            $user->save();
            return redirect()->route('Admin.Page')->with('success', 'User toggled block successfully');
        } catch(e) {
            \Log::error("Error blocking user:");
            \Log::error(e->getMessage());
            return redirect()->route('Admin.Page')->with('failure', 'Error blocking or unblocking user');
        }
    }

    public function ban(Request $request) {
        try {
            DB::beginTransaction();
            $request->validate([
                'user_id' => 'required|exists:users,id',
                ]);
            $this->authorize('banUser',Auth::user(), $request->user_id);
            $user = User::find($request->user_id);
            $filecontroller = new FileController;
            $request2 = new Request();
            $request2->merge([
                'type' => 'profile',
                'id' => $request->user_id,
            ]);
            $filecontroller->remove($request2);
            $this->deleteUser($request,$request->user_id);
            

            DB::commit();
            return redirect()->route('Admin.Page')->with('success', 'User banned block successfully');

        } catch (e) {
            DB::rollback();
            \Log::error("Error banning user:");
            \Log::error(e->getMessage());
            return redirect()->route('Admin.Page')->with('failure', 'Error baning or unblocking user');
        }
    }

    public function toggleAdmin(Request $request){ 
        try {
            $request->validate([
                'user_id' => 'required|exists:users,id',
                ]);
            $this->authorize('toggleAdmin', $request->user_id);
            $user = User::find($request->user_id);
            $user->is_admin = !$user->is_admin;
            $user->save();
            $message = "{$user->name} is now admin";
            if (!$user->is_admin){
                $message = "{$user->name} is no longer admin";
            }
            return redirect()->route('Admin.Page')->with('success', $message);
        } catch (e) {
            return redirect()->route('Admin.Page')->with('failure', 'Error toggling admin status');
        }
    }
}
