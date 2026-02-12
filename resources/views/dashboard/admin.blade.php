@extends('layouts.master')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container">
    <h2 class="mb-1">Dashboard Admin</h2>
    <p class="text-muted">Selamat datang, <b>{{ auth()->user()->name }}</b></p>

    {{-- Statistik ringkas --}}
    <div class="row g-3 my-3">
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <div class="text-muted small">Total Laporan</div>
                    <div class="fs-4 fw-bold">{{ $stats['total'] ?? 0 }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <div class="text-muted small">Dilaporkan</div>
                    <div class="fs-4 fw-bold">{{ $stats['dilaporkan'] ?? 0 }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <div class="text-muted small">Diproses</div>
                    <div class="fs-4 fw-bold">{{ $stats['diproses'] ?? 0 }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <div class="text-muted small">Selesai</div>
                    <div class="fs-4 fw-bold">{{ $stats['selesai'] ?? 0 }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Menu cepat --}}
    <div class="row g-3 mt-2">
        <div class="col-md-4">
            <a href="{{ route('admin.laporan') }}" class="btn btn-primary w-100 py-3">
                📌 Kelola Laporan
            </a>
        </div>

        <div class="col-md-4">
            <a href="{{ route('admin.users') }}" class="btn btn-outline-primary w-100 py-3">
                👥 Daftar User
            </a>
        </div>

        <div class="col-md-4">
            <a href="{{ route('admin.training') }}" class="btn btn-outline-primary w-100 py-3">
                ⬆️ Upload Data Training
            </a>
        </div>
    </div>
</div>
@endsection
