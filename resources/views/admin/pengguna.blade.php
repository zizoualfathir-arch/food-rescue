<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pengguna - FoodRescue</title>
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

        .search-pengguna {
            width: 250px; display: inline-flex; align-items: center; gap: 8px;
        }
        .search-pengguna svg.lucide { width: 16px; height: 16px; color: #64748b; flex-shrink: 0; }

        .admin-date { display: inline-flex; align-items: center; gap: 7px; }
        .admin-date svg.lucide { width: 15px; height: 15px; color: #475569; flex-shrink: 0; }

        .alert-success-box {
            background: #dcfce7; border: 1px solid #86efac; color: #15803d;
            padding: 12px 16px; border-radius: 12px; font-size: 13px; font-weight: 600;
            margin-bottom: 18px; display: flex; align-items: center; gap: 8px;
        }
        .alert-success-box svg.lucide { width: 17px; height: 17px; flex-shrink: 0; }

        .stats-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 20px; }
        .stat-icon {
            display: inline-flex; align-items: center; justify-content: center;
        }
        .stat-icon svg.lucide { width: 19px; height: 19px; stroke-width: 2.2; }
        .stat-icon.ico-green { background: #dcfce7; color: #0b4f2c; }
        .stat-icon.ico-blue { background: #dbeafe; color: #1d4ed8; }
        .stat-icon.ico-amber { background: #fef3c7; color: #d97706; }
        .stat-sub-muted { font-size: 12px; color: #64748b; }

        .tab-bar { display: flex; gap: 18px; border-bottom: 1px solid #e2e8f0; margin: 18px 0; flex-wrap: wrap; }
        .tab-btn { background: transparent; border: none; border-bottom: 2.5px solid transparent; padding: 10px 4px; font-size: 13px; font-weight: 600; color: #64748b; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; text-decoration: none; }
        .tab-btn.active { color: #0b4f2c; border-bottom-color: #0b4f2c; }
        .tab-count { background: #f1f5f9; color: #475569; padding: 2px 8px; border-radius: 999px; font-size: 11px; }
        .tab-btn.active .tab-count { background: #fef3c7; color: #b45309; }

        .user-cell { display: flex; align-items: center; gap: 12px; }
        .user-badge-init { width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 12px; flex-shrink: 0; }
        .init-green { background: #dcfce7; color: #15803d; }
        .init-blue { background: #dbeafe; color: #1d4ed8; }

        .role-pill { padding: 4px 10px; border-radius: 999px; font-size: 11px; font-weight: 600; display: inline-block; }
        .role-penjual { background: #dcfce7; color: #15803d; }
        .role-pembeli { background: #dbeafe; color: #1d4ed8; }

        .th-center, .td-center { text-align: center; }
        .td-kontak { color: #475569; }
        .td-aktivitas { color: #64748b; }
        .td-empty { text-align: center; padding: 28px; color: #64748b; }

        .btn-del-row {
            background: transparent; border: none; color: #dc2626; cursor: pointer;
            padding: 6px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center;
        }
        .btn-del-row:hover { background: #fee2e2; }
        .btn-del-row svg.lucide { width: 16px; height: 16px; }

        @media (max-width: 960px) {
            .stats-4 { grid-template-columns: repeat(2, 1fr); }
            .search-pengguna { width: 100%; }
        }

        @media (max-width: 640px) {
            .stats-4 .stat-body { flex-direction: column; align-items: flex-start; gap: 4px; }
            .tab-bar { gap: 12px; }
        }
    </style>
</head>
<body class="admin-body">
@php
    $kpi = [
        ['label' => 'Total pengguna', 'value' => $totalPengguna ?? 0, 'sub' => 'Akun mobile & mitra', 'icon' => 'users', 'icoCls' => 'ico-green'],
        ['label' => 'Mitra / Penjual', 'value' => $totalMitra ?? 0, 'sub' => ($mitraAktif ?? 0) . ' mitra aktif', 'icon' => 'store', 'icoCls' => 'ico-green'],
        ['label' => 'Pembeli (User)', 'value' => $totalPembeli ?? 0, 'sub' => 'Pengguna aplikasi', 'icon' => 'shopping-bag', 'icoCls' => 'ico-blue'],
        ['label' => 'Pesanan menunggu', 'value' => $transaksiMenunggu ?? 0, 'sub' => 'Perlu diproses', 'icon' => 'box', 'icoCls' => 'ico-amber'],
    ];
    $activeRole = $roleFilter ?? 'semua';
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
            <a href="{{ url('/admin/dashboard') }}"><i data-lucide="layout-grid"></i> Ringkasan</a>
            <a href="{{ route('admin.produk.index') }}"><i data-lucide="box"></i> Manajemen Produk</a>
            <a href="{{ url('/admin/transaksi') }}">
                <i data-lucide="receipt"></i> Riwayat Transaksi
                @if (($transaksiMenunggu ?? 0) > 0)
                    <span class="nav-badge">{{ $transaksiMenunggu }}</span>
                @endif
            </a>
        </nav>

        <div class="admin-nav-label">PENGELOLAAN</div>
        <nav class="admin-nav">
            <a href="{{ url('/admin/laporan') }}"><i data-lucide="bar-chart-3"></i> Laporan &amp; Analitik</a>
            <a href="{{ url('/admin/pengguna') }}" class="active"><i data-lucide="users"></i> Kelola Pengguna</a>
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
                    <div class="admin-crumb">FoodRescue / Pengelolaan</div>
                    <h1 class="admin-title">Kelola Pengguna</h1>
                </div>
            </div>
            <div class="admin-top-actions">
                <form action="{{ url('/admin/pengguna') }}" method="GET" class="admin-search search-pengguna">
                    @if ($activeRole !== 'semua')
                        <input type="hidden" name="role" value="{{ $activeRole }}">
                    @endif
                    <i data-lucide="search"></i>
                    <input type="text" name="q" value="{{ $search ?? '' }}" placeholder="Cari nama, toko, atau email...">
                </form>
            </div>
        </div>

        <div class="admin-sub">
            <span>Data akun pembeli dan mitra penyedia langsung dari database aplikasi.</span>
            <span class="admin-date">
                <i data-lucide="calendar"></i> {{ now()->format('d M Y') }} <i data-lucide="chevron-down"></i>
            </span>
        </div>

        @if (session('success'))
            <div class="alert-success-box">
                <i data-lucide="check-circle-2"></i> {{ session('success') }}
            </div>
        @endif

        <div class="stats-4">
            @foreach ($kpi as $k)
                <div class="admin-card">
                    <div class="stat-top">
                        <span>{{ $k['label'] }}</span>
                        <span class="stat-icon {{ $k['icoCls'] }}"><i data-lucide="{{ $k['icon'] }}"></i></span>
                    </div>
                    <div class="stat-body">
                        <span class="stat-value">{{ $k['value'] }}</span>
                        <span class="stat-sub-muted">{{ $k['sub'] }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        <section class="admin-card">
            <div class="card-head">
                <div>
                    <h2>Daftar pengguna &amp; mitra</h2>
                    <p>Sinkron dengan tabel pengguna dan mitra di database.</p>
                </div>
            </div>

            <div class="tab-bar">
                <a href="{{ url('/admin/pengguna?role=semua') }}" class="tab-btn {{ $activeRole === 'semua' ? 'active' : '' }}">
                    Semua <span class="tab-count">{{ $totalPengguna ?? 0 }}</span>
                </a>
                <a href="{{ url('/admin/pengguna?role=mitra') }}" class="tab-btn {{ $activeRole === 'mitra' ? 'active' : '' }}">
                    Mitra / Penjual <span class="tab-count">{{ $totalMitra ?? 0 }}</span>
                </a>
                <a href="{{ url('/admin/pengguna?role=pembeli') }}" class="tab-btn {{ $activeRole === 'pembeli' ? 'active' : '' }}">
                    Pembeli <span class="tab-count">{{ $totalPembeli ?? 0 }}</span>
                </a>
            </div>

            <table class="trx-table">
                <thead>
                    <tr>
                        <th>PENGGUNA / MITRA</th>
                        <th>TIPE AKUN</th>
                        <th>KONTAK / EMAIL</th>
                        <th>AKTIVITAS</th>
                        <th>STATUS</th>
                        <th class="th-center">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($mitras as $m)
                        @php
                            $init = strtoupper(substr($m->nama_toko ?? 'MT', 0, 2));
                        @endphp
                        <tr>
                            <td>
                                <div class="user-cell">
                                    <span class="user-badge-init init-green">{{ $init }}</span>
                                    <div class="trx-name">
                                        <strong>{{ $m->nama_toko }}</strong>
                                        <small>{{ $m->alamat ?? 'Bandar Lampung' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td><span class="role-pill role-penjual">Mitra</span></td>
                            <td class="td-kontak">{{ $m->no_hp ?? '-' }}</td>
                            <td class="td-aktivitas">{{ $m->produks_count ?? 0 }} produk</td>
                            <td>
                                <span class="status {{ ($m->is_active ?? true) ? 'selesai' : 'menunggu' }}">
                                    {{ ($m->is_active ?? true) ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="td-center">
                                <form action="{{ route('admin.mitra.destroy', $m->id) }}" method="POST" onsubmit="return confirm('Hapus mitra {{ $m->nama_toko }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-del-row" title="Hapus mitra">
                                        <i data-lucide="trash-2"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach

                    @foreach ($users as $u)
                        @php
                            $init = strtoupper(substr($u->name ?? 'US', 0, 2));
                        @endphp
                        <tr>
                            <td>
                                <div class="user-cell">
                                    <span class="user-badge-init init-blue">{{ $init }}</span>
                                    <div class="trx-name">
                                        <strong>{{ $u->name }}</strong>
                                        <small>Bergabung {{ $u->created_at ? $u->created_at->format('d M Y') : '-' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td><span class="role-pill role-pembeli">Pembeli</span></td>
                            <td class="td-kontak">{{ $u->email }}</td>
                            <td class="td-aktivitas">{{ $u->transaksis_count ?? 0 }} transaksi</td>
                            <td><span class="status selesai">Aktif</span></td>
                            <td class="td-center">
                                <form action="{{ route('admin.pengguna.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Hapus akun {{ $u->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-del-row" title="Hapus pengguna">
                                        <i data-lucide="trash-2"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach

                    @if ($mitras->isEmpty() && $users->isEmpty())
                        <tr>
                            <td colspan="6" class="td-empty">
                                Belum ada data pengguna atau mitra di database.
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </section>
    </main>
</div>

<script src="https://unpkg.com/lucide@latest"></script>
<script>
    lucide.createIcons();

    const sidebar = document.getElementById('admin-sidebar');
    const backdrop = document.getElementById('admin-backdrop');
    const menuBtn = document.getElementById('admin-menu-btn');

    if (menuBtn && sidebar) {
        menuBtn.addEventListener('click', function () {
            sidebar.classList.toggle('is-open');
            if (backdrop) backdrop.classList.toggle('is-open');
        });
    }

    if (backdrop) {
        backdrop.addEventListener('click', function () {
            sidebar.classList.remove('is-open');
            backdrop.classList.remove('is-open');
        });
    }
</script>
</body>
</html>