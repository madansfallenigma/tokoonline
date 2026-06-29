@extends('backend.v_layouts.app')
@section('content')

{{-- Cards Statistik --}}
<div class="row">
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="mr-3"><i class="mdi mdi-account-multiple" style="font-size:40px"></i></div>
                    <div>
                        <h2 class="mb-0">{{ $totalUser }}</h2>
                        <p class="mb-0">Total User</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="mr-3"><i class="mdi mdi-tag-multiple" style="font-size:40px"></i></div>
                    <div>
                        <h2 class="mb-0">{{ $totalKategori }}</h2>
                        <p class="mb-0">Total Kategori</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="mr-3"><i class="mdi mdi-shopping" style="font-size:40px"></i></div>
                    <div>
                        <h2 class="mb-0">{{ $totalProduk }}</h2>
                        <p class="mb-0">Total Produk</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="mr-3"><i class="mdi mdi-check-circle" style="font-size:40px"></i></div>
                    <div>
                        <h2 class="mb-0">{{ $produkAktif }}</h2>
                        <p class="mb-0">Produk Aktif</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Info User Login --}}
<div class="row mt-3">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="alert alert-success mb-0">
                    <h5 class="alert-heading">
                        <i class="mdi mdi-hand-wave"></i>
                        Selamat Datang, <strong>{{ Auth::user()->nama }}</strong>
                    </h5>
                    Anda login sebagai
                    <strong>
                        @if(Auth::user()->role == 1) Super Admin
                        @elseif(Auth::user()->role == 0) Admin
                        @elseif(Auth::user()->role == 2) Pelanggan
                        @endif
                    </strong>
                    di sistem Toko Jajanan Tradisional.
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Tabel Produk Terbaru --}}
<div class="row mt-3">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><i class="mdi mdi-clock-outline"></i> 5 Produk Terbaru</h5>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Foto</th>
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($produkTerbaru as $i => $p)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>
                                    <img src="{{ asset('storage/img-produk/' . $p->foto) }}"
                                         width="50" height="50"
                                         style="object-fit:cover; border-radius:5px;">
                                </td>
                                <td>{{ $p->nama_produk }}</td>
                                <td>{{ $p->kategori->nama_kategori }}</td>
                                <td>Rp. {{ number_format($p->harga, 0, ',', '.') }}</td>
                                <td>{{ $p->stok }}</td>
                                <td>
                                    @if($p->status == 1)
                                    <span class="badge badge-success">Publis</span>
                                    @else
                                    <span class="badge badge-secondary">Blok</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="7" class="text-center">Belum ada produk</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection