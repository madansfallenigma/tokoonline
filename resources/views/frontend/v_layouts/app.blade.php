<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Jajanan Tradisional</title>
    <link rel="icon" type="image/png" href="{{ asset('image/icon_univ_bsi.png') }}">
    <!-- Bootstrap 4 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }

        /* Navbar */
        .navbar-brand img { height: 40px; }
        .navbar { background-color: #2c3e50 !important; }
        .navbar .nav-link { color: #ecf0f1 !important; }
        .navbar .nav-link:hover { color: #f39c12 !important; }

        /* Hero */
        .hero-section {
            background: linear-gradient(135deg, #2c3e50, #3498db);
            color: white;
            padding: 80px 0;
        }

        /* Cards Produk */
        .produk-card { transition: transform 0.2s; border: none; border-radius: 10px; overflow: hidden; }
        .produk-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.15); }
        .produk-card img { height: 200px; object-fit: cover; }
        .badge-status { position: absolute; top: 10px; right: 10px; }

        /* Footer */
        footer { background-color: #2c3e50; color: #ecf0f1; padding: 30px 0; margin-top: 60px; }
        footer a { color: #f39c12; text-decoration: none; }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('frontend.home') }}">
            <img src="{{ asset('image/icon_univ_bsi.png') }}" alt="Logo" class="mr-2">
            <span style="color:#f39c12; font-weight:bold;">Toko Jajanan Tradisional</span>
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('frontend.home') }}">
                        <i class="fas fa-home"></i> Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('frontend.produk') }}">
                        <i class="fas fa-shopping-bag"></i> Produk
                    </a>
                </li>
                @auth
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('frontend.keranjang') }}">
                        <i class="fas fa-shopping-cart"></i> Keranjang
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('frontend.pesanan.index') }}">
                        <i class="fas fa-receipt"></i> Pesanan Saya
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown">
                        <i class="fas fa-user-circle"></i> {{ Auth::user()->nama }}
                    </a>
                    <div class="dropdown-menu dropdown-menu-right">
                        @if(Auth::user()->role != 2)
                        <a class="dropdown-item" href="{{ route('backend.beranda') }}">
                            <i class="fas fa-tachometer-alt"></i> Dashboard Admin
                        </a>
                        <div class="dropdown-divider"></div>
                        @endif
                        <a class="dropdown-item" href=""
                            onclick="event.preventDefault(); document.getElementById('logout-frontend').submit();">
                            <i class="fas fa-sign-out-alt"></i> Keluar
                        </a>
                    </div>
                </li>
                @else
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('frontend.login') }}">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<!-- Content -->
@yield('content')

<!-- Footer -->
<footer>
    <div class="container text-center">
        <p class="mb-1"><strong style="color:#f39c12;">Toko Jajanan Tradisional</strong></p>
        <p class="mb-0" style="font-size:13px;">
            Web Programming II &copy; {{ date('Y') }} &mdash;
            <a href="https://bsi.ac.id/">Universitas Bina Sarana Informatika</a>
        </p>
    </div>
</footer>

<form id="logout-frontend" action="{{ route('backend.logout') }}" method="POST" class="d-none">
    @csrf
</form>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>
{{-- SweetAlert CDN --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

{{-- Notif Success --}}
@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: "{{ session('success') }}",
        timer: 3000,
        showConfirmButton: false,
        toast: true,
        position: 'top-end',
    });
</script>
@endif

{{-- Notif Error --}}
@if(session('error'))
<script>
    Swal.fire({
        icon: 'error',
        title: 'Gagal!',
        text: "{{ session('error') }}",
        timer: 3000,
        showConfirmButton: false,
        toast: true,
        position: 'top-end',
    });
</script>
@endif
</body>
</html>