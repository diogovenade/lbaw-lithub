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
use App\Events\userTypeChanged;


class UserController extends Controller
{

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        try {
            $this->authorize('showUser',$user);

            $purchaseHistory = $user->orders()->with('orderBooks.book')->get();
            return view('user.profile', ['user' => $user, 'purchaseHistory' => $purchaseHistory]);
        }catch (e){
            return redirect()->route('/')->with(['error'=>'Cant access that profile']);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Int $id)
    {
        try{
            $user = User::findOrFail($id);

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
            $this->authorize('updateProfile',$id);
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
        }catch (e){
            \Log::alert("Error in updating user info :info",['info'=>e->getMessage()]);
            if (!isset($user->id)){
                return redirect()->route('/')->with('error','Could not update user information.');
            }
            return redirect()->route('user.profile', $user->id)->with('error','Could not update user information.');
        }
    }

    public function showAdmin()
    {
        try{
            $this->authorize('showAdmin',Auth::user());
            return view('user.admin');   
        }catch(e){
            if (Auth::user()){
                return redirect('/login')->with('error','You need to login to access that page.');;
            }
            abort(403);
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
        try {
            DB::beginTransaction();
            $this->authorize('deleteUser',$id);
            $user = User::findOrFail($id);
        
            $user->reviews()->update(['user_id' => null]);

            $user->orders()->whereNotIn('status', ['Delivered', 'Cancelled'])->update([
                'status' => 'Cancelled',
                'user_id' => null
            ]);

            $user->delete();

            DB::commit();

            if (Auth::user()->is_admin) {
                return redirect()->back()->with('success', 'User has been deleted.');
            } else {
                return redirect('/')->with('success', 'Your account has been deleted.');
            }
        }catch(e) {
            DB::rollback();
            if (Auth::id() !== $user->id && !Auth::user()->is_admin) {
                abort(403);
            }
            return redirect()->route('mainpage')->with('error', 'Could not delete account.');
        
        }
    }

    public function toggleBlock(Request $request) {
        try {
            DB::beginTransaction();

            $request->validate([
                'user_id' => 'required|exists:users,id',
                ]);
            $this->authorize('blockUser',Auth::user(), $request->user_id);
            $user = User::find($request->user_id);
            $user->is_blocked = !$user->is_blocked;
            $user->save();
            DB::commit();

            event(new userTypeChanged($user));
            return redirect()->route('Admin.Page')->with('success', 'User toggled block successfully');
        } catch(e) {
            DB::rollback();
            \Log::error("Error blocking user:");
            \Log::error($e->getMessage());
            return redirect()->route('Admin.Page')->with('error', 'Error blocking or unblocking user');
        }
    }

    public function ban(Request $request) {
        try {
            DB::beginTransaction();

            $request->validate([
                'user_id' => 'required|exists:users,id',
                ]);
            $user = User::find($request->user_id);

            $filecontroller = new FileController;

            $request2 = new Request();
            $request2->merge([
                'type' => 'profile',
                'id' => $request->user_id,
            ]);

            $filecontroller->remove($request2);
            \Log::debug("QQQQQQQQQQQQQQQQQQQQQQQQQQQQ");

            $this->deleteUser($request,$request->user_id);
            \Log::debug("PPPPPPPPPPPPPPPPPPPPP");

            event(new userTypeChanged($user));
            DB::commit();
            return redirect()->route('Admin.Page')->with('success', 'User banned block successfully');

        } catch (e) {
            DB::rollback();
            \Log::error("Error banning user:");
            \Log::error($e->getMessage());
            return redirect()->route('Admin.Page')->with('error', 'Error baning or unblocking user');
        }
    }

    public function toggleAdmin(Request $request){ 
        try {
            $request->validate([
                'user_id' => 'required|exists:users,id',
                ]);
            $this->authorize('toggleAdmin', $request->user_id);
            DB::beginTransaction();
            $user = User::find($request->user_id);
            $user->is_admin = !$user->is_admin;
            $user->save();
            $message = "{$user->name} is now admin";
            if (!$user->is_admin){
                $message = "{$user->name} is no longer admin";
            }
            event(new userTypeChanged($user));
            DB::commit();
            return redirect()->route('Admin.Page')->with('success', $message);
        } catch (e) {
            DB::rollback();
            return redirect()->route('Admin.Page')->with('error', 'Error toggling admin status');
        }
    }
}
