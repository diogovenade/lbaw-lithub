<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class FileController extends Controller
{
    static $defaultPP = 'profile.jpg';
    static $diskName = 'public';

    static $systemTypes = [
        'profile' => ['png', 'jpg', 'jpeg', 'gif'],
    ];

    private static function isValidType(String $type) {
        return array_key_exists($type, self::$systemTypes);
    }
    
    private static function defaultAsset(String $type) {
        return asset($type . '/' . self::$defaultPP);
    }
    
    private static function getFileName (String $type, int $id) {
            
        $fileName = null;
        switch($type) {
            case 'profile':
                $fileName = User::find($id)->profile_picture;
                break;
            case 'post':
                // other models
                break;
            }
    
        return $fileName;
    }
    
    static function get(String $type, int $userId) {
    
        // Validation: upload type
        if (!self::isValidType($type)) {
            return self::defaultAsset($type);
        }
    
        // Validation: file exists
        $fileName = self::getFileName($type, $userId);
        if ($fileName) {
            return asset($type . '/' . $fileName);
        }
    
        // Not found: returns default asset
        return self::defaultAsset($type);
    }

    function upload(Request $request) {

        // Parameters
        $file = $request->file('file');
        $type = $request->type;
        $id = $request->id;
        $extension = $file->getClientOriginalExtension();

        if (!in_array($extension, ['jpg', 'jpeg', 'png', 'gif'])) {
            return redirect()->back()->with('image_error', 'Invalid file format. Only jpg, jpeg, png, and gif are allowed.');
        }
    
        // Hashing
        $fileName = $file->hashName(); // generate a random unique id
    
        // Save in correct folder and disk
        $request->file->storeAs($type, $fileName, self::$diskName);

        if ($type === 'profile') {
            $user = User::find($id);
            $user->profile_picture = $fileName;
            $user->save();
            return redirect()->back()->with('image_success', 'Profile picture updated successfully.');
        }

        return redirect()->back();
    }

    public function remove(Request $request) {
        $id = $request->id;
        $type = $request->type;
    
        if ($type === 'profile') {
            $user = User::find($id);
            if ($user->profile_picture && Storage::disk(self::$diskName)->exists($type . '/' . $user->profile_picture)) {
                Storage::disk(self::$diskName)->delete($type . '/' . $user->profile_picture);
            }
            $user->profile_picture = null;
            $user->save();
            return redirect()->back()->with('image_success', 'Profile picture removed successfully.');
        }
    
        return redirect()->back();
    }
    
    

}
