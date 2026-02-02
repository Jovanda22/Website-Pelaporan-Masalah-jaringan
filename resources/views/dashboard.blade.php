@extends('layouts.master')

@section('title', 'Dashboard')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">Dashboard</h2>

    {{-- Pesan selamat datang --}}
    <div class="alert alert-primary">
        Selamat datang, <strong>{{ Auth::user()->username ?? Auth::user()->name }}</strong>!
    </div>

    {{-- Dashboard Admin --}}
    @if(Auth::user()->role == 'admin')
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                Panel Admin
            </div>
            <div class="card-body">
                <p>Anda login sebagai <strong>Admin</strong>. Berikut menu yang tersedia:</p>
                <ul>
                  
    <li><a href="{{ route('admin.users') }}">Kelola Users</a></li>
    <li><a href="{{ route('admin.register') }}">Tambah User</a></li>
    <li><a href="{{ route('admin.data') }}">Kelola Data</a></li>


                </ul>
            </div>
        </div>
    @endif

    {{-- Dashboard User --}}
    @if(Auth::user()->role == 'user')
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                Panel User
            </div>
            <div class="card-body">
                <p>Anda login sebagai <strong>User</strong>. Berikut menu yang tersedia:</p>
                <ul>
                    <li><a href="{{ route('laporan.create') }}">Input Data</a></li>
                    <li><a href="{{ route('laporan.index') }}">Lihat Data</a></li>
                    <li><a href="{{ route('profil') }}">Profil Saya</a></li>

                </ul>
            </div>
        </div>
    @endif

</div>
@endsection
