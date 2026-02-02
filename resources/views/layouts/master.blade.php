<!-- resources/views/layouts/master.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Lapor Cepat')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <style>
        body { background-color:#f8fafc; font-family:'Poppins',sans-serif; color:#333; }

        .navbar { background: linear-gradient(90deg, #f4623a, #ff7f50); }
        .navbar-brand { font-weight:600; font-size:1.4rem; letter-spacing:.5px; }
        .navbar .nav-link, .navbar .btn-outline-light { transition: all .3s ease-in-out; }
        .navbar .nav-link:hover, .navbar .btn-outline-light:hover {
            color:#fff !important; background-color: rgba(255,255,255,0.15); border-radius:6px;
        }

        .content-wrapper { min-height:80vh; }
        .card { border-radius:12px; }
        .card-body { padding:2rem; }

        .fade-message { animation: fadeOut 4s forwards; }
        @keyframes fadeOut { 0%{opacity:1;} 80%{opacity:1;} 100%{opacity:0; display:none;} }

        .alert-success { background:#d4edda; border-color:#c3e6cb; color:#155724; border-radius:8px; }
        .alert-danger { background:#f8d7da; border-color:#f5c6cb; color:#721c24; border-radius:8px; }

        footer { background:#f4623a; color:#fff; padding:25px 0; margin-top:40px; }
        footer a { color:#ffe4dc; text-decoration:none; transition:.3s; }
        footer a:hover { color:#fff; }

        .btn-primary { background-color:#f4623a; border:none; transition:all .3s ease-in-out; }
        .btn-primary:hover { background-color:#e5532d; }
        .bg-primary { background-color:#f4623a !important; }
        .text-primary { color:#f4623a !important; }
        .btn-primary { background-color:#f4623a !important; border-color:#f4623a !important; }
        .btn-primary:hover { background-color:#e5532d !important; border-color:#e5532d !important; }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
                ⚡ Lapor Cepat
                @auth
                    <span class="ms-3 small text-white d-flex align-items-center">
                        / 👤 {{ Auth::user()->name }}
                        <span class="badge bg-light text-dark ms-2">
                            {{ ucfirst(Auth::user()->role) }}
                        </span>
                    </span>
                @endauth
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    @guest
                        <li class="nav-item">
                            <a class="btn btn-light btn-sm ms-2" href="{{ route('login') }}">Login</a>
                        </li>
                    @endguest

                    @auth
                        <!-- Dashboard sesuai role -->
                        <li class="nav-item">
                            @php
                                $dashboardRoute = Auth::user()->role === 'admin'
                                    ? route('dashboard.admin')
                                    : route('dashboard.user');
                            @endphp
                            <a class="nav-link text-white" href="{{ $dashboardRoute }}">Dashboard</a>
                        </li>

                        <!-- 🔔 Notifikasi -->
<li class="nav-item dropdown position-relative">
    @php
        $notifications = $navbarNotifications ?? collect();
        $unreadCount   = $navbarUnreadCount ?? 0;
    @endphp

    <a class="nav-link position-relative" href="#" id="notifDropdown" role="button"
       data-bs-toggle="dropdown" aria-expanded="false">
        🔔
        @if($unreadCount > 0)
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                {{ $unreadCount }}
            </span>
        @endif
    </a>

    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notifDropdown" style="min-width: 320px;">
        @forelse($notifications as $notif)
            <li>
                <a href="javascript:void(0)"
                   class="dropdown-item notif-item"
                   data-id="{{ $notif->id }}">
                    {{ $notif->pesan }}
                    <br>
                    <small class="text-muted">{{ $notif->created_at->diffForHumans() }}</small>
                </a>
            </li>
            @if(!$loop->last) <li><hr class="dropdown-divider"></li> @endif
        @empty
            <li><span class="dropdown-item-text text-muted">Tidak ada notifikasi</span></li>
        @endforelse
    </ul>
</li>


                        <!-- Logout -->
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-outline-light btn-sm ms-2"> Logout </button>
                            </form>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    <div class="container mt-3">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show fade-message" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show fade-message" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <!-- Main Content -->
    <main class="container content-wrapper py-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                @yield('content')
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="text-center">
        <div class="container">
            <p class="mb-1">© {{ date('Y') }} Lapor Cepat. All rights reserved.</p>
            <small>Dibuat dengan ❤️ oleh <a href="#">Tim E</a></small>
        </div>
    </footer>

    <!-- jQuery (cukup 1x) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
    $(document).on('click', '.notif-item', function(e) {
        e.preventDefault();
        let notifId = $(this).data('id');

        $.ajax({
            url: "{{ url('/notifications') }}/" + notifId + "/read",
            type: "POST",
            data: { _token: "{{ csrf_token() }}" },
            success: function(response) {
                if (response.success) {
                    window.location.href = response.redirect_url;
                }
            }
        });
    });
    </script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
