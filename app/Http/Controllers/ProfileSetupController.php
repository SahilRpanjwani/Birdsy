<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Redirect;

class ProfileSetupController extends Controller
{
    /**
     * Show the profile setup form.
     */
    public function create()
    {
        return view('profile.setup');
    }

    /**
     * Handle the profile setup form submission.
     */
    public function store(Request $request)
    {
        // Validate the request
        $request->validate([
            'username' => ['required', 'string', 'max:255', 'unique:users,username,' . Auth::id()],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
        ]);

        // Get the authenticated user
        $user = Auth::user();

        // Update the username
        $user->username = $request->username;

        // Handle profile picture upload
        if ($request->hasFile('avatar')) {
            // Delete old avatar if it exists
            if ($user->avatar) {
                Storage::delete($user->avatar);
            }

            // Store the new avatar
            $path = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $path;
        }

        // Save the updated user data
        $user->save();

        // Redirect to the desired page after setup
        return Redirect::route('dashboard')->with('status', 'Profile setup completed!');
    }
}