@extends('frontend.v_layouts.app')
@section('content')

<div class="container mt-5 mb-5">
    <h3 class="font-weight-bold mb-4"><i class="fas fa-shopping-cart"></i> Keranjang Belanja</h3>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($keranjang->isEmpty())
    <div class="text-center py-5">
        <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>
        <h5 class="text-muted">Keranjang masih kosong</h5>
        <a href="{{ route('frontend.produk') }}" class="btn btn-dark mt-3">Belanja Sekarang</a>
    </div>
    @else
    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-body p-0">
                    <table class="table mb-0">
                        <thead style="background:#2c3e50; color:white;">
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($keranjang as $item)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="{{ asset('storage/img-produk/thumb_sm_' . $item->produk->foto) }}"
                                             width="60" height="60" style="object-fit:cover; border-radius:8px;" class="mr-3">
                                        <div>
                                            <strong>{{ $item->produk->nama_produk }}</strong><br>
                                            <small class="text-muted">Stok: {{ $item->produk->stok }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>Rp. {{ number_format($item->produk->harga, 0, ',', '.') }}</td>
                                <td style="width:130px;">
                                    <form action="{{ route('frontend.keranjang.update', $item->id) }}" method="POST">
                                        @csrf
                                        <div class="input-group input-group-sm">
                                            <input type="number" name="jumlah" value="{{ $item->jumlah }}"
                                                   min="1" max="{{ $item->produk->stok }}"
                                                   class="form-control" onchange="this.form.submit()">
                                        </div>
                                    </form>
                                </td>
                                <td class="text-success font-weight-bold">
                                    Rp. {{ number_format($item->produk->harga * $item->jumlah, 0, ',', '.') }}
                                </td>
                                <td>
                                    <form action="{{ route('frontend.keranjang.hapus', $item->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="font-weight-bold mb-3">Ringkasan Pesanan</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal</span>
                        <span>Rp. {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between font-weight-bold">
                        <span>Total</span>
                        <span class="text-success">Rp. {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <hr>
                    <form action="{{ route('frontend.pesanan.checkout') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label class="font-weight-bold">Alamat Pengiriman</label>
                            <textarea name="alamat_pengiriman" class="form-control @error('alamat_pengiriman') is-invalid @enderror"
                                      rows="3" placeholder="Masukkan alamat lengkap pengiriman">{{ old('alamat_pengiriman', Auth::user()->alamat) }}</textarea>
                            @error('alamat_pengiriman')
                            <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>Catatan (opsional)</label>
                            <textarea name="catatan" class="form-control" rows="2"
                                      placeholder="Catatan untuk penjual..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-block btn-warning font-weight-bold">
                            <i class="fas fa-check-circle"></i> Checkout Sekarang
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

@endsection