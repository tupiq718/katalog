<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> UKK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .navbar-custom { background-color: #0d6efd; }
        .navbar-custom .nav-link, .navbar-custom .navbar-brand { color: white; }
    </style>
</head>
<style>
    /* Efek Fade In saat halaman dimuat */
    body {
        animation: fadeInPage 0.8s ease-in-out;
        background-color: #f8f9fa; /* Warna dasar biar gak terlalu putih */
    }

    @keyframes fadeInPage {
        from { opacity: 0; transform: translateY(5px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Modern Indigo Theme untuk Navbar & Tombol */
    .navbar {
        background: linear-gradient(135deg, #4e73df 0%, #224abe 100%) !important;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .btn-primary {
        background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
        border: none;
        transition: 0.3s;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(78,115,223,0.4);
    }
    
    /* Custom Sidebar/Card untuk Admin */
    .card {
        border-radius: 15px;
        border: none;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    }
</style>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-custom mb-4 shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">🛍️ UKK</a>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    @auth
                        @if(strtolower(Auth::user()->role) == 'admin')
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard Admin</a></li>
                        @endif
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-link nav-link" style="text-decoration: none;">Keluar ({{ Auth::user()->name }})</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Masuk</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Daftar</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <div class="py-2">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

<script>
    // Memberikan efek fade out saat user klik link (pindah halaman)
    document.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', function(e) {
            if (this.hostname === window.location.hostname && !this.hash) {
                e.preventDefault();
                let url = this.href;
                document.body.style.opacity = '0';
                document.body.style.transition = '0.5s';
                setTimeout(() => {
                    window.location.href = url;
                }, 500);
            }
        });
    });
</script>
</html>