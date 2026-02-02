{{-- resources/views/laporan/create.blade.php --}}
@extends('layouts.masterlaporan')

@section('content')
<div class="max-w-2xl mx-auto bg-white shadow-md rounded-lg p-6">
    <h2 class="text-2xl font-bold mb-4 text-gray-700">Tambah Laporan</h2>

    {{-- Flash message jika ada --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    {{-- Form tambah laporan --}}
    <form action="{{ route('laporan.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label for="judul" class="block text-gray-700 font-semibold mb-2">Judul Laporan</label>
            <input type="text" name="judul" id="judul"
                class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-300"
                value="{{ old('judul') }}" required>
            @error('judul')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="deskripsi" class="block text-gray-700 font-semibold mb-2">Deskripsi</label>
            <textarea name="deskripsi" id="deskripsi" rows="5"
                class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-300"
                required>{{ old('deskripsi') }}</textarea>
            @error('deskripsi')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end">
            <a href="{{ route('laporan.index') }}" 
               class="px-4 py-2 bg-gray-400 text-white rounded hover:bg-gray-500 mr-2">Batal</a>
            <button type="submit" 
                class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Simpan</button>
        </div>
    </form>
</div>
@endsection
