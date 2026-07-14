<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;



class ProfileController extends Controller
{
    public function update(Request $request)
    {

        $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|email|max:255|unique:users,email,' . Auth::id(),
            'mobile' => 'nullable|string|max:15',
            'address1' => 'nullable|string|max:255',
            'address2' => 'nullable|string|max:255',
            'photo'  => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);


        $user = Auth::user();


        if (!$user) {
            return redirect()->back()->with('error', 'User not found.');
        }

        // Handle file upload
        if ($request->hasFile('photo')) {
            if ($user->photo) {
                $oldPhotoPath = public_path('asset_data/photo/' . $user->photo);
                if (file_exists($oldPhotoPath)) {
                    unlink($oldPhotoPath);
                }
            }


            $timestamp = time();
            $fileName = 'Profile_Photo_' . $timestamp . '_' . $user->id . '.jpg';
            $photoPath = $request->file('photo')->move(public_path('asset_data/photo'), $fileName);

            $user->photo = $fileName;
        }

        // Update other user details
        $user->name     = $request->input('name');
        $user->email    = $request->input('email');
        $user->mobile   = $request->input('mobile');
        $user->address1 = $request->input('address1');
        $user->address2 = $request->input('address2');

        $user->save();

        return redirect()->back()->with('success', 'Profile updated successfully!');
    }



}
