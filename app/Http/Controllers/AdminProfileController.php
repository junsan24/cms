<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminProfileController extends Controller
{
    public function index() {
        $id = Auth::user()->id;

        $profile = User::find($id);

        return view('admin.profile', compact('profile'));
    }

    public function update(Request $request) {
        $id = Auth::user()->id;

        $profile = User::find($id);

        $profile->name = $request->name;
        $profile->email = $request->email;
        $profile->phone = $request->phone;
        $profile->address = $request->address;

        $oldPhoto = $profile->photo;

        if($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = time().'_image.'.$file->getClientOriginalExtension();
            $path = public_path('/upload/user/');
            $file->move($path, $filename);
            $profile->photo = $filename;

            if($oldPhoto) {
                $fullpath = public_path('/upload/user/'.$oldPhoto);
                if(file_exists($fullpath)) {
                    unlink($fullpath);
                }
            }
        }

        $profile->save();

        $notification = array(
            'message' => 'Profile has been updated.',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    }

    public function updatePassword(Request $request) {
        $user = Auth::user();

        $request->validate([
            'old_password' => 'required|min:6',
            'new_password' => 'required|confirmed|min:6'
        ]);

        if(!Hash::check($request->old_password, $user->password,)) {
            $notification = array(
                'message' => 'Wrong old password.',
                'alert-type' => 'error'
            );

            return back()->with($notification);
        }

        User::whereId($user->id)->update([
            'password' => Hash::make($request->new_password)
        ]);

        Auth::logout();

        $notification = array(
            'message' => 'Password has been updated.',
            'alert-type' => 'success'
        );

        return redirect()->route('login')->with($notification);
    }
}
