@extends('frontend.v_layouts.app')
@section('content')

<!-- Hero Section -->
<div class="hero-section text-center">
    <div class="container">
        <h1 class="display-4 font-weight-bold mb-3">🍡 Jajanan Tradisional</h1>
        <p class="lead mb-4">Nikmati cita rasa autentik jajanan tradisional Indonesia.<br>
            Dibuat dengan bahan pilihan, tanpa pengawet, fresh setiap hari.</p>
        <a href="{{ route('frontend.produk') }}" class="btn btn-warning btn-lg px-5">
            <i class="fas fa-shopping-bag"></i> Lihat Produk
        </a>
    </div>
</div>

<!-- Produk Unggulan -->
<div class="container mt-5">
    <h3 class="font-weight-bold text-center mb-4">Produk Unggulan</h3>
    <div class="row">
        @forelse($produkTerbaru as $p)
        <div class="col-md-4 mb-4">
            <div class="card produk-card shadow-sm h-100">
                <div class="position-relative">
                    <img src="{{ asset('storage/img-produk/' . $p->foto) }}"
                         class="card-img-top" alt="{{ $p->nama_produk }}">
                    <span class="badge badge-warning badge-status">{{ $p->kategori->nama_kategori }}</span>
                </div>
                <div class="card-body">
                    <h5 class="card-title font-weight-bold">{{ $p->nama_produk }}</h5>
                    <p class="text-success font-weight-bold mb-1">
                        Rp. {{ number_format($p->harga, 0, ',', '.') }}
                    </p>
                    <small class="text-muted">Stok: {{ $p->stok }}</small>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center text-muted">Belum ada produk</div>
        @endforelse
    </div>
    <div class="text-center mt-3">
        <a href="{{ route('frontend.produk') }}" class="btn btn-outline-dark px-4">
            Lihat Semua Produk <i class="fas fa-arrow-right"></i>
        </a>
    </div>
</div>

<!-- Info Section -->
<div class="container mt-5 mb-4">
    <div class="row text-center">
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm p-4" style="border-radius:12px;">
                <i class="fas fa-leaf fa-3x mb-3" style="color:#27ae60;"></i>
                <h5 class="font-weight-bold">Bahan Alami</h5>
                <p class="text-muted">Dibuat dari bahan-bahan alami pilihan tanpa bahan pengawet berbahaya.</p>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm p-4" style="border-radius:12px;">
                <i class="fas fa-shipping-fast fa-3x mb-3" style="color:#2980b9;"></i>
                <h5 class="font-weight-bold">Pengiriman Cepat</h5>
                <p class="text-muted">Produk dikirim fresh langsung dari dapur ke tangan Anda.</p>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm p-4" style="border-radius:12px;">
                <i class="fas fa-star fa-3x mb-3" style="color:#f39c12;"></i>
                <h5 class="font-weight-bold">Kualitas Terjamin</h5>
                <p class="text-muted">Resep tradisional turun-temurun dengan cita rasa autentik.</p>
            </div>
        </div>
    </div>
</div>

@endsection