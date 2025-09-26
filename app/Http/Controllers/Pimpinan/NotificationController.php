<?php

namespace App\Http\Controllers\Pimpinan;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\User;
use App\Models\Cuti;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Mark notification as read and redirect to the specified link
     */
    public function markAsRead($id)
    {
        $notification = Notification::findOrFail($id);
        
        // Make sure the notification belongs to the current user
        if ($notification->user_id != Auth::id()) {
            return redirect()->back()->with('error', 'Anda tidak berhak mengakses notifikasi ini');
        }
        
        // Mark as read
        $notification->update(['is_read' => true]);
        
        // Redirect to the appropriate page
        if ($notification->link) {
            return redirect($notification->link)->with('toast_notification', [
                'title' => 'Notifikasi',
                'message' => 'Notifikasi telah ditandai sebagai dibaca'
            ]);
        }
        
        return redirect()->back()->with('success', 'Notifikasi telah ditandai sebagai dibaca');
    }
    
    /**
     * Mark all notifications as read
     */
    public function markAllAsRead()
    {
        // Mark all user's notifications as read
        Notification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);
        
        return redirect()->back()->with('success', 'Semua notifikasi telah ditandai sebagai dibaca');
    }
    
    /**
     * Get notifications for AJAX requests
     */
    public function getNotifications()
    {
        $user = Auth::user();
        $notifications = Notification::where('user_id', $user->id)
                                    ->orderBy('created_at', 'desc')
                                    ->take(10)
                                    ->get();
        $unreadCount = Notification::where('user_id', $user->id)
                                  ->where('is_read', false)
                                  ->count();
        
        // Tambahkan data waktu yang lebih mudah dibaca
        foreach ($notifications as $notification) {
            $notification->time_ago = \Carbon\Carbon::parse($notification->created_at)->diffForHumans();
        }
                                  
        return response()->json([
            'notifications' => $notifications,
            'unreadCount' => $unreadCount
        ]);
    }
    
    /**
     * Create notification for all pimpinan users when new cuti/izin request is submitted
     * 
     * This method can be called from other controllers
     */
    public static function notifyPimpinan($title, $message, $type, $link = null)
    {
        // Find all users with pimpinan role using Spatie hasRole
        $pimpinanUsers = User::all()->filter(function($user) {
            return $user->hasRole('pimpinan');
        });
        
        foreach ($pimpinanUsers as $user) {
            Notification::create([
                'user_id' => $user->id,
                'title' => $title,
                'message' => $message,
                'type' => $type,
                'link' => $link,
                'is_read' => false
            ]);
        }
        
        return true;
    }
}
