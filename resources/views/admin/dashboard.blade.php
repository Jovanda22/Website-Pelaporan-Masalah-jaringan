@extends('layouts.master')

@section('title', 'Admin Dashboard')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h3>Welcome, {{ Auth::user()->username }}</h3>
        <p>You are logged in as <b>Admin</b>.</p>

        <a href="{{ route('logout') }}" class="btn btn-danger">Logout</a>
    </div>
</div>
@endsection
