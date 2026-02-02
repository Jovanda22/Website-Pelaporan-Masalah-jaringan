<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function admin()
    {
        $stats = [
            'total'      => Laporan::count(),
            'dilaporkan' => Laporan::where('status', 'Dilaporkan')->count(),
            'diproses'   => Laporan::where('status', 'Diproses')->count(),
            'selesai'    => Laporan::where('status', 'Selesai')->count(),
            'dibatalkan' => Laporan::where('status', 'Dibatalkan')->count(),
        ];

        return view('dashboard.admin', compact('stats'));
    }

    public function user()
    {
        $userId = Auth::id();

        $stats = [
            'total'      => Laporan::where('user_id', $userId)->count(),
            'dilaporkan' => Laporan::where('user_id', $userId)->where('status', 'Dilaporkan')->count(),
            'diproses'   => Laporan::where('user_id', $userId)->where('status', 'Diproses')->count(),
            'selesai'    => Laporan::where('user_id', $userId)->where('status', 'Selesai')->count(),
            'dibatalkan' => Laporan::where('user_id', $userId)->where('status', 'Dibatalkan')->count(),
        ];

        return view('dashboard.user', compact('stats'));
    }
}
