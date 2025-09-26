<?php

namespace App\Http\Controllers\Admin\auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\auth\LoginRequest;
use App\Http\Requests\Admin\auth\ProfileRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index(){
        return view('pages.Admin.auth.login');
    }
    public function login(LoginRequest $request){
        try {
            if(!auth()->attempt(["email" => $request->email,"password" => $request->password])){
                return redirect()->back()->with('info',"The email or password is incorrect");
            }
            return redirect()->route('dashboard');
        }catch (\Exception $ex){
            return redirect()->back()->with('error',$ex->getMessage());
        }
    }

    public function profile(){
        $user = User::whereId(auth()->user()->id)->first();
        return view('pages.Admin.auth.profile',compact('user'));
    }
    public function updateProfile(ProfileRequest $request){
        try {
                $user = User::findOrFail(auth()->user()->id);
                if($request->has('image')){
                    // delete old image
                    $oldImagePath = asset('storage/teamwork/') . $user->image;
                    if (file_exists($oldImagePath)) {
                        unlink($oldImagePath);
                    }
                    // update image
                    $image = $request->file('image');
                    $filename = time() . '.' . $image->getClientOriginalExtension();
                    $image->storeAs('/public/teamwork/', $filename);
                    $user->update([
                        'image' =>  $filename
                    ]);
                }
                if (isset($request->password)){
                    $password = bcrypt($request->password);
                }else{
                    $password = $user->password;
                }
                $user->update([
                    "name" => $request->name,
                    "password" => $password,
                    "email" => $request->email,
                    "facebook_link" => $request->facebook_url,
                    "twitter_link" => $request->twitter_link,
                    "whatsapp_link" => $request->whatsapp_link,
                    "pinterest_link" => $request->Pinterest_link
                ]);
                return redirect()->back()->with('info','Data Updated Successfully');
        }catch (\Exception $ex){
            return redirect()->back()->with('error', $ex->getMessage());
        }
    }

    public function logout(Request $request){
        try {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('dashboard');
        }catch (\Exception $ex){
            return redirect()->back()->with('error','there are error on date');
        }
    }
}
