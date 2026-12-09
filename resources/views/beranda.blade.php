@extends('layout')

@section('content')
<style>
    /* Custom Styling khusus Halaman Beranda FoodRescue */
    .fr-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 24px;
    }
    .fr-btn-green {
        background-color: #134E2B;
        color: #ffffff;
        padding: 10px 20px;
        border-radius: 999px;
        font-weight: 600;
        font-size: 14px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        transition: 0.2s;
    }
    .fr-btn-green:hover {
        background-color: #0e3b20;
        color: #ffffff;
    }
    .fr-btn-outline {
        border: 1.5px solid #134E2B;
        color: #134E2B;
        background: #ffffff;
        padding: 9px 18px;
        border-radius: 999px;
        font-weight: 600;
        font-size: 14px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
        transition: 0.2s;
    }
    .fr-btn-outline:hover {
        background: #f0fdf4;
    }

    /* Hero Banner */
    .hero-wrapper {
        margin-top: 20px;
        border-radius: 20px;
        overflow: hidden;
        position: relative;
        min-height: 440px;
        background: linear-gradient(90deg, #0D4224 0%, #14532D 45%, rgba(20, 83, 45, 0.2) 100%),
                    url('{{ asset("images/potongan-sayur.jpg") }}') center/cover no-repeat;
        display: flex;
        align-items: center;
        padding: 48px 56px;
        color: #ffffff;
    }
    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: rgba(255, 255, 255, 0.15);
        border: 1px solid rgba(255, 255, 255, 0.25);
        padding: 6px 14px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        margin-bottom: 18px;
    }
    .hero-badge svg.lucide {
        width: 14px;
        height: 14px;
        color: #86efac;
        flex-shrink: 0;
    }
    .hero-title {
        font-size: 42px;
        font-weight: 800;
        line-height: 1.2;
        margin-bottom: 16px;
        max-width: 540px;
    }
    .hero-title span {
        color: #FACC15;
    }
    .hero-desc {
        font-size: 15px;
        line-height: 1.6;
        color: #E2E8F0;
        max-width: 480px;
        margin-bottom: 28px;
    }
    .hero-actions {
        display: flex;
        gap: 14px;
        flex-wrap: wrap;
    }
    .btn-hero-white {
        background: #ffffff;
        color: #134E2B;
        padding: 12px 24px;
        border-radius: 999px;
        font-weight: 700;
        font-size: 14px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .btn-hero-white svg.lucide,
    .btn-hero-glass svg.lucide {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }
    .btn-hero-glass {
        background: rgba(255, 255, 255, 0.15);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.4);
        padding: 12px 24px;
        border-radius: 999px;
        font-weight: 600;
        font-size: 14px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    /* Stats Bar */
    .stats-card {
        background: #ffffff;
        border: 1px solid #E5E7EB;
        border-radius: 16px;
        padding: 28px 36px;
        margin-top: 28px;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.03);
    }
    .stat-item {
        display: flex;
        align-items: flex-start;
        gap: 16px;
    }
    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: #DCFCE7;
        color: #134E2B;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .stat-icon.is-orange {
        background: #FFF7ED;
        color: #EA580C;
    }
    .stat-icon svg.lucide {
        width: 23px;
        height: 23px;
        stroke-width: 2.1;
    }
    .stat-number {
        font-size: 24px;
        font-weight: 800;
        color: #111827;
        line-height: 1.2;
    }
    .stat-label {
        font-size: 13px;
        font-weight: 700;
        color: #374151;
        margin-top: 2px;
    }
    .stat-sub {
        font-size: 12px;
        color: #6B7280;
        margin-top: 4px;
        line-height: 1.4;
    }

    /* Pakan Tersedia Hari Ini */
    .section-header {
        margin-top: 56px;
        margin-bottom: 24px;
    }
    .section-eyebrow {
        font-size: 11px;
        font-weight: 700;
        color: #DC2626;
        letter-spacing: 0.6px;
        text-transform: uppercase;
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 6px;
    }
    .eyebrow-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #DC2626;
        display: inline-block;
    }
    .section-title {
        font-size: 26px;
        font-weight: 800;
        color: #111827;
    }
    .product-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 18px;
    }
    .product-card {
        background: #ffffff;
        border: 1px solid #E5E7EB;
        border-radius: 14px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .product-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.06);
    }
    .product-img-wrap {
        position: relative;
        height: 135px;
        background: #F3F4F6;
    }
    .product-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .product-time-badge {
        position: absolute;
        top: 8px;
        right: 8px;
        background: rgba(255, 255, 255, 0.92);
        color: #111827;
        font-size: 10px;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 6px;
    }
    .product-body {
        padding: 12px;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }
    .product-meta-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 6px;
        font-size: 10px;
        font-weight: 700;
        margin-bottom: 4px;
    }
    .cat-tag { color: #15803D; text-transform: uppercase; line-height: 1.3; }
    .stock-tag { color: #D97706; white-space: nowrap; flex-shrink: 0; }
    .product-name {
        font-size: 14px;
        font-weight: 700;
        color: #111827;
        margin-bottom: 2px;
    }
    .product-loc {
        font-size: 11px;
        color: #6B7280;
        margin-bottom: 10px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .product-loc svg.lucide {
        width: 12px;
        height: 12px;
        color: #15803D;
        flex-shrink: 0;
    }
    .product-price-row {
        margin-top: auto;
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        margin-bottom: 10px;
    }
    .product-price {
        font-size: 15px;
        font-weight: 800;
        color: #111827;
    }
    .product-old-price {
        font-size: 10px;
        color: #9CA3AF;
        text-decoration: line-through;
    }
    .btn-detail-card {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        width: 100%;
        background: #134E2B;
        color: #ffffff;
        font-size: 12px;
        font-weight: 600;
        padding: 7px 0;
        border-radius: 999px;
        text-decoration: none;
    }
    .btn-detail-card svg.lucide {
        width: 13px;
        height: 13px;
    }
    .empty-product-box {
        padding: 36px 20px;
        text-align: center;
        background: #F8FAFC;
        border: 1px solid #E5E7EB;
        border-radius: 14px;
        color: #6B7280;
        font-size: 14px;
    }

    /* Cara Kerja Food Rescue */
    .how-section {
        margin-top: 72px;
        text-align: center;
        scroll-margin-top: 90px;
    }
    .how-title {
        font-size: 30px;
        font-weight: 800;
        color: #111827;
    }
    .how-title span {
        color: #15803D;
    }
    .how-subtitle {
        font-size: 14px;
        color: #6B7280;
        max-width: 540px;
        margin: 10px auto 36px;
        line-height: 1.6;
    }
    .steps-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        text-align: left;
    }
    .step-card {
        border-radius: 18px;
        padding: 28px;
        position: relative;
        overflow: hidden;
        min-height: 225px;
        display: flex;
        flex-direction: column;
    }
    .step-num {
        position: absolute;
        top: 14px;
        right: 22px;
        font-size: 56px;
        font-weight: 800;
        opacity: 0.12;
        line-height: 1;
    }
    .step-icon-box {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 18px;
    }
    .step-icon-box svg.lucide {
        width: 18px;
        height: 18px;
        stroke-width: 2.1;
    }
    .step-label {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.6px;
        text-transform: uppercase;
        opacity: 0.8;
        margin-bottom: 4px;
    }
    .step-heading {
        font-size: 18px;
        font-weight: 800;
        margin-bottom: 10px;
    }
    .step-desc {
        font-size: 13px;
        line-height: 1.55;
        margin-bottom: 18px;
    }
    .step-pills {
        margin-top: auto;
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .step-pill {
        font-size: 11px;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .pill-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        display: inline-block;
    }
    .step-progress-line {
        flex: 1;
        height: 1.5px;
        background: #CBD5E1;
        min-width: 20px;
    }

    /* Warna Variasi 6 Kartu Langkah */
    .step-dark-green { background: #134E2B; color: #ffffff; }
    .step-dark-green .step-icon-box { background: rgba(255,255,255,0.15); color: #ffffff; }
    .step-white { background: #ffffff; color: #111827; border: 1px solid #E5E7EB; }
    .step-white .step-icon-box { background: #DCFCE7; color: #134E2B; }
    .step-yellow { background: #FACC15; color: #111827; }
    .step-yellow .step-icon-box { background: rgba(0,0,0,0.1); color: #111827; }
    .step-mint { background: #ECFDF5; color: #111827; border: 1px solid #D1FAE5; }
    .step-mint .step-icon-box { background: #ffffff; color: #134E2B; }
    .step-slate { background: #F8FAFC; color: #111827; border: 1px solid #E2E8F0; }
    .step-slate .step-icon-box { background: #DBEAFE; color: #1D4ED8; }

    /* Kotak QR Code di Langkah 05 sesuai Figma */
    .qr-card-corner {
        margin-top: auto;
        margin-left: auto;
        width: 56px;
        height: 56px;
        background: #ffffff;
        color: #111827;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.18);
    }
    .qr-card-corner svg.lucide {
        width: 34px;
        height: 34px;
        stroke-width: 2;
        color: #111827;
    }

    /* App Promo Banner */
    .app-banner {
        margin-top: 72px;
        background: #134E2B;
        border-radius: 24px;
        padding: 48px 56px;
        color: #ffffff;
        display: grid;
        grid-template-columns: 1.2fr 0.8fr;
        align-items: center;
        gap: 32px;
        overflow: hidden;
        scroll-margin-top: 90px;
    }
    .app-title {
        font-size: 34px;
        font-weight: 800;
        line-height: 1.25;
        margin: 14px 0;
    }
    .app-desc {
        font-size: 14px;
        color: #D1FAE5;
        line-height: 1.6;
        max-width: 440px;
        margin-bottom: 28px;
    }
    .store-buttons {
        display: flex;
        gap: 14px;
        flex-wrap: wrap;
    }
    .store-btn {
        background: #091E12;
        border: 1px solid rgba(255,255,255,0.2);
        color: #ffffff;
        padding: 10px 18px;
        border-radius: 10px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }
    .store-btn svg.lucide {
        width: 20px;
        height: 20px;
        color: #86efac;
        flex-shrink: 0;
    }
    .phone-mockup {
        width: 240px;
        height: 340px;
        background: #ffffff;
        border-radius: 32px;
        border: 8px solid #1F2937;
        margin: 0 auto -60px;
        padding: 16px;
        color: #111827;
        box-shadow: 0 20px 40px rgba(0,0,0,0.3);
    }
    .phone-status-bar {
        font-size: 10px;
        color: #374151;
        font-weight: 600;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }
    .phone-status-icons {
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .phone-status-icons svg.lucide {
        width: 12px;
        height: 12px;
    }
    .phone-loc-card {
        background: #F0FDF4;
        padding: 10px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 700;
        color: #134E2B;
    }
    .phone-loc-label {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        margin-bottom: 2px;
    }
    .phone-loc-label svg.lucide {
        width: 12px;
        height: 12px;
    }
    .phone-loc-city {
        font-size: 13px;
        color: #111827;
        display: block;
    }

    @media (max-width: 992px) {
        .product-grid { grid-template-columns: repeat(2, 1fr); }
        .stats-card, .steps-grid, .app-banner { grid-template-columns: 1fr; }
    }
</style>

<div class="fr-container">
    {{-- 1. HERO BANNER --}}
    <section class="hero-wrapper">
        <div>
            <div class="hero-badge">
                <i data-lucide="sprout"></i> DEKAT • TERJANGKAU • NOL LIMBAH
            </div>
            <h1 class="hero-title">
                Sisa Pangan Jadi Pakan,<br>
                <span>Hemat Biaya Ternak</span>
            </h1>
            <p class="hero-desc">
                Temukan sayur afkir, ampas tahu, roti tawar, dan bahan pakan lain dari pasar, toko, dan resto terdekat sebelum terbuang ke TPA. Murah, dan siap diambil hari ini.
            </p>
            <div class="hero-actions">
                <a href="{{ url('/katalog') }}" class="btn-hero-white">
                    Jelajahi Katalog <i data-lucide="arrow-right"></i>
                </a>
                <a href="#unduh-app" onclick="document.getElementById('unduh-app').scrollIntoView({ behavior: 'smooth' }); return false;" class="btn-hero-glass">
                    <i data-lucide="download"></i> Unduh APK
                </a>
            </div>
        </div>
    </section>

    {{-- 2. STATISTIK DAMPAK --}}
    <section class="stats-card">
        <div class="stat-item">
            <div class="stat-icon is-orange"><i data-lucide="carrot"></i></div>
            <div>
                <div class="stat-number">20 kg</div>
                <div class="stat-label">Sisa Pangan Diselamatkan</div>
                <div class="stat-sub">Stok layak pakan ternak terselamatkan di Bandar Lampung</div>
            </div>
        </div>
        <div class="stat-item">
            <div class="stat-icon"><i data-lucide="store"></i></div>
            <div>
                <div class="stat-number">20 Mitra</div>
                <div class="stat-label">Penyuplai Sisa Pangan</div>
                <div class="stat-sub">Pasar, warung, dan toko di sekitar Bandar Lampung</div>
            </div>
        </div>
        <div class="stat-item">
            <div class="stat-icon"><i data-lucide="bird"></i></div>
            <div>
                <div class="stat-number">15+</div>
                <div class="stat-label">Peternak Terbantu</div>
                <div class="stat-sub">Ayam, bebek, ikan, &amp; kambing hemat biaya pakan tiap hari</div>
            </div>
        </div>
    </section>

    {{-- 3. PAKAN TERSEDIA HARI INI --}}
    <section>
        <div class="section-header">
            <div class="section-eyebrow">
                <span class="eyebrow-dot"></span> STOK HARIAN PERLU SEGERA DIAMBIL
            </div>
            <h2 class="section-title">Pakan Tersedia Hari Ini</h2>
        </div>

        @php
            $daftarTampil = [];
            foreach (($produks ?? collect()) as $p) {
                $stokVal = (float) ($p->stok ?? 0);
                $daftarTampil[] = [
                    'nama' => $p->nama_produk,
                    'kategori' => $p->nama_kategori_lengkap,
                    'sisa' => 'Sisa ' . (rtrim(rtrim(number_format($stokVal, 1, ',', '.'), '0'), ',') ?: 0) . ' kg',
                    'lokasi' => $p->mitra->nama_toko ?? ($p->link_eksternal ?? 'Mitra FoodRescue'),
                    'harga' => 'Rp' . number_format($p->harga ?? 0, 0, ',', '.') . '/kg',
                    'lama' => (!empty($p->harga_normal) && $p->harga_normal > $p->harga)
                        ? 'Rp' . number_format($p->harga_normal, 0, ',', '.') . '/kg'
                        : '',
                    'batas' => $p->batas_pengambilan ? 'AMBIL S/D ' . substr($p->batas_pengambilan, 0, 5) : 'SIAP DIAMBIL',
                    'gambar' => $p->foto_utama_url,
                    'url' => url('/produk/' . $p->id_produk),
                ];
            }
        @endphp

        @if (count($daftarTampil) > 0)
            <div class="product-grid" id="home-featured-grid">
                @foreach ($daftarTampil as $item)
                    <div class="product-card">
                        <div class="product-img-wrap">
                            <img src="{{ $item['gambar'] }}" alt="{{ $item['nama'] }}" onerror="this.src='{{ asset('images/potongan-sayur.jpg') }}'">
                            <span class="product-time-badge">{{ $item['batas'] }}</span>
                        </div>
                        <div class="product-body">
                            <div class="product-meta-top">
                                <span class="cat-tag">{{ $item['kategori'] }}</span>
                                <span class="stock-tag">{{ $item['sisa'] }}</span>
                            </div>
                            <div class="product-name">{{ $item['nama'] }}</div>
                            <div class="product-loc">
                                <i data-lucide="map-pin"></i> {{ $item['lokasi'] }}
                            </div>
                            <div class="product-price-row">
                                <span class="product-price">{{ $item['harga'] }}</span>
                                @if (!empty($item['lama']))
                                    <span class="product-old-price">{{ $item['lama'] }}</span>
                                @endif
                            </div>
                            <a href="{{ $item['url'] }}" class="btn-detail-card">
                                Detail <i data-lucide="arrow-right"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-product-box">
                Belum ada stok pakan surplus aktif saat ini.
            </div>
        @endif
    </section>

    {{-- 4. CARA KERJA FOOD RESCUE --}}
    <section id="cara-kerja" class="how-section">
        <h2 class="how-title">Cara Kerja <span>Food Rescue</span></h2>
        <p class="how-subtitle">
            Langkah simpel menyelamatkan sisa pangan jadi pakan ternak, sambil menjaga lingkungan tetap bersih tanpa limbah.
        </p>

        <div class="steps-grid">
            {{-- Langkah 1 --}}
            <div class="step-card step-dark-green">
                <div class="step-num">01</div>
                <div class="step-icon-box"><i data-lucide="smartphone"></i></div>
                <div class="step-label">LANGKAH 1</div>
                <h3 class="step-heading">Unduh &amp; Daftar</h3>
                <p class="step-desc">Unduh aplikasi Food Rescue. Daftarkan sebagai Mitra Penyuplai sisa pangan atau Peternak Pembeli.</p>
                <div class="step-pills">
                    <span class="step-pill" style="background:#FACC15; color:#111827;">Mitra Penjual</span>
                    <span class="step-pill" style="background:rgba(255,255,255,0.15); color:#fff;">Peternak Pembeli</span>
                </div>
            </div>

            {{-- Langkah 2 --}}
            <div class="step-card step-white">
                <div class="step-num">02</div>
                <div class="step-icon-box"><i data-lucide="search"></i></div>
                <div class="step-label">LANGKAH 2</div>
                <h3 class="step-heading">Temukan Pakan Surplus</h3>
                <p class="step-desc">Cek stok sisa pangan harian di sekitar Bandar Lampung, lalu filter sesuai kategori pakan ternakmu.</p>
                <div class="step-pills">
                    <span class="step-pill" style="background:#F3F4F6; color:#374151;">Sayur &amp; Buah</span>
                    <span class="step-pill" style="background:#F3F4F6; color:#374151;">Roti</span>
                    <span class="step-pill" style="background:#F3F4F6; color:#374151;">Nasi</span>
                </div>
            </div>

            {{-- Langkah 3 --}}
            <div class="step-card step-yellow">
                <div class="step-num">03</div>
                <div class="step-icon-box"><i data-lucide="message-square"></i></div>
                <div class="step-label">LANGKAH 3</div>
                <h3 class="step-heading">Pesan Lewat Aplikasi</h3>
                <p class="step-desc">Diskusikan kondisi bahan pakan dengan penjual lewat fitur chat sebelum transaksi.</p>
                <div class="step-pills">
                    <span class="step-pill" style="background:#111827; color:#ffffff;">Chat Langsung</span>
                </div>
            </div>

            {{-- Langkah 4 --}}
            <div class="step-card step-mint">
                <div class="step-num">04</div>
                <div class="step-icon-box"><i data-lucide="shopping-cart"></i></div>
                <div class="step-label">LANGKAH 4</div>
                <h3 class="step-heading">Pesan &amp; Checkout</h3>
                <p class="step-desc">Pilih jumlah pakan dalam kg, lalu selesaikan transaksi dengan aman atau bayar di tempat.</p>
                <div class="step-pills">
                    <span class="step-pill" style="background:#ffffff; border:1px solid #D1FAE5; color:#15803D;">- 5 kg +</span>
                </div>
            </div>

            {{-- Langkah 5 --}}
            <div class="step-card step-dark-green">
                <div class="step-num">05</div>
                <div class="step-icon-box"><i data-lucide="qr-code"></i></div>
                <div class="step-label">LANGKAH 5</div>
                <h3 class="step-heading">Ambil dengan Kode QR</h3>
                <p class="step-desc">Datangi lokasi mitra sebelum batas waktu, tunjukkan kode QR pesananmu saat serah terima.</p>
                <div class="qr-card-corner">
                    <i data-lucide="qr-code"></i>
                </div>
            </div>

            {{-- Langkah 6 --}}
            <div class="step-card step-slate">
                <div class="step-num">06</div>
                <div class="step-icon-box"><i data-lucide="clock"></i></div>
                <div class="step-label">LANGKAH 6</div>
                <h3 class="step-heading">Pantau Riwayat Transaksi</h3>
                <p class="step-desc">Lihat daftar pesananmu mulai dari yang sedang diproses sampai yang sudah selesai diambil.</p>
                <div class="step-pills">
                    <span class="step-pill" style="background:#EFF6FF; color:#1D4ED8;">
                        <span class="pill-dot" style="background:#1D4ED8;"></span> Diproses
                    </span>
                    <span class="step-progress-line"></span>
                    <span class="step-pill" style="background:#F0FDF4; color:#15803D;">
                        <span class="pill-dot" style="background:#15803D;"></span> Selesai
                    </span>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. BANNER PROMO APLIKASI MOBILE --}}
    <section id="unduh-app" class="app-banner">
        <div>
            <div class="hero-badge">
                <i data-lucide="smartphone"></i> PESAN PAKAN LEWAT PONSEL
            </div>
            <h2 class="app-title">Makin Mudah Dapat Pakan Hemat Langsung dari Ponselmu</h2>
            <p class="app-desc">
                Temukan pakan surplus terdekat, pesan dalam hitungan kg, lalu ambil dengan kode QR.
            </p>
            <div class="store-buttons">
                <a href="#" class="store-btn">
                    <i data-lucide="play"></i>
                    <div>
                        <div style="font-size:9px; opacity:0.8;">TEMUKAN DI</div>
                        <div style="font-size:13px; font-weight:700;">Google Play</div>
                    </div>
                </a>
                <a href="#" class="store-btn">
                    <i data-lucide="download"></i>
                    <div>
                        <div style="font-size:9px; opacity:0.8;">UNDUH DI</div>
                        <div style="font-size:13px; font-weight:700;">App Store</div>
                    </div>
                </a>
            </div>
        </div>

        <div>
            <div class="phone-mockup">
                <div class="phone-status-bar">
                    <span>9:41</span>
                    <span class="phone-status-icons">
                        <i data-lucide="signal"></i>
                        <i data-lucide="wifi"></i>
                        <i data-lucide="battery-full"></i>
                    </span>
                </div>
                <div class="phone-loc-card">
                    <span class="phone-loc-label">
                        <i data-lucide="map-pin"></i> Lokasi Saat Ini
                    </span>
                    <span class="phone-loc-city">Bandar Lampung</span>
                </div>
            </div>
        </div>
    </section>
</div>

<script src="https://unpkg.com/lucide@latest"></script>
<script>
    lucide.createIcons();

    function limitHomeFeaturedTwoRows() {
        const grid = document.getElementById('home-featured-grid');
        if (!grid) return;

        const cards = Array.from(grid.querySelectorAll('.product-card'));
        if (!cards.length) return;

        const cols = getComputedStyle(grid).gridTemplateColumns.split(' ').filter(Boolean).length || 5;
        const maxItems = cols * 2;

        cards.forEach((card, index) => {
            card.style.display = index < maxItems ? '' : 'none';
        });
    }

    limitHomeFeaturedTwoRows();
    window.addEventListener('resize', limitHomeFeaturedTwoRows);
</script>
@endsection