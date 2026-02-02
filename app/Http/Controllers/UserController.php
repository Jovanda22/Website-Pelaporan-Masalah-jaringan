<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Laporan;

class UserController extends Controller
{
    // Dashboard User
    public function dashboard()
    {
        $user = Auth::user();
        $laporan = Laporan::where('user_id', $user->id)->latest()->get();

        return view('dashboard_user', compact('user', 'laporan'));
    }

    // Form tambah laporan
    public function createLaporan()
    {
        return view('laporan.create');
    }

    // Simpan laporan
    public function storeLaporan(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
        ]);

        Laporan::create([
            'user_id' => Auth::id(),
            'judul'   => $request->judul,
            'deskripsi' => $request->deskripsi,
            'status' => 'pending'
        ]);

        return redirect()->route('user.dashboard')->with('success', 'Laporan berhasil dibuat!');
    }

    // Batalkan laporan (hanya milik sendiri)
    public function cancelLaporan($id)
    {
        $laporan = Laporan::findOrFail($id);

        if ($laporan->user_id != Auth::id()) {
            return redirect()->back()->with('error', 'Anda tidak berhak membatalkan laporan ini.');
        }

        $laporan->delete();

        return redirect()->route('user.dashboard')->with('success', 'Laporan berhasil dibatalkan.');
    }
}
