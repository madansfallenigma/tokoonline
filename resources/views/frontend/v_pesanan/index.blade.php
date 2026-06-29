@extends('frontend.v_layouts.app')
@section('content')

<div class="container mt-5 mb-5">
    <h3 class="font-weight-bold mb-4"><i class="fas fa-receipt"></i> Riwayat Pesanan</h3>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @forelse($pesanan as $p)
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h6 class="font-weight-bold mb-1">{{ $p->kode_pesanan }}</h6>
                    <small class="text-muted">{{ $p->created_at->format('d M Y, H:i') }}</small>
                </div>
                <div class="col-md-2 text-center">
                    @php
                        $badge = [
                            'pending'    => 'warning',
                            'diproses'   => 'info',
                            'dikirim'    => 'primary',
                            'selesai'    => 'success',
                            'dibatalkan' => 'danger',
                        ][$p->status];
                    @endphp
                    <span class="badge badge-{{ $badge }} p-2">{{ ucfirst($p->status) }}</span>
                </div>
                <div class="col-md-2 text-center font-weight-bold text-success">
                    Rp. {{ number_format($p->total_harga, 0, ',', '.') }}
                </div>
                <div class="col-md-2 text-right">
                    <a href="{{ route('frontend.pesanan.show', $p->id) }}"
                       class="btn btn-sm btn-outline-dark">Detail</a>
                    @if($p->status == 'pending')
                    <form action="{{ route('frontend.pesanan.batalkan', $p->id) }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                onclick="return confirm('Batalkan pesanan ini?')">Batalkan</button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="text-center py-5">
        <i class="fas fa-receipt fa-4x text-muted mb-3"></i>
        <h5 class="text-muted">Belum ada pesanan</h5>
        <a href="{{ route('frontend.produk') }}" class="btn btn-dark mt-3">Mulai Belanja</a>
    </div>
    @endforelse
</div>

@endsection