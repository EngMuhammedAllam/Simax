<?php
namespace App\Helpers;
use Illuminate\Http\Request;
class general
{
    // image upload
    public static function uploadImage(Request $request, $directory){
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $image = $request->file('image');
            $filename = time() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('/public/'.($directory), $filename);
            return $filename;
        }
       return null;
    }

    // upload file {pdf, ... }
    public static function uploadFile(Request $request, $directory){
        if ($request->hasFile('file') && $request->file('file')->isValid()) {
            $file = $request->file('file');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('/public/'.($directory), $filename);
            return $filename;
        }
        return null;
    }


}
