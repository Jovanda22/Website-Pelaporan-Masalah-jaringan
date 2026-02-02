@extends('layouts.master')

@section('content')
<div class="container">
    <h3>Buat Laporan Gangguan Jaringan</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

   <form action="{{ route('laporan.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label>Keterangan Laporan</label>
        <textarea name="keterangan" class="form-control" rows="4" required
                  placeholder="Contoh: Internet kantor camat Palipi down, tidak bisa akses SIPD..."></textarea>
    </div>

    <div class="mb-3">
        <label>Lampiran Foto (Opsional)</label>
        <input type="file"
               name="lampiran"
               class="form-control"
               accept="image/jpeg,image/png">
        <small class="text-muted">Jika ada, JPG/PNG maksimal 5MB</small>
    </div>

    <button type="submit" class="btn btn-primary">Kirim Laporan</button>
</form>

</div>
@endsection
