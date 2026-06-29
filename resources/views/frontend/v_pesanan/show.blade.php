@extends('frontend.v_layouts.app')
@section('content')

<div class="container mt-5 mb-5">
    <a href="{{ route('frontend.pesanan.index') }}" class="btn btn-sm btn-outline-dark mb-3">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-6">
                    <h5 class="font-weight-bold">{{ $pesanan->kode_pesanan }}</h5>
                    <p class="text-muted mb-1">{{ $pesanan->created_at->format('d M Y, H:i') }}</p>
                    @php
                        $badge = [
                            'pending'    => 'warning',
                            'diproses'   => 'info',
                            'dikirim'    => 'primary',
                            'selesai'    => 'success',
                            'dibatalkan' => 'danger',
                        ][$pesanan->status];
                    @endphp
                    <span class="badge badge-{{ $badge }} p-2">{{ ucfirst($pesanan->status) }}</span>
                </div>
                <div class="col-md-6 text-md-right">
                    <p class="mb-1"><strong>Alamat Pengiriman:</strong></p>
                    <p class="text-muted">{{ $pesanan->alamat_pengiriman }}</p>
                    @if($pesanan->catatan)
                    <p class="mb-1"><strong>Catatan:</strong></p>
                    <p class="text-muted">{{ $pesanan->catatan }}</p>
                    @endif
                </div>
            </div>

            <table class="table table-bordered">
                <thead style="background:#2c3e50; color:white;">
                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pesanan->detailPesanan as $detail)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <img src="{{ asset('storage/img-produk/thumb_sm_' . $detail->produk->foto) }}"
                                    width="50" height="50" style="object-fit:cover; border-radius:6px;" class="mr-3">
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
                        <td colspan="3" class="text-right font-weight-bold">Total</td>
                        <td class="text-success font-weight-bold">
                            Rp. {{ number_format($pesanan->total_harga, 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

@endsection