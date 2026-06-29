@extends('backend.v_layouts.app')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">{{ $judul }}</h5>
                <div class="table-responsive">
                    <table id="zero_config" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Pesanan</th>
                                <th>Pelanggan</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pesanan as $p)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $p->kode_pesanan }}</td>
                                <td>{{ $p->user->nama }}</td>
                                <td>Rp. {{ number_format($p->total_harga, 0, ',', '.') }}</td>
                                <td>
                                    @php
                                        $badge = [
                                            'pending'    => 'warning',
                                            'diproses'   => 'info',
                                            'dikirim'    => 'primary',
                                            'selesai'    => 'success',
                                            'dibatalkan' => 'danger',
                                        ][$p->status];
                                    @endphp
                                    <span class="badge badge-{{ $badge }}">{{ ucfirst($p->status) }}</span>
                                </td>
                                <td>{{ $p->created_at->format('d M Y') }}</td>
                                <td>
                                    <a href="{{ route('backend.pesanan.show', $p->id) }}">
                                        <button class="btn btn-info btn-sm">
                                            <i class="fas fa-eye"></i> Detail
                                        </button>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection