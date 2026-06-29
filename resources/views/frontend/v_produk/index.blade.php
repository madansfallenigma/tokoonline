@extends('frontend.v_layouts.app')
@section('content')

<div class="container mt-5">
    <h3 class="font-weight-bold mb-4">
        <i class="fas fa-shopping-bag"></i> Semua Produk
    </h3>

    <!-- Filter Kategori -->
    <div class="mb-4">
        <a href="{{ route('frontend.produk') }}"
            class="btn btn-sm {{ !request('kategori') ? 'btn-dark' : 'btn-outline-dark' }} mr-2 mb-2">
            Semua
        </a>
        @foreach($kategori as $k)
        <a href="{{ route('frontend.produk', ['kategori' => $k->id]) }}"
            class="btn btn-sm {{ request('kategori') == $k->id ? 'btn-warning' : 'btn-outline-warning' }} mr-2 mb-2">
            {{ $k->nama_kategori }}
        </a>
        @endforeach
    </div>

    <div class="row">
        @forelse($produk as $p)
        <div class="col-md-4 col-sm-6 mb-4">
            <div class="card produk-card shadow-sm h-100">
                <div class="position-relative">
                    <img src="{{ asset('storage/img-produk/' . $p->foto) }}"
                        class="card-img-top" alt="{{ $p->nama_produk }}">
                    <span class="badge badge-warning badge-status">{{ $p->kategori->nama_kategori }}</span>
                </div>
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title font-weight-bold">{{ $p->nama_produk }}</h5>
                    <p class="text-success font-weight-bold">
                        Rp. {{ number_format($p->harga, 0, ',', '.') }}
                    </p>
                    <p class="text-muted small">
                        <i class="fas fa-box"></i> Stok: {{ $p->stok }} &nbsp;
                        <i class="fas fa-weight"></i> {{ $p->berat }} kg
                    </p>
                    @auth
                    <form action="{{ route('frontend.keranjang.tambah') }}" method="POST" class="mt-2">
                        @csrf
                        <input type="hidden" name="produk_id" value="{{ $p->id }}">
                        <input type="hidden" name="jumlah" value="1">
                        <button type="submit" class="btn btn-warning btn-block btn-sm">
                            <i class="fas fa-cart-plus"></i> Tambah ke Keranjang
                        </button>
                    </form>
                    @else
                    <a href="{{ route('frontend.login') }}" class="btn btn-outline-dark btn-block btn-sm mt-2">
                        Login untuk Beli
                    </a>
                    @endauth
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5 text-muted">
            <i class="fas fa-box-open fa-3x mb-3"></i>
            <p>Belum ada produk tersedia.</p>
        </div>
        @endforelse
    </div>
</div>

@endsection