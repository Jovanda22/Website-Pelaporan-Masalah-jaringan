@extends('layouts.master')

@section('title', 'Detail Laporan')

@section('content')
<div class="container mt-4">
    <h2 class="mb-3">Detail Laporan</h2>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <p><strong>Pelapor:</strong> {{ $laporan->user->name ?? '-' }}</p>

            <p><strong>Keterangan:</strong><br>
                {{ $laporan->keterangan }}
            </p>

            <p><strong>Status:</strong>
                <span class="badge
                    @if($laporan->status == 'Diproses') bg-warning text-dark
                    @elseif($laporan->status == 'Dilaporkan') bg-success
                    @elseif($laporan->status == 'Dibatalkan') bg-danger
                    @elseif($laporan->status == 'Selesai') bg-primary
                    @else bg-secondary
                    @endif">
                    {{ $laporan->status }}
                </span>
            </p>

            <hr>

            <p class="mb-1"><strong>Prioritas (Prediksi):</strong> {{ $laporan->prioritas_prediksi ?? '-' }}</p>
            <p class="mb-1"><strong>Prioritas (Final):</strong> {{ $laporan->prioritas_final ?? '-' }}</p>

            <p class="mb-1"><strong>Skor Prediksi:</strong>
                {{ $laporan->score_prediksi !== null ? $laporan->score_prediksi : '-' }}
            </p>

            <p class="mb-1"><strong>Waktu Prediksi:</strong>
                {{ $laporan->predicted_at ? \Carbon\Carbon::parse($laporan->predicted_at)->format('d-m-Y H:i') : '-' }}
            </p>

            <p class="mb-1"><strong>Status Verifikasi:</strong>
                {{ $laporan->is_verified ? 'Terverifikasi Admin' : 'Belum diverifikasi' }}
            </p>

            <p class="mb-3"><strong>Versi Model:</strong> {{ $laporan->model_version ?? '-' }}</p>

            <p><strong>Tanggal Lapor:</strong> {{ $laporan->created_at?->format('d-m-Y H:i') }}</p>
            <p><strong>Tanggal Selesai:</strong> {{ $laporan->resolved_at?->format('d-m-Y H:i') ?? '-' }}</p>

            @if($laporan->keterangan_update)
                <div class="alert alert-info mt-3 mb-0">
                    <strong>Respon Admin:</strong><br>
                    {{ $laporan->keterangan_update }}
                </div>
            @endif

            <div class="mt-4">
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('dashboard.admin') }}" class="btn btn-secondary">Kembali ke Dashboard Admin</a>
                @else
                    <a href="{{ route('dashboard.user') }}" class="btn btn-secondary">Kembali ke Dashboard</a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
