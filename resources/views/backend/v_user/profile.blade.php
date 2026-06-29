@extends('backend.v_layouts.app')
@section('content')

<div class="container-fluid">
    <div class="row">

        {{-- Kartu Info Profil --}}
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    @if($user->foto)
                    <img src="{{ asset('storage/img-user/' . $user->foto) }}"
                         class="rounded-circle mb-3" width="120" height="120"
                         style="object-fit:cover; border: 4px solid #28a745;">
                    @else
                    <img src="{{ asset('storage/img-user/img-default.jpg') }}"
                         class="rounded-circle mb-3" width="120" height="120"
                         style="object-fit:cover; border: 4px solid #6c757d;">
                    @endif
                    <h4 class="card-title">{{ $user->nama }}</h4>
                    <p class="text-muted">{{ $user->email }}</p>
                    <span class="badge badge-{{ $user->role == 1 ? 'success' : 'primary' }} p-2">
                        {{ $user->role == 1 ? 'Super Admin' : 'Admin' }}
                    </span>
                    <br><br>
                    <span class="badge badge-{{ $user->status == 1 ? 'success' : 'secondary' }} p-2">
                        {{ $user->status == 1 ? 'Aktif' : 'NonAktif' }}
                    </span>
                    <hr>
                    <p><i class="mdi mdi-phone"></i> {{ $user->hp ?? '-' }}</p>
                    <a href="{{ route('backend.user.edit', $user->id) }}"
                       class="btn btn-primary btn-block">
                        <i class="far fa-edit"></i> Edit Profil
                    </a>
                </div>
            </div>
        </div>

        {{-- Detail Info --}}
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">{{ $judul }}</h5>
                    <hr>
                    <table class="table">
                        <tr>
                            <th width="200">Nama Lengkap</th>
                            <td>: {{ $user->nama }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>: {{ $user->email }}</td>
                        </tr>
                        <tr>
                            <th>No. HP</th>
                            <td>: {{ $user->hp ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Hak Akses</th>
                            <td>:
                                <span class="badge badge-{{ $user->role == 1 ? 'success' : 'primary' }}">
                                    {{ $user->role == 1 ? 'Super Admin' : 'Admin' }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Status Akun</th>
                            <td>:
                                <span class="badge badge-{{ $user->status == 1 ? 'success' : 'secondary' }}">
                                    {{ $user->status == 1 ? 'Aktif' : 'NonAktif' }}
                                </span>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection