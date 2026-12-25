@extends('layouts.app')

@section('title', 'Register - ASTERIA Salon')

@section('content')

<div class="container-fluid px-3" style="
    background: linear-gradient(135deg, #F8E8EB, #FFFAF7, #EAC5CE);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding-top: 80px;
    padding-bottom: 40px;
">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-11 col-lg-9 col-xl-8">

                <div class="card border-0 shadow rounded-4 overflow-hidden">
                    <div class="row g-0">

                        {{-- Panel logo kiri --}}
                        <div class="col-md-5 d-flex flex-column align-items-center justify-content-center text-center p-4"
                            style="background: linear-gradient(135deg, #F8E8EB, #EAC5CE); color: #684650;">

                            <div class="rounded-circle d-flex align-items-center justify-content-center mb-3"
                                style="background-color: white; width: 160px; height: 160px;">

                                <img src="{{ asset('images/Beautycare Salon Logo.png') }}"
                                    alt="Logo ASTERIA Salon"
                                    class="img-fluid"
                                    style="width: 130px; height: 130px; object-fit: contain;">
                            </div>

                            <h2 class="fw-bold mb-1">ASTERIA</h2>
                            <p class="mb-0">Beautycare Salon</p>
                        </div>

                        {{-- Form register kanan --}}
                        <div class="col-md-7 p-4 p-lg-5" style="background-color: #FFFAF7;">

                            <h2 class="fw-bold mb-2" style="color: #684650;">
                                Buat Akun
                            </h2>
                            <p class="mb-4" style="color: #76535D;">
                                Daftar untuk bergabung dengan BEAUTYCARE Salon.
                            </p>

                            @if(session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif

                            @if(session('error'))
                                <div class="alert alert-danger">
                                    {{ session('error') }}
                                </div>
                            @endif

                            <form action="{{ url('/register') }}" method="POST">
                                @csrf

                                <div class="mb-3">
                                    <label for="name" class="form-label fw-semibold" style="color: #684650;">
                                        Nama Lengkap
                                    </label>
                                    <input type="text"
                                        class="form-control rounded-3 @error('name') is-invalid @enderror"
                                        id="name" name="name"
                                        value="{{ old('name') }}"
                                        placeholder="Masukkan nama lengkap"
                                        required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label fw-semibold" style="color: #684650;">
                                        Email
                                    </label>
                                    <input type="email"
                                        class="form-control rounded-3 @error('email') is-invalid @enderror"
                                        id="email" name="email"
                                        value="{{ old('email') }}"
                                        placeholder="Masukkan email"
                                        required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="password" class="form-label fw-semibold" style="color: #684650;">
                                        Password
                                    </label>
                                    <input type="password"
                                        class="form-control rounded-3 @error('password') is-invalid @enderror"
                                        id="password" name="password"
                                        placeholder="Masukkan password"
                                        required>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <label for="password_confirmation" class="form-label fw-semibold" style="color: #684650;">
                                        Konfirmasi Password
                                    </label>
                                    <input type="password"
                                        class="form-control rounded-3"
                                        id="password_confirmation"
                                        name="password_confirmation"
                                        placeholder="Ulangi password"
                                        required>
                                </div>

                                <button type="submit"
                                    class="btn w-100 rounded-3 py-2 fw-semibold"
                                    style="background-color: #C47F8D; color: white;">
                                    Daftar
                                </button>

                                <div class="text-center mt-3" style="color: #76535D;">
                                    Sudah punya akun?
                                    <a href="{{ url('/login') }}"
                                        class="fw-semibold text-decoration-none"
                                        style="color: #914D60;">
                                        Login
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

@endsection