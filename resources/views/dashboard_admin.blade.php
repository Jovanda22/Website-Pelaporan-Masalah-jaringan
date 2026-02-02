@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Dashboard Admin</h2>
    <p>Halo, {{ Auth::user()->username }} (Admin)</p>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Pelapor</th>
                <th>Judul</th>
                <th>Status</th>
                <th>Tanggal Laporan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($laporans as $laporan)
                <tr>
                    <td>{{ $laporan->id }}</td>
                    <td>{{ $laporan->user->username }}</td>
                    <td>{{ $laporan->judul }}</td>
                    <td>{{ ucfirst($laporan->status) }}</td>
                    <td>{{ $laporan->created_at->format('d M Y H:i') }}</td>
                    <td>
                        <a href="{{ route('admin.show', $laporan->id) }}" class="btn btn-info btn-sm">Detail</a>

                        <form action="{{ route('admin.destroy', $laporan->id) }}" method="POST" style="display:inline;">
                            @csrf 
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus laporan ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada laporan</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
