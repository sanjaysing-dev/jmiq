<?php

namespace App\Http\Controllers;

use App\Models\JobseekerNotification;
use Illuminate\Http\Request;

class JobSeekerNotificationController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        $notifications = JobseekerNotification::where('user_id', $userId)
            ->where('is_deleted', 'no')
            ->orderBy('created_at', 'desc')
            ->get();

        $hasUnread = JobseekerNotification::where('user_id', $userId)
            ->where('is_deleted', 'no')
            ->where('status', 'unread')
            ->exists(); 

        return view('frontend.jobseeker-notifications.index', compact('notifications', 'hasUnread'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        JobseekerNotification::create([
            'title'       => $request->title,
            'description' => $request->description,
            'user_id'     => auth()->id(),
        ]);

        return redirect()->back()->with('success', 'Notification created successfully.');
    }

    public function changeStatus($id, $status)
    {
        $notification = JobseekerNotification::where('user_id', auth()->id())->findOrFail($id);

        if (!in_array($status, ['read', 'unread'])) {
            return redirect()->back()->with('error', 'Invalid status.');
        }

        $notification->update(['status' => $status]);

        return redirect()->back()->with('success', 'Notification status updated.');
    }

    public function destroy($id)
    {
        $notification = JobseekerNotification::where('user_id', auth()->id())->findOrFail($id);

        $notification->update(['is_deleted' => 'yes']);

        return redirect()->back()->with('success', 'Notification deleted.');
    }

    /* mark all notification as read */
    public function markAllRead()
    {
        JobseekerNotification::where('user_id', auth()->id())
            ->where('is_deleted', 'no')
            ->update(['status' => 'read']);

        return redirect()->back()->with('success', 'All notifications marked as read.');
    }

    /* mark all notification as unread */
    public function markAllUnRead()
    {
        JobseekerNotification::where('user_id', auth()->id())
            ->where('is_deleted', 'no')
            ->update(['status' => 'unread']);

        return redirect()->back()->with('success', 'All notifications marked as unread.');
    }

    /* delete all notification (soft delete) */
    public function deleteAll()
    {
        JobseekerNotification::where('user_id', auth()->id())
            ->update(['is_deleted' => 'yes']);

        return redirect()->back()->with('success', 'All notifications deleted.');
    }
}
