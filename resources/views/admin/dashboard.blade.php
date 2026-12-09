<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - FoodRescue</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <style>
        .brand-link { text-decoration: none; color: inherit; }
        .brand-logo-img { width: 24px; height: 24px; object-fit: contain; }
        .logout-form { margin-top: 10px; }

        /* Penyesuaian ukuran & alignment ikon Lucide */
        .admin-nav a { display: flex; align-items: center; gap: 10px; }
        .admin-nav a svg.lucide { width: 17px; height: 17px; flex-shrink: 0; }
        .chev { display: inline-flex; align-items: center; }
        .chev svg.lucide { width: 15px; height: 15px; color: #64748b; }

        .btn-logout-sidebar {
            width: 100%; padding: 10px 12px; background: #fee2e2; color: #b91c1c;
            border: 1px solid #fecaca; border-radius: 10px; font-family: inherit;
            font-size: 13px; font-weight: 600; cursor: pointer;
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .btn-logout-sidebar:hover { background: #fecaca; }
        .btn-logout-sidebar svg.lucide { width: 16px; height: 16px; }

        .admin-search { display: inline-flex; align-items: center; gap: 8px; }
        .admin-search svg.lucide { width: 16px; height: 16px; color: #64748b; flex-shrink: 0; }

        .admin-bell { display: inline-flex; align-items: center; justify-content: center; }
        .admin-bell svg.lucide { width: 18px; height: 18px; }

        .admin-date { display: inline-flex; align-items: center; gap: 7px; }
        .admin-date svg.lucide { width: 15px; height: 15px; color: #475569; flex-shrink: 0; }

        /* Warna tegas untuk ikon kartu statistik */
        .stat-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #0b4f2c;
        }
        .stat-icon.blue {
            color: #1d4ed8;
        }
        .stat-icon svg.lucide {
            width: 19px;
            height: 19px;
            stroke-width: 2.2;
        }

        .btn-inline-icon {
            display: inline-flex; align-items: center; justify-content: center; gap: 6px;
        }
        .btn-inline-icon svg.lucide { width: 15px; height: 15px; }

        .more-dots { color: var(--a-muted); display: inline-flex; align-items: center; }
        .more-dots svg.lucide { width: 18px; height: 18px; }

        .cat-ico { display: inline-flex; align-items: center; justify-content: center; }
        .cat-ico svg.lucide { width: 18px; height: 18px; }

        .impact .ico, .sync .ico { display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .impact .ico svg.lucide, .sync .ico svg.lucide { width: 20px; height: 20px; }

        .impact a { display: inline-flex; align-items: center; gap: 5px; }
        .impact a svg.lucide { width: 15px; height: 15px; }

        .td-empty { text-align: center; padding: 24px; color: #6b7280; }
    </style>
</head>
<body class="admin-body">
@php
    $stats = [
        [
            'label' => 'Total produk aktif',
            'value' => $produkAktif,
            'trend' => 'Dari ' . $totalProduk . ' total menu',
            'icon'  => 'box',
            'cls'   => ''
        ],
        [
            'label' => 'Transaksi hari ini',
            'value' => $transaksiHariIni,
            'trend' => $transaksiMenunggu . ' menunggu pickup',
            'icon'  => 'shopping-bag',
            'cls'   => 'blue'
        ],
        [
            'label' => 'Nilai transaksi',
            'value' => $nilaiTransaksiFormatted,
            'trend' => 'Total pesanan aktif',
            'icon'  => 'wallet',
            'cls'   => ''
        ],
    ];

    $statusMap = [
        'menunggu'     => ['label' => 'Menunggu',     'cls' => 'menunggu'],
        'siap_diambil' => ['label' => 'Siap diambil', 'cls' => 'siap'],
        'selesai'      => ['label' => 'Selesai',      'cls' => 'selesai'],
        'dibatalkan'   => ['label' => 'Dibatalkan',   'cls' => 'menunggu'],
    ];

    $persenAktif = $totalProduk > 0 ? round(($produkAktif / $totalProduk) * 100) : 0;
@endphp

<div class="admin-backdrop" id="admin-backdrop"></div>

<div class="admin-shell">
    <aside class="admin-sidebar" id="admin-sidebar">
        <a href="{{ url('/') }}" class="admin-brand brand-link">
            <div class="admin-logo">
                <img src="{{ asset('images/logo-foodrescue.png') }}" alt="Logo FoodRescue" class="brand-logo-img">
            </div>
            <div><strong>FoodRescue</strong><small>Admin dashboard</small></div>
        </a>

        <div class="admin-nav-label">MENU UTAMA</div>
        <nav class="admin-nav">
            <a href="{{ url('/admin/dashboard') }}" class="active"><i data-lucide="layout-grid"></i> Ringkasan</a>
            <a href="{{ url('/admin/produk') }}"><i data-lucide="box"></i> Manajemen Produk</a>
            <a href="{{ url('/admin/transaksi') }}">
                <i data-lucide="receipt"></i> Riwayat Transaksi
                @if ($transaksiMenunggu > 0)
                    <span class="nav-badge">{{ $transaksiMenunggu }}</span>
                @endif
            </a>
        </nav>

        <div class="admin-nav-label">PENGELOLAAN</div>
        <nav class="admin-nav">
            <a href="{{ url('/admin/laporan') }}"><i data-lucide="bar-chart-3"></i> Laporan &amp; Analitik</a>
            <a href="{{ url('/admin/pengguna') }}"><i data-lucide="users"></i> Kelola Pengguna</a>
        </nav>

        <div class="admin-user">
            <div class="admin-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'AD', 0, 2)) }}</div>
            <div><strong>{{ auth()->user()->name ?? 'Admin FoodRescue' }}</strong><small>Administrator</small></div>
            <span class="chev"><i data-lucide="chevrons-up-down"></i></span>
        </div>

        <form action="{{ route('logout') }}" method="POST" class="logout-form">
            @csrf
            <button type="submit" class="btn-logout-sidebar">
                <i data-lucide="log-out"></i> Keluar
            </button>
        </form>
    </aside>

    <main class="admin-main">
        <div class="admin-topbar">
            <div class="admin-topbar-head">
                <button type="button" class="admin-mobile-toggle" id="admin-menu-btn" aria-label="Buka menu navigasi">
                    <i data-lucide="menu"></i>
                </button>
                <div>
                    <div class="admin-crumb">FoodRescue / Dashboard</div>
                    <h1 class="admin-title">Selamat pagi, {{ auth()->user()->name ?? 'Admin' }} 👋</h1>
                </div>
            </div>
            <div class="admin-top-actions">
                <label class="admin-search">
                    <i data-lucide="search"></i>
                    <input type="text" id="admin-search" placeholder="Cari produk atau transaksi...">
                    <kbd>⌘ K</kbd>
                </label>
                <button type="button" class="admin-bell" aria-label="Notifikasi">
                    <i data-lucide="bell"></i>
                </button>
            </div>
        </div>

        <div class="admin-sub">
            <span>Pantau aktivitas katalog dan pesanan aplikasi hari ini.</span>
            <span class="admin-date">
                <i data-lucide="calendar"></i> {{ now()->format('d M Y') }} <i data-lucide="chevron-down"></i>
            </span>
        </div>

        <div class="admin-stats">
            @foreach ($stats as $s)
                <div class="admin-card">
                    <div class="stat-top">
                        <span>{{ $s['label'] }}</span>
                        <span class="stat-icon {{ $s['cls'] }}"><i data-lucide="{{ $s['icon'] }}"></i></span>
                    </div>
                    <div class="stat-body">
                        <span class="stat-value">{{ $s['value'] }}</span>
                        <span class="stat-trend">{{ $s['trend'] }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="admin-grid">
            <section class="admin-card">
                <div class="card-head">
                    <div>
                        <h2>Transaksi terbaru</h2>
                        <p>Aktivitas pesanan dari aplikasi</p>
                    </div>
                    <a href="{{ url('/admin/transaksi') }}" class="btn-outline btn-inline-icon">
                        Lihat semua <i data-lucide="arrow-right"></i>
                    </a>
                </div>
                <table class="trx-table" id="trx-table">
                    <thead>
                        <tr><th>ID PESANAN</th><th>PELANGGAN</th><th>TOTAL</th><th>STATUS</th><th>WAKTU</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($transaksiTerbaru as $t)
                            @php
                                $st = $statusMap[$t->status] ?? ['label' => ucfirst($t->status), 'cls' => 'menunggu'];
                            @endphp
                            <tr>
                                <td class="trx-id">{{ $t->kode_pesanan }}</td>
                                <td class="trx-name">
                                    <strong>{{ $t->user->name ?? 'Pelanggan' }}</strong>
                                    <small>{{ $t->produk->nama_produk ?? 'Produk dihapus' }} ({{ $t->jumlah_kg }} kg)</small>
                                </td>
                                <td>Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
                                <td><span class="status {{ $st['cls'] }}">{{ $st['label'] }}</span></td>
                                <td class="trx-time">{{ $t->created_at ? $t->created_at->format('H:i') : '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="td-empty">
                                    Belum ada transaksi masuk dari aplikasi mobile.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </section>

            <section class="admin-card">
                <div class="card-head">
                    <div>
                        <h2>Katalog produk</h2>
                        <p>Kelola ketersediaan menu</p>
                    </div>
                    <span class="more-dots"><i data-lucide="more-horizontal"></i></span>
                </div>

                <div class="cat-progress">
                    <div class="cat-progress-row"><span>Produk aktif</span><strong>{{ $produkAktif }} / {{ $totalProduk }}</strong></div>
                    <div class="progress-track"><div class="progress-fill" id="cat-progress-fill" data-width="{{ $persenAktif }}"></div></div>
                    <small>{{ $produkNonaktif }} produk sedang dinonaktifkan</small>
                </div>

                <div class="cat-item">
                    <span class="cat-ico"><i data-lucide="check-circle-2"></i></span>
                    <div><strong>Tersedia</strong><small>Produk tayang di aplikasi</small></div>
                    <span class="cat-num">{{ $produkTersedia }}</span>
                </div>
                <div class="cat-item">
                    <span class="cat-ico warn"><i data-lucide="alert-circle"></i></span>
                    <div><strong>Stok menipis</strong><small>Sisa kurang dari 5 item</small></div>
                    <span class="cat-num">{{ $stokMenipis }}</span>
                </div>
                <div class="cat-item">
                    <span class="cat-ico off"><i data-lucide="eye-off"></i></span>
                    <div><strong>Tidak tayang</strong><small>Produk disembunyikan</small></div>
                    <span class="cat-num">{{ $produkNonaktif }}</span>
                </div>

                <div class="card-actions">
                    <a href="{{ url('/admin/produk/tambah') }}" class="btn-solid btn-inline-icon" style="text-align:center; text-decoration:none;">
                        <i data-lucide="plus"></i> Tambah produk baru
                    </a>
                    <a href="{{ url('/admin/produk') }}" class="btn-outline btn-inline-icon" style="padding:12px">
                        <i data-lucide="pencil"></i> Kelola semua produk
                    </a>
                </div>
            </section>
        </div>

        <div class="admin-bottom">
            <div class="impact">
                <span class="ico"><i data-lucide="leaf"></i></span>
                <div>
                    <strong>Dampak penyelamatan terus bertumbuh</strong>
                    <small>Hari ini, {{ $kgDiselamatkan ?? 0 }} kg makanan berhasil diselamatkan dari potensi terbuang.</small>
                </div>
                <a href="{{ url('/admin/laporan') }}">Lihat laporan <i data-lucide="arrow-right"></i></a>
            </div>
            <div class="sync">
                <span class="ico"><i data-lucide="refresh-cw"></i></span>
                <div><strong>Sinkronisasi katalog</strong><small>Terhubung langsung ke database</small></div>
            </div>
        </div>
    </main>
</div>

<script src="https://unpkg.com/lucide@latest"></script>
<script>
    lucide.createIcons();

    const bar = document.getElementById('cat-progress-fill');
    if (bar) bar.style.width = bar.dataset.width + '%';

    document.getElementById('admin-search').addEventListener('input', function (e) {
        const q = e.target.value.trim().toLowerCase();
        document.querySelectorAll('#trx-table tbody tr').forEach(function (tr) {
            tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
        });
    });

    const sidebar = document.getElementById('admin-sidebar');
    const backdrop = document.getElementById('admin-backdrop');
    const menuBtn = document.getElementById('admin-menu-btn');

    function closeAdminDrawer() {
        if (sidebar) sidebar.classList.remove('is-open');
        if (backdrop) backdrop.classList.remove('is-open');
    }

    if (menuBtn && sidebar) {
        menuBtn.addEventListener('click', function () {
            sidebar.classList.toggle('is-open');
            if (backdrop) backdrop.classList.toggle('is-open');
        });
    }

    if (backdrop) {
        backdrop.addEventListener('click', closeAdminDrawer);
    }
</script>
</body>
</html>