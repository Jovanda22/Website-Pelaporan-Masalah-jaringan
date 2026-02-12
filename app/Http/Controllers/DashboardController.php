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
        // ✅ Auth::id() tidak aman kalau PK bukan "id"
        $userId = Auth::user()->id_users;

        $stats = [
            'total'      => Laporan::where('id_users', $userId)->count(),
            'dilaporkan' => Laporan::where('id_users', $userId)->where('status', 'Dilaporkan')->count(),
            'diproses'   => Laporan::where('id_users', $userId)->where('status', 'Diproses')->count(),
            'selesai'    => Laporan::where('id_users', $userId)->where('status', 'Selesai')->count(),
            'dibatalkan' => Laporan::where('id_users', $userId)->where('status', 'Dibatalkan')->count(),
        ];

        return view('dashboard.user', compact('stats'));
    }
}
