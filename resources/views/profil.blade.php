@extends('layouts.master')

@section('title', 'Profil Saya')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">Profil Saya</h2>

    <div class="card">
        <div class="card-header bg-primary text-white">
            Informasi Profil
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th>Nama</th>
                    <td>{{ Auth::user()->name }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>{{ Auth::user()->email }}</td>
                </tr>
                <tr>
                    <th>Role</th>
                    <td>{{ ucfirst(Auth::user()->role) }}</td>
                </tr>
                <tr>
                    <th>Tanggal Pembuatan Akun</th>
                    <td>{{ Auth::user()->created_at->format('d-m-Y H:i') }}</td>
                </tr>
            </table>
        </div>
    </div>
</div>
@endsection
