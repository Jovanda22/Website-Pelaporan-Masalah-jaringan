@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Upload Data Training</h3>

    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

    <form action="{{ route('admin.training.upload') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label class="form-label">File CSV</label>
            <input type="file" name="file" class="form-control" required>
            <small class="text-muted">Kolom minimal: text/keterangan/laporan dan kategori/prioritas/label</small>
        </div>
        <button class="btn btn-primary">Upload</button>
    </form>

    <hr>

    <form action="{{ route('admin.training.train') }}" method="POST">
        @csrf
        <button class="btn btn-success">Train Model dari DB (data_latih)</button>
    </form>
</div>
@endsection
