@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Dashboard User</h2>
    <p>Selamat datang, <b>{{ $user->username }}</b>!</p>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <a href="{{ route('user.laporan.create') }}" class="btn btn-primary mb-3">Buat Laporan Baru</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Judul</th>
                <th>Deskripsi</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($laporan as $item)
            <tr>
                <td>{{ $item->judul }}</td>
                <td>{{ $item->deskripsi }}</td>
                <td>
                    @if($item->status == 'pending')
                        <span class="badge bg-warning">Pending</span>
                    @elseif($item->status == 'proses')
                        <span class="badge bg-info">Proses</span>
                    @elseif($item->status == 'selesai')
                        <span class="badge bg-success">Selesai</span>
                    @endif
                </td>
                <td>
                    @if($item->status == 'pending')
                        <form action="{{ route('user.laporan.cancel', $item->id) }}" method="POST" onsubmit="return confirm('Batalkan laporan ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Batalkan</button>
                        </form>
                    @else
                        <span>-</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center">Belum ada laporan</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
