<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - FoodRescue</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <style>
        .brand-link { text-decoration: none; color: inherit; }
        .brand-logo-img { width: 24px; height: 24px; object-fit: contain; }
        .logout-form { margin-top: 10px; }

        /* Penyesuaian ikon Lucide */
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

        .admin-topbar { margin-bottom: 20px; }
        .admin-date { display: inline-flex; align-items: center; gap: 7px; }
        .admin-date svg.lucide { width: 15px; height: 15px; color: #475569; flex-shrink: 0; }

        .btn-export-laporan {
            padding: 10px 16px; display: inline-flex; align-items: center; gap: 8px;
            width: auto; margin-top: 0; white-space: nowrap;
        }
        .btn-export-laporan svg.lucide { width: 16px; height: 16px; }

        .search-trx-box {
            width: 240px; display: inline-flex; align-items: center; gap: 8px;
        }
        .search-trx-box svg.lucide { width: 16px; height: 16px; color: #64748b; flex-shrink: 0; }

        .stats-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 20px; }
        .stat-body-col { flex-direction: column; align-items: flex-start; gap: 6px; margin-top: 8px; }
        .stat-value.is-warn { color: #d97706; }

        .tab-bar { display: flex; gap: 8px; margin: 16px 0; flex-wrap: wrap; }
        .tab-btn { background: transparent; border: none; padding: 7px 14px; border-radius: 8px; font-size: 13px; font-weight: 600; color: #64748b; cursor: pointer; }
        .tab-btn.active { background: #dcfce7; color: #15803d; }
        .status.batal { background: #fee2e2; color: #dc2626; }

        .td-mitra { color: #475569; }
        .td-more { color: #94a3b8; text-align: center; }
        .td-more svg.lucide { width: 18px; height: 18px; vertical-align: middle; }
        .td-empty { text-align: center; padding: 28px; color: #64748b; }

        .table-pager { display: flex; justify-content: space-between; align-items: center; margin-top: 18px; font-size: 13px; color: #64748b; flex-wrap: wrap; gap: 12px; }
        @media (max-width: 960px) {
            .stats-4 { grid-template-columns: repeat(2, 1fr); }
            .admin-top-actions { flex-wrap: wrap; }
            .search-trx-box { width: 100%; }
        }
    </style>
</head>
<body class="admin-body">
@php
    $kpi = [
        ['label' => 'Total transaksi hari ini', 'value' => $transaksiHariIni ?? 0, 'sub' => 'Pesanan masuk hari ini', 'warn' => false],
        ['label' => 'Nilai transaksi', 'value' => $nilaiTransaksiFormatted ?? 'Rp 0', 'sub' => 'Akumulasi non-batal', 'warn' => false],
        ['label' => 'Menunggu diproses', 'value' => $transaksiMenunggu ?? 0, 'sub' => 'Perlu tindak lanjut', 'warn' => true],
        ['label' => 'Pembatalan hari ini', 'value' => $pembatalanHariIni ?? 0, 'sub' => 'Pesanan dibatalkan', 'warn' => false],
    ];

    $statusMap = [
        'menunggu'     => ['label' => 'Menunggu', 'cls' => 'menunggu'],
        'siap_diambil' => ['label' => 'Siap diambil', 'cls' => 'siap'],
        'selesai'      => ['label' => 'Selesai', 'cls' => 'selesai'],
        'dibatalkan'   => ['label' => 'Dibatalkan', 'cls' => 'batal'],
    ];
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
            <a href="{{ url('/admin/produk') }}"><i data-lucide="box"></i> Manajemen Produk</a>
            <a href="{{ url('/admin/transaksi') }}" class="active">
                <i data-lucide="receipt"></i> Riwayat Transaksi
                @if (($transaksiMenunggu ?? 0) > 0)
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
                    <div class="admin-crumb">FoodRescue / Aktivitas</div>
                    <h1 class="admin-title">Riwayat transaksi</h1>
                </div>
            </div>
            <div class="admin-top-actions">
                <span class="admin-date">
                    <i data-lucide="calendar"></i> {{ now()->format('d M Y') }} <i data-lucide="chevron-down"></i>
                </span>
                <button type="button" onclick="window.print()" class="btn-solid btn-export-laporan">
                    <i data-lucide="download"></i> Ekspor laporan
                </button>
            </div>
        </div>

        <div class="stats-4">
            @foreach ($kpi as $k)
                <div class="admin-card">
                    <div class="stat-top"><span>{{ $k['label'] }}</span></div>
                    <div class="stat-body stat-body-col">
                        <span class="stat-value {{ $k['warn'] ? 'is-warn' : '' }}">{{ $k['value'] }}</span>
                        <span class="stat-trend">{{ $k['sub'] }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        <section class="admin-card">
            <div class="card-head">
                <div>
                    <h2>Semua transaksi</h2>
                    <p>Pantau status pembayaran dan pesanan dari aplikasi.</p>
                </div>
                <div style="width:100%; max-width:240px;">
                    <label class="admin-search search-trx-box">
                        <i data-lucide="search"></i>
                        <input type="text" id="search-trx" placeholder="Cari ID atau pelanggan">
                    </label>
                </div>
            </div>

            <div class="tab-bar">
                <button type="button" class="tab-btn active" onclick="filterTrx('semua', this)">Semua pesanan {{ $totalSemuaTransaksi ?? 0 }}</button>
                <button type="button" class="tab-btn" onclick="filterTrx('Menunggu', this)">Menunggu {{ $countMenunggu ?? 0 }}</button>
                <button type="button" class="tab-btn" onclick="filterTrx('Siap diambil', this)">Siap diambil {{ $countSiapDiambil ?? 0 }}</button>
                <button type="button" class="tab-btn" onclick="filterTrx('Selesai', this)">Selesai {{ $countSelesai ?? 0 }}</button>
                <button type="button" class="tab-btn" onclick="filterTrx('Dibatalkan', this)">Dibatalkan {{ $countDibatalkan ?? 0 }}</button>
            </div>

            <table class="trx-table" id="all-trx-table">
                <thead>
                    <tr>
                        <th>ID PESANAN</th>
                        <th>PELANGGAN &amp; PRODUK</th>
                        <th>MITRA TOKO</th>
                        <th>TOTAL</th>
                        <th>STATUS</th>
                        <th>WAKTU</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transaksis as $t)
                        @php
                            $rawStatus = strtolower((string) ($t->status ?? 'menunggu'));
                            $st = $statusMap[$rawStatus] ?? ['label' => ucfirst($rawStatus), 'cls' => 'menunggu'];
                            $namaPelanggan = $t->user->name ?? ($t->nama_pelanggan ?? 'Pengguna Mobile');
                            $namaProduk = $t->produk->nama_produk ?? ($t->nama_produk ?? 'Produk');
                            $mitraObj = isset($mitras) && $t->produk && isset($t->produk->mitra_id) ? $mitras->get($t->produk->mitra_id) : null;
                            $namaMitra = $mitraObj->nama_toko ?? ($t->produk->link_eksternal ?? 'Mitra FoodRescue');
                            $kodePesanan = $t->kode_transaksi ?? ('FR-' . str_pad($t->id, 5, '0', STR_PAD_LEFT));
                            $waktuTrx = $t->created_at ? $t->created_at->format('H:i') : '-';
                        @endphp
                        <tr data-status="{{ $st['label'] }}">
                            <td class="trx-id">{{ $kodePesanan }}</td>
                            <td class="trx-name"><strong>{{ $namaPelanggan }}</strong><small>{{ $namaProduk }}</small></td>
                            <td class="td-mitra">{{ $namaMitra }}</td>
                            <td><strong>Rp {{ number_format($t->total_harga ?? 0, 0, ',', '.') }}</strong></td>
                            <td><span class="status {{ $st['cls'] }}">{{ $st['label'] }}</span></td>
                            <td class="trx-time">{{ $waktuTrx }}</td>
                            <td class="td-more"><i data-lucide="more-horizontal"></i></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="td-empty">
                                Belum ada data transaksi di database.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="table-pager">
                <span>
                    Menampilkan {{ $transaksis->firstItem() ?? 0 }}–{{ $transaksis->lastItem() ?? 0 }} dari {{ $transaksis->total() }} transaksi
                </span>
                <div>
                    {{ $transaksis->links() }}
                </div>
            </div>
        </section>
    </main>
</div>

<script src="https://unpkg.com/lucide@latest"></script>
<script>
    lucide.createIcons();

    function filterTrx(status, btn) {
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        document.querySelectorAll('#all-trx-table tbody tr').forEach(tr => {
            if (!tr.dataset.status) return;
            tr.style.display = (status === 'semua' || tr.dataset.status === status) ? '' : 'none';
        });
    }
    document.getElementById('search-trx').addEventListener('input', function (e) {
        const q = e.target.value.trim().toLowerCase();
        document.querySelectorAll('#all-trx-table tbody tr').forEach(tr => {
            tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
        });
    });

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