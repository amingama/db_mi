<?php

namespace App\Http\Controllers\Agenda;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Agenda\MinisterAgendaNotification;

class MinisterAgendaNotificationController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        // Get broadcast notifications and user-specific notifications
        $notifications = MinisterAgendaNotification::with('agenda')
            ->where(function ($q) use ($user) {
                $q->whereNull('user_id')
                  ->orWhere('user_id', $user->id);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('agenda.notifications', compact('notifications'));
    }

    public function markAsRead($id)
    {
        $notification = MinisterAgendaNotification::findOrFail($id);
        $notification->update([
            'is_read' => true,
            'read_at' => now(),
        ]);

        return back()->with('success', 'Notifikasaun marka nu\'udar lee ona.');
    }

    public function markAllAsRead()
    {
        $user = auth()->user();
        MinisterAgendaNotification::where('user_id', $user->id)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        return back()->with('success', 'Notifikasaun hotu marka nu\'udar lee ona.');
    }
}
