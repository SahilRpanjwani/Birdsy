<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Display the user's notifications
    public function index()
    {
        // Make sure to call notifications() method to get query builder, not collection
        $notifications = auth()->user()->notifications()->paginate(10);

        return view('notifications.index', compact('notifications'));
    }

    // Mark a specific notification as read
    public function markAsRead($id)
    {
        $notification = auth()->user()->notifications()->findOrFail($id);
        if ($notification) {
            $notification->markAsRead();
        }
        return redirect()->route('notifications.index');
    }
}
