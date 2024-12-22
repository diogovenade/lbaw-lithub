<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Book;
use App\Models\Author;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
class FileController extends Controller
{
    static $defaultPP = 'profile.jpg';
    static $defaultAuthotPP = 'default-author.png';
    static $defaultCover = 'noBookCover.jpg';


    static $diskName = 'public';

    static $systemTypes = [
        'profile' => ['png', 'jpg', 'jpeg'],
        'author' => ['png', 'jpg', 'jpeg'],
        'cover' => ['png', 'jpg', 'jpeg']
    ];

    private static function isValidType(String $type) {
        return array_key_exists($type, self::$systemTypes);
    }
    
    private static function defaultAsset(String $type) {
        if ($type === 'profile') {
            return asset($type . '/' . self::$defaultPP);

        }else if ($type === 'author') {
            return asset($type. '/'. self::$defaultAuthotPP);
        }else if ($type === 'cover') {
            return asset($type . '/' . self::$defaultCover);
        }
        return asset($type . '/'. self::$defaultCover);
    }
    
    private static function getFileName (String $type, int $id) {
            
        $fileName = null;
        try {
            switch($type) {
                case 'profile':
                    $fileName = User::find($id)->profile_picture;
                    break;
                case 'author':
                    $fileName = Author::find($id)->picture;
                    break;
                case 'cover':
                    $fileName = Book::find($id)->cover;
                }
                return $fileName;
        } catch (e){
            return null;
        }
    
    }
    
    static function get(String $type, int $userId) {
    
        // Validation: upload type
        if (!self::isValidType($type)) {
            return self::defaultAsset($type);
        }
    
        // Validation: file exists
        $fileName = self::getFileName($type, $userId);
        if ($fileName !== null) {
            return asset($type . '/' . $fileName);
        }
        
        // Not found: returns default asset
        return self::defaultAsset($type);
    }

    function upload(Request $request) {
        try {
            $request->validate([
                'file' => 'required|file',
                'type' => 'required|string|in:cover,profile,author',
                'id' => 'required|int|min:0',
            ]);

            $file = $request->file;
            $type = $request->type;
            $id = $request->id;
            $this->authorize('uploadImage',[$type,$id]);
            $extension = $file->getClientOriginalExtension();
            if (!in_array($extension, ['jpg', 'jpeg', 'png'])) {
                return redirect()->back()->with('error', 'Invalid file format. Only jpg, jpeg and png, are allowed.');
            }
        
            $fileName = $file->hashName(); // generate a random unique id
        
            // Save in correct folder and disk
            $request->file->storeAs($type, $fileName, self::$diskName);

            if ($type === 'profile') {
                $user = User::find($id);
                $user->profile_picture = $fileName;
                $user->save();
                return redirect()->back()->with('image_success', 'Profile picture updated successfully.');
            }else if ($type === 'author') {
                $author = Author::find($id);
                $author->picture = $fileName;
                $author->save();
                return redirect()->back()->with('image_success', 'Profile picture updated successfully.');
            }else if ($type === 'cover') {
                $book = Book::find($id);
                $book->cover = $fileName;
                $book->save();
            }
            return redirect()->back();

        } catch (e){
            \Log::error("Error uploading file :message", ['message' => e->getMessage()]);
            return redirect()->back()->with('image_error', 'Error in uploading file');
        }
    }

    public function remove(Request $request) {
        try{
            $request->validate([
                'type' => 'required|string|in:cover,profile,author',
                'id' => 'required|int|min:0',
            ]);
            $id = $request->id;
            $type = $request->type;

            $this->authorize('removeImage',[$type,$id]);

            if ($type === 'profile') {
                $user = User::find($id);
                if ($user->profile_picture && Storage::disk(self::$diskName)->exists($type . '/' . $user->profile_picture)) {
                    Storage::disk(self::$diskName)->delete($type . '/' . $user->profile_picture);
                }
                $user->profile_picture = null;
                $user->save();
                return redirect()->back()->with('image_success', 'Profile picture removed successfully.');
            }else if ($type === 'author') {
                $author = Author::find($id);
                if ($author->picture && Storage::disk(self::$diskName)->exists($type . '/' . $author->picture)) {
                    Storage::disk(self::$diskName)->delete($type . '/' . $author->picture);
                }
                $author->picture = null;
                $author->save();
            }else if ($type === 'cover'){
                $book = Book::find($id);
                if ($book->cover && Storage::disk(self::$diskName)->exists($type . '/'. $book->cover)) {
                    Storage::disk(self::$diskName)->delete($type . '/' . $book->cover);
                }
            }
            return redirect()->back()->with('message','image removed successfully');
        } catch (e){
            \Log::error("Error removing file :message", ['message' => $e->getMessage()]);
            return redirect()->back()->with('image_error','error removing image');
        }
    }
}
