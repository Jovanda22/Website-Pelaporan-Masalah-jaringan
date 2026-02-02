@extends('layouts.master')

@section('title', 'Login')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-header text-center bg-primary text-white rounded-top-4">
                <h3 class="mb-0 fw-bold">Login</h3>
            </div>
            <div class="card-body p-4">

                {{-- Pesan Error --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Form Login --}}
                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="form-group mb-3">
                        <label for="email" class="fw-semibold">Email</label>
                        <input type="email" class="form-control rounded-3" id="email" name="email"
                               placeholder="Masukkan email" required autofocus>
                    </div>

                    <div class="form-group mb-3">
                        <label for="password" class="fw-semibold">Password</label>
                        <input type="password" class="form-control rounded-3" id="password" name="password"
                               placeholder="Masukkan password" required>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label" for="remember">Ingat Saya</label>
                        </div>
                       
                    </div>

                    {{-- Tombol Login diperbesar --}}
                    <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill shadow-sm">
                        Login
                    </button>
                </form>

                <hr>
                <p class="text-center mb-0">
                    Belum punya akun? <span class="fw-semibold text-primary">Hubungi pihak Kominfo</span>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
