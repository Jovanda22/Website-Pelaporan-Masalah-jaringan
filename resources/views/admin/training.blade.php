@extends('layouts.master')

@section('title','Upload Data Training')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">Upload Data Training</h2>

    {{-- Alert --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Error validasi --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Ringkasan data --}}
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            Ringkasan Data Latih (data_latih)
        </div>
        <div class="card-body">
            <p class="mb-1"><strong>Total data:</strong> {{ $total ?? 0 }}</p>
            <p class="mb-1"><strong>Terverifikasi:</strong> {{ $terverifikasi ?? 0 }}</p>
            <p class="mb-0"><strong>Menunggu verifikasi:</strong> {{ $menunggu ?? 0 }}</p>
        </div>
    </div>

    {{-- Form upload --}}
    <div class="card mb-4">
        <div class="card-header">
            Upload CSV ke Database (data_latih)
        </div>
        <div class="card-body">
            <form action="{{ route('admin.training.upload') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">File CSV</label>
                    <input type="file" name="file" class="form-control" accept=".csv,.txt" required>
                    <small class="text-muted">
                        Minimal punya kolom <b>Text Laporan</b> (atau text/keterangan/laporan) dan <b>Kategori</b> (atau prioritas/label).
                    </small>
                    <br>
                    <small class="text-muted">
                        Label yang didukung: <b>Sangat Krisis</b>, <b>Tinggi</b>, <b>Sedang</b>, <b>Rendah</b> (atau angka 1-4).
                    </small>
                </div>

                <button type="submit" class="btn btn-primary">
                    Upload ke Database
                </button>
            </form>
        </div>
    </div>

    {{-- Tombol train --}}
    <div class="card">
        <div class="card-header">
            Train Model Naive Bayes (dari DB)
        </div>
        <div class="card-body">
            <p class="text-muted">
                Tombol ini akan menjalankan perintah <code>php artisan ml:train-prioritas --source=db</code>
                sehingga model dibentuk dari data_latih yang berstatus <b>terverifikasi</b>.
            </p>

            <form action="{{ route('admin.training.train') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-success">
                    Train Model dari Database
                </button>
            </form>
        </div>
    </div>

</div>
@endsection
