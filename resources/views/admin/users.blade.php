@extends('layouts.master')

@section('title', 'Kelola Users')

@section('content')
<div class="container mt-5">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h2 class="mb-1">Kelola Users</h2>
            <div class="text-muted">Daftar akun user & admin</div>
        </div>

        <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
            ➕ Tambah User
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered align-middle">
        <thead class="table-dark">
            <tr>
                <th style="width:90px;">ID</th>
                <th>Username</th>
                <th>Email</th>
                <th style="width:120px;">Role</th>
                <th style="width:180px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr>
                <td>{{ $user->id_users }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ ucfirst($user->role) }}</td>
                <td>
                    <a href="{{ route('admin.users.edit', $user->id_users) }}" class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <form action="{{ route('admin.users.destroy', $user->id_users) }}"
                          method="POST"
                          class="d-inline"
                          onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">Belum ada user</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
