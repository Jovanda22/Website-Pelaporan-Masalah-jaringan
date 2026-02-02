<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function markAsReadAndRedirect(int $id): JsonResponse
    {
        $user = Auth::user();

        $notification = Notification::query()
            ->whereKey($id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        // Tandai sudah dibaca (hemat kalau sudah true)
        if (!$notification->is_read) {
            $notification->update(['is_read' => true]);
        }

        // Tentukan redirect
        if (!empty($notification->laporan_id)) {
            $redirectUrl = route('laporan.show', $notification->laporan_id);
        } else {
            // fallback sesuai role
            $redirectUrl = $user->role === 'admin'
                ? route('dashboard.admin')
                : route('dashboard.user');
        }

        return response()->json([
            'success' => true,
            'redirect_url' => $redirectUrl,
        ]);
    }
}
