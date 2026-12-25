<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - ASTERIA</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background:#faf6f8;
            color:#492d3d;
            font-family: 'Segoe UI', sans-serif;
        }
        .sidebar {
            background:#f4e3ec;
            min-height: 100vh;
            border-right: 1px solid#ead4df;
        }
        .brand {
            color:#a83f68;
            font-family: Georgia, serif;
            letter-spacing: 3px;
        }
        .sidebar .nav-link {
            color:#57384b;
            border-radius: 12px;
            padding: 13px 16px;
        }
        .sidebar .nav-link.active {
            background:#bb527c;
            color: white;
        }
        .sidebar .nav-link i {
            margin-right: 10px;
            font-size: 19px;
        }
        .welcome {
            min-height: 200px;
            background: linear-gradient(90deg,#f4d9e6,#f4d9e6 35%,#f4d9e680),
                url('https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?w=1400&q=85') center right / cover;
            border-radius: 24px;
        }
        .stat-pink { background:#f7dfe9; }
        .stat-cream { background:#faebdf; }
        .stat-lilac { background:#eee2f6; }
        .stat-icon {
            width: 48px;
            height: 48px;
            font-size: 23px;
        }
        .panel {
            border: 1px solid#eee3e9;
            border-radius: 22px;
        }
        .btn-pink {
            background:#efd0df;
            color:#a83f68;
        }
        .footer-banner {
            background: linear-gradient(110deg,#edc9dc,#f8e8ef);
            color:#873958;
        }
        @media (max-width: 767px) {
            .sidebar { min-height: auto; }
        }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">

        <aside class="col-12 col-md-3 col-xl-2 sidebar p-3 p-lg-4">
            <div class="text-center mb-4">
                <i class="bi bi-flower1 fs-1" style="color:#a83f68"></i>
                <h1 class="brand fw-normal mb-0">ASTERIA</h1>
                <small class="text-secondary">Beauty Salon</small>
            </div>

            <nav class="nav flex-column gap-2">
                <span class="nav-link active">
                    <i class="bi bi-grid"></i> Dashboard
                </span>
                <span class="nav-link">
                    <i class="bi bi-scissors"></i> Layanan
                </span>
                <span class="nav-link">
                    <i class="bi bi-calendar-check"></i> Reservasi
                </span>
                <span class="nav-link">
                    <i class="bi bi-people"></i> Pelanggan
                </span>
                @if(session('role') === 'pemilik')
                    <span class="nav-link">
                        <i class="bi bi-bar-chart"></i> Laporan
                    </span>
                @endif
            </nav>

            <hr class="my-4">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-pink w-100 rounded-3 py-2" type="submit">
                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                </button>
            </form>
        </aside>

        <main class="col-12 col-md-9 col-xl-10 p-3 p-lg-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0">Dashboard</h4>
                <div class="bg-white rounded-pill shadow-sm px-3 py-2 d-flex align-items-center gap-2">
                    <i class="bi bi-person-circle fs-2" style="color:#bb527c"></i>
                    <div>
                        <strong>{{ session('nama_pengguna') }}</strong>
                        <div class="small text-secondary">{{ ucfirst(session('role')) }}</div>
                    </div>
                </div>
            </div>

            <section class="welcome p-4 p-lg-5 d-flex flex-column justify-content-center">
                <span>Selamat datang,</span>
                <h2 class="display-5 fw-bold mb-2">{{ session('nama_pengguna') }}!</h2>
                <p class="mb-0">Pantau reservasi dan perkembangan salon ASTERIA.</p>
            </section>

            @if(session('role') === 'pemilik')
                <div class="row g-3 my-2">
                    @foreach([
                        ['Total Reservasi', '124', 'bi-calendar-heart', 'stat-pink', '#c45e86'],
                        ['Total Pendapatan', 'Rp 12.500.000', 'bi-wallet2', 'stat-cream', '#d99a64'],
                        ['Total Pelanggan', '532', 'bi-people', 'stat-lilac', '#a477b8']
                    ] as $stat)
                        <div class="col-12 col-lg-4">
                            <div class="card border-0 rounded-4 h-100 {{ $stat[3] }}">
                                <div class="card-body d-flex align-items-center gap-3">
                                    <div class="stat-icon rounded-circle text-white d-flex align-items-center justify-content-center flex-shrink-0"
                                         style="background:{{ $stat[4] }}">
                                        <i class="bi {{ $stat[2] }}"></i>
                                    </div>
                                    <div>
                                        <div>{{ $stat[0] }}</div>
                                        <h4 class="fw-bold mb-0">{{ $stat[1] }}</h4>
                                        <small class="text-secondary">Data contoh</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="row g-3 mt-1">
                    <div class="col-12 col-xl-7">
                        <div class="card panel h-100 p-3 p-lg-4">
                            <h5><i class="bi bi-graph-up me-2"></i> Grafik Pendapatan</h5>
                            <small class="text-secondary">6 bulan terakhir (contoh)</small>
                            <svg viewBox="0 0 420 230" class="w-100 mt-3" role="img" aria-label="Grafik pendapatan contoh">
                                <defs>
                                    <linearGradient id="fill" x1="0" y1="0" x2="0" y2="1">
                                        <stop offset="0%" stop-color="#df79a0" stop-opacity=".4"/>
                                        <stop offset="100%" stop-color="#df79a0" stop-opacity=".02"/>
                                    </linearGradient>
                                </defs>
                                @foreach([20,80,140,200] as $y)
                                    <line x1="45" x2="400" y1="{{ $y }}" y2="{{ $y }}" stroke="#eadfe6"/>
                                @endforeach
                                <g font-size="12" fill="#806d79">
                                    <text x="2" y="24">15 jt</text>
                                    <text x="2" y="84">10 jt</text>
                                    <text x="8" y="144">5 jt</text>
                                    <text x="8" y="204">0 jt</text>
                                </g>
                                <path d="M45 134 L116 86 L187 101 L258 119 L329 80 L400 50 L400 200 L45 200 Z" fill="url(#fill)"/>
                                <polyline points="45,134 116,86 187,101 258,119 329,80 400,50"
                                          fill="none" stroke="#ce608c" stroke-width="3" stroke-linejoin="round"/>
                                @foreach([[45,134],[116,86],[187,101],[258,119],[329,80],[400,50]] as $p)
                                    <circle cx="{{ $p[0] }}" cy="{{ $p[1] }}" r="5" fill="#ce608c" stroke="white" stroke-width="2"/>
                                @endforeach
                                @foreach(['Jul','Agu','Sep','Okt','Nov','Des'] as $i => $bulan)
                                    <text x="{{ 45 + $i * 71 }}" y="222" text-anchor="middle" font-size="12" fill="#806d79">{{ $bulan }}</text>
                                @endforeach
                            </svg>
                        </div>
                    </div>
                    <div class="col-12 col-xl-5">
                        <div class="card panel h-100 p-3 p-lg-4">
                            <h5 class="mb-3"><i class="bi bi-calendar-event me-2"></i> Reservasi Terbaru</h5>
                            @foreach([
                                ['Siti Nurhaliza', 'Facial Treatment', 'Dikonfirmasi', 'text-bg-success'],
                                ['Aisyah Putri', 'Hair Spa', 'Menunggu', 'text-bg-warning'],
                                ['Dewi Lestari', 'Manicure', 'Dikonfirmasi', 'text-bg-success']
                            ] as $booking)
                                <div class="d-flex align-items-center gap-3 py-3 border-bottom">
                                    <i class="bi bi-person-circle fs-2" style="color:#bc6a8b"></i>
                                    <div>
                                        <strong>{{ $booking[0] }}</strong>
                                        <div class="small text-secondary">{{ $booking[1] }}</div>
                                        <span class="badge rounded-pill {{ $booking[3] }}">{{ $booking[2] }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @else
                <div class="card panel p-4 mt-4">
                    <h5>Menu {{ ucfirst(session('role')) }}</h5>
                    <p class="mb-0">Fitur layanan dan reservasi akan ditambahkan di sini.</p>
                </div>
            @endif

            <div class="footer-banner rounded-4 p-4 mt-4 d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="brand mb-1">ASTERIA Beauty Salon</h4>
                    <span>Cantik, percaya diri, setiap hari.</span>
                </div>
                <i class="bi bi-flower1 fs-1"></i>
            </div>
        </main>
    </div>
</div>
</body>
</html>