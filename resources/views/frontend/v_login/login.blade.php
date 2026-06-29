@extends('frontend.v_layouts.app')
@section('content')

<div class="container" style="margin-top: 80px; margin-bottom: 80px;">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow" style="border-radius:15px;">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <img src="{{ asset('image/icon_univ_bsi.png') }}" height="70" alt="Logo">
                        <h4 class="mt-3 font-weight-bold">Masuk ke Akun Anda</h4>
                        <p class="text-muted">Toko Jajanan Tradisional</p>
                    </div>

                    @if(session()->has('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    
                    @if(session()->has('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <form action="{{ route('frontend.login.post') }}" method="POST">
                        @csrf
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
                        <button type="submit" class="btn btn-block mt-4"
                                style="background-color:#2c3e50; color:white; border-radius:8px; padding:12px;">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </button>

                        <p class="text-center mt-3 mb-0">
                            Belum punya akun?
                            <a href="{{ route('frontend.register') }}" style="color:#2c3e50; font-weight:bold;">
                                Daftar di sini
                            </a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection