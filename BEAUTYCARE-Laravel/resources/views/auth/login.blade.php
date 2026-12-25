@extends('layouts.app')

@section('title', 'Login - ASTERIA Salon')

@section('content')

<div class="d-flex align-items-center justify-content-center px-3 py-4"
     style="min-height: 100vh;
            background: linear-gradient(135deg, #F8E8EB, #FFFAF7, #EAC5CE);">

    <div class="container w-100">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-10">

                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="row g-0">

                        {{-- Bagian logo --}}
                        <div class="col-md-5 d-flex flex-column
                                    align-items-center justify-content-center
                                    text-center p-4 p-lg-5"
                             style="background: linear-gradient(145deg, #F8E8EB, #EAC5CE);">

                            <div class="rounded-circle shadow-sm
                                        d-flex align-items-center
                                        justify-content-center mb-4"
                                 style="width: 210px; height: 210px;
                                        background: #FFFFFF;">

                                <img src="{{ asset('images/Beautycare Salon Logo.png') }}"
                                     alt="Logo Beautycare Salon"
                                     class="img-fluid"
                                     style="width: 170px; height: auto;">
                            </div>

                            <h2 class="fw-bold mb-2" style="color: #914D60;">
                                ASTERIA
                            </h2>

                            <p class="mb-0" style="color: #76535D;">
                                Beautycare Salon
                            </p>
                        </div>

                        {{-- Bagian form login --}}
                        <div class="col-md-7 p-4 p-lg-5"
                             style="background: #FFFAF7;">

                            <h2 class="fw-bold mb-2" style="color: #914D60;">
                                Selamat Datang
                            </h2>

                            <p class="text-muted mb-4">
                                Silakan masuk ke akun BEAUTYCARE salon.
                            </p>

                            @if (session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif

                            @if (session('error'))
                                <div class="alert alert-danger">
                                    {{ session('error') }}
                                </div>
                            @endif

                            <form action="/login" method="POST">
                                @csrf

                                <div class="mb-3">
                                    <label for="email" class="form-label fw-semibold"
                                           style="color: #684650;">
                                        Alamat Email
                                    </label>

                                    <input type="email"
                                           id="email"
                                           name="email"
                                           class="form-control rounded-3 @error('email') is-invalid @enderror"
                                           placeholder="Masukkan email"
                                           value="{{ old('email') }}"
                                           style="padding: 12px; border-color: #DFC4CB;"
                                           required>

                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <label for="password" class="form-label fw-semibold"
                                           style="color: #684650;">
                                        Kata Sandi
                                    </label>

                                    <input type="password"
                                           id="password"
                                           name="password"
                                           class="form-control rounded-3 @error('password') is-invalid @enderror"
                                           placeholder="Masukkan kata sandi"
                                           style="padding: 12px; border-color: #DFC4CB;"
                                           required>

                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <button type="submit"
                                        class="btn w-100 py-3 rounded-3 fw-semibold"
                                        style="background: #914D60; color: white;">
                                    Masuk
                                </button>
                            </form>

                            <div class="text-center mt-4">
                                <p class="small mb-0" style="color: #76535D;">
                                    Belum punya akun?
                                    <a href="/register"
                                       class="fw-semibold text-decoration-none"
                                       style="color: #914D60;">
                                        Daftar sekarang
                                    </a>
                                </p>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

@endsection