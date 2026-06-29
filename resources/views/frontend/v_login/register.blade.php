@extends('frontend.v_layouts.app')
@section('content')

<div class="container" style="margin-top: 80px; margin-bottom: 80px;">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow" style="border-radius:15px;">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <img src="{{ asset('image/icon_univ_bsi.png') }}" height="70" alt="Logo">
                        <h4 class="mt-3 font-weight-bold">Buat Akun Baru</h4>
                        <p class="text-muted">Toko Jajanan Tradisional</p>
                    </div>

                    @if(session()->has('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <form action="{{ route('frontend.register.post') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                </div>
                                <input type="text" name="nama" value="{{ old('nama') }}"
                                       class="form-control @error('nama') is-invalid @enderror"
                                       placeholder="Masukkan Nama Lengkap">
                                @error('nama') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Email</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                </div>
                                <input type="email" name="email" value="{{ old('email') }}"
                                       class="form-control @error('email') is-invalid @enderror"
                                       placeholder="Masukkan Email">
                                @error('email') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label>No. HP</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                </div>
                                <input type="text" name="hp" value="{{ old('hp') }}"
                                       class="form-control @error('hp') is-invalid @enderror"
                                       placeholder="Masukkan No. HP"
                                       onkeypress="return event.charCode >= 48 && event.charCode <= 57">
                                @error('hp') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Alamat Rumah</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-home"></i></span>
                                </div>
                                <textarea name="alamat"
                                        class="form-control @error('alamat') is-invalid @enderror"
                                        placeholder="Masukkan Alamat Lengkap" rows="3">{{ old('alamat') }}</textarea>
                                @error('alamat') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Password</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                </div>
                                <input type="password" name="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       placeholder="Masukkan Password">
                                @error('password') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Konfirmasi Password</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                </div>
                                <input type="password" name="password_confirmation"
                                       class="form-control"
                                       placeholder="Ulangi Password">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-block mt-4"
                                style="background-color:#2c3e50; color:white; border-radius:8px; padding:12px;">
                            <i class="fas fa-user-plus"></i> Daftar Sekarang
                        </button>

                        <p class="text-center mt-3 mb-0">
                            Sudah punya akun?
                            <a href="{{ route('frontend.login') }}" style="color:#2c3e50; font-weight:bold;">
                                Login di sini
                            </a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection