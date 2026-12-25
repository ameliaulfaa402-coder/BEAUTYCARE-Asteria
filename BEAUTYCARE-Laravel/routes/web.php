<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');

// Register pelanggan
Route::post('/register', function (Request $request) {
    $data = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255', 'unique:pengguna,email'],
        'password' => ['required', 'string', 'min:8', 'confirmed'],
    ]);

    DB::table('pengguna')->insert([
        'nama_pengguna' => $data['name'],
        'email' => $data['email'],
        'password' => Hash::make($data['password']),
        'role' => 'pelanggan',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return redirect()->route('login')
        ->with('success', 'Akun pelanggan berhasil dibuat. Silakan login.');
});

// Proses login
Route::post('/login', function (Request $request) {
    $data = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required', 'string'],
    ]);

    $pengguna = DB::table('pengguna')
        ->where('email', $data['email'])
        ->first();

    if (!$pengguna || !Hash::check($data['password'], $pengguna->password)) {
        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    $request->session()->regenerate();

    $request->session()->put([
        'nama_pengguna' => $pengguna->nama_pengguna,
        'role' => $pengguna->role,
    ]);

    return redirect()->route('dashboard');
});

// Dashboard
Route::get('/dashboard', function (Request $request) {
    if (!$request->session()->has('role')) {
        return redirect()->route('login');
    }

    return view('dashboard');
})->name('dashboard');

// Logout
Route::post('/logout', function (Request $request) {
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
})->name('logout');