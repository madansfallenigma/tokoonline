@extends('backend.v_layouts.app')
@section('content')
<div class="row">
    <div class="col-12">
        <a href="{{ route('backend.pesanan.index') }}">
            <button class="btn btn-secondary mb-3"><i class="fas fa-arrow-left"></i> Kembali</button>
        </a>
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">{{ $judul }}</h5>
                <div class="row mb-4">
                    <div class="col-md-6">
                        <table class="table table-sm">
                            <tr><th>Kode Pesanan</th><td>: {{ $pesanan->kode_pesanan }}</td></tr>
                            <tr><th>Pelanggan</th><td>: {{ $pesanan->user->nama }}</td></tr>
                            <tr><th>No. HP</th><td>: {{ $pesanan->user->hp }}</td></tr>
                            <tr><th>Alamat</th><td>: {{ $pesanan->alamat_pengiriman }}</td></tr>
                            <tr><th>Catatan</th><td>: {{ $pesanan->catatan ?? '-' }}</td></tr>
                            <tr><th>Tanggal</th><td>: {{ $pesanan->created_at->format('d M Y, H:i') }}</td></tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <form action="{{ route('backend.pesanan.status', $pesanan->id) }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label class="font-weight-bold">Update Status Pesanan</label>
                                <select name="status" class="form-control">
                                    @foreach(['pending','diproses','dikirim','selesai','dibatalkan'] as $s)
                                    <option value="{{ $s }}" {{ $pesanan->status == $s ? 'selected' : '' }}>
                                        {{ ucfirst($s) }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Status
                            </button>
                        </form>
                    </div>
                </div>

                <h6 class="font-weight-bold">Detail Produk</h6>
                <table class="table table-bordered">
                    <thead class="thead-dark">
                        <tr>
                            <th>No</th>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pesanan->detailPesanan as $detail)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="{{ asset('storage/img-produk/thumb_sm_' . $detail->produk->foto) }}"
                                         width="45" height="45" style="object-fit:cover; border-radius:5px;" class="mr-2">
                                    {{ $detail->nama_produk }}
                                </div>
                            </td>
                            <td>Rp. {{ number_format($detail->harga, 0, ',', '.') }}</td>
                            <td>{{ $detail->jumlah }}</td>
                            <td class="text-success font-weight-bold">
                                Rp. {{ number_format($detail->subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4" class="text-right font-weight-bold">Total</td>
                            <td class="text-success font-weight-bold">
                                Rp. {{ number_format($pesanan->total_harga, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection