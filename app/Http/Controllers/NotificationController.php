<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function markAsRead($id)
    {
        $notification = Notification::findOrFail($id);
        
        // Pastikan notifikasi milik user yang login
        if ($notification->user_id != Auth::id()) {
            return redirect()->back()->with('error', 'Anda tidak berhak mengakses notifikasi ini');
        }
        
        // Tandai sebagai sudah dibaca
        $notification->update(['is_read' => true]);
        
        // Redirect ke halaman yang sesuai
        if ($notification->link) {
            return redirect($notification->link)->with('toast_notification', [
                'title' => 'Notifikasi',
                'message' => 'Notifikasi telah ditandai sebagai dibaca'
            ]);
        }
        
        return redirect()->back()->with('success', 'Notifikasi telah ditandai sebagai dibaca');
    }
    
    public function markAllAsRead()
    {
        // Tandai semua notifikasi user sebagai dibaca
        Notification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);
        
        return redirect()->back()->with('success', 'Semua notifikasi telah ditandai sebagai dibaca');
    }
}