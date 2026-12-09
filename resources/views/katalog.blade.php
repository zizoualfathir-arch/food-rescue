@extends('layout')

@section('title', 'Katalog Pakan Surplus - FoodRescue')

@section('content')
@php
    $products = [];
    foreach (($produks ?? collect()) as $p) {
        $stokVal = (float) ($p->stok ?? 0);
        $hargaAngka = (int) ($p->harga ?? 0);
        $hargaNormalAngka = (int) ($p->harga_normal ?? 0);

        $rawJam = $p->batas_pengambilan
            ?? ($p->mulai_pengambilan
            ?? ($p->jam_batas
            ?? ($p->jam_ambil
            ?? '')));

        $jamStr = '';
        if (is_string($rawJam) && trim($rawJam) !== '') {
            if (preg_match('/(\d{1,2})[:.](\d{2})/', trim($rawJam), $m)) {
                $jamStr = sprintf('%02d:%02d', (int) $m[1], (int) $m[2]);
            }
        }

        $rawWaktu = strtolower(trim((string) (
            $p->waktu_ambil
            ?? ($p->waktu_pengambilan
            ?? ($p->sesi_ambil
            ?? ($p->sesi
            ?? ($p->waktu ?? ''))))
        )));

        if (str_contains($rawWaktu, 'pagi') || str_contains($rawWaktu, 'morning')) {
            $waktuKategori = 'Pagi';
        } elseif (str_contains($rawWaktu, 'siang') || str_contains($rawWaktu, 'afternoon')) {
            $waktuKategori = 'Siang';
        } elseif (str_contains($rawWaktu, 'sore') || str_contains($rawWaktu, 'malam') || str_contains($rawWaktu, 'evening')) {
            $waktuKategori = 'Sore';
        } elseif ($jamStr !== '') {
            $jamNum = (int) substr($jamStr, 0, 2);
            if ($jamNum < 11) {
                $waktuKategori = 'Pagi';
            } elseif ($jamNum < 15) {
                $waktuKategori = 'Siang';
            } else {
                $waktuKategori = 'Sore';
            }
        } else {
            $waktuKategori = 'Siang';
        }

        $mitraObj = $p->mitra ?? null;
        $lokasiNama = $mitraObj->nama_toko
            ?? ($p->nama_toko
            ?? ($p->lokasi
            ?? ($p->link_eksternal ?? 'Mitra FoodRescue')));

        $rawJarak = $p->jarak_km
            ?? ($p->jarak
            ?? ($mitraObj->jarak_km
            ?? ($mitraObj->jarak ?? null)));

        if (is_numeric($rawJarak)) {
            $jarakKm = (float) $rawJarak;
        } elseif (is_string($rawJarak) && preg_match('/(\d+(?:[.,]\d+)?)/', $rawJarak, $jm)) {
            $jarakKm = (float) str_replace(',', '.', $jm[1]);
        } elseif (preg_match('/(\d+(?:[.,]\d+)?)\s*km/i', (string) $lokasiNama, $lm)) {
            $jarakKm = (float) str_replace(',', '.', $lm[1]);
        } else {
            $jarakKm = 5.0;
        }

        $products[] = [
            'id' => $p->id_produk ?? $p->id ?? null,
            'nama' => $p->nama_produk ?? 'Produk Pakan',
            'kategori' => $p->nama_kategori_lengkap ?? ($p->kategori->nama_kategori ?? 'Campuran'),
            'sisa' => 'Sisa ' . (rtrim(rtrim(number_format($stokVal, 1, ',', '.'), '0'), ',') ?: 0) . ' kg',
            'lokasi' => $lokasiNama,
            'jarak_km' => $jarakKm,
            'harga' => 'Rp' . number_format($hargaAngka, 0, ',', '.'),
            'harga_angka' => $hargaAngka,
            'harga_coret' => ($hargaNormalAngka > $hargaAngka)
                ? 'Rp' . number_format($hargaNormalAngka, 0, ',', '.')
                : '',
            'satuan' => '/kg',
            'waktu_ambil' => $waktuKategori,
            'batas' => $jamStr !== '' ? 'Ambil s/d ' . $jamStr : ('Siap Diambil (' . $waktuKategori . ')'),
            'gambar' => $p->foto_utama_url ?? asset('images/logo-foodrescue.png'),
            'url' => url('/produk/' . ($p->id_produk ?? $p->id ?? 1)),
        ];
    }
@endphp

<style>
    .fr-katalog-page,
    .fr-katalog-page * {
        box-sizing: border-box;
        pointer-events: auto;
    }

    .fr-katalog-page {
        background: #f8fafc;
        padding: 28px 0 56px;
        min-height: 75vh;
        position: relative;
        z-index: 1;
    }

    .fr-container {
        max-width: 1240px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .fr-breadcrumb {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        color: #64748b;
        margin-bottom: 14px;
    }

    .fr-breadcrumb a {
        color: #475569;
        text-decoration: none;
        font-weight: 500;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .fr-breadcrumb a:hover {
        color: #134e2b;
    }

    .fr-breadcrumb svg.lucide {
        width: 14px;
        height: 14px;
        flex-shrink: 0;
    }

    .fr-breadcrumb .fr-current {
        color: #134e2b;
        font-weight: 700;
    }

    .fr-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 18px;
        flex-wrap: wrap;
    }

    .fr-title {
        margin: 0 0 4px;
        font-size: 32px;
        font-weight: 800;
        color: #0f172a;
        letter-spacing: -0.02em;
    }

    .fr-subtitle {
        margin: 0;
        font-size: 14px;
        color: #64748b;
    }

    .fr-sort-box {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 8px 12px;
        font-size: 13px;
        color: #475569;
    }

    .fr-sort-label {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .fr-sort-label svg.lucide {
        width: 15px;
        height: 15px;
        color: #64748b;
        flex-shrink: 0;
    }

    .fr-sort-select {
        border: none;
        background: transparent;
        font-family: inherit;
        font-size: 13px;
        font-weight: 600;
        color: #0f172a;
        cursor: pointer;
        outline: none;
    }

    .fr-active-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 11px 16px;
        margin-bottom: 20px;
        min-height: 44px;
    }

    .fr-active-tags {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .fr-filter-label {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.05em;
        color: #64748b;
    }

    .fr-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #ecfdf5;
        color: #134e2b;
        border: 1px solid #a7f3d0;
        border-radius: 999px;
        padding: 4px 10px;
        font-size: 12px;
        font-weight: 600;
    }

    .fr-chip button {
        border: none;
        background: transparent;
        color: #134e2b;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0 2px;
        cursor: pointer;
    }

    .fr-chip button svg.lucide {
        width: 13px;
        height: 13px;
        stroke-width: 2.4;
    }

    .fr-clear-btn {
        border: none;
        background: transparent;
        color: #dc2626;
        font-family: inherit;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        padding: 4px 8px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .fr-clear-btn svg.lucide {
        width: 14px;
        height: 14px;
    }

    .fr-clear-btn:hover {
        background: #fef2f2;
    }

    .fr-layout {
        display: grid;
        grid-template-columns: 270px minmax(0, 1fr);
        gap: 22px;
        align-items: start;
    }

    .fr-sidebar {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 18px;
        position: relative;
        z-index: 2;
    }

    .fr-sidebar-head {
        padding-bottom: 14px;
        border-bottom: 1px solid #f1f5f9;
        margin-bottom: 12px;
    }

    .fr-sidebar-head h3 {
        margin: 0 0 4px;
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
    }

    .fr-sidebar-head p {
        margin: 0;
        font-size: 12px;
        color: #64748b;
        line-height: 1.45;
    }

    .fr-group {
        padding: 14px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .fr-group:last-of-type {
        border-bottom: none;
    }

    .fr-group-title {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 13px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 10px;
    }

    .fr-group-label {
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }

    .fr-group-label svg.lucide {
        width: 15px;
        height: 15px;
        color: #134e2b;
        flex-shrink: 0;
    }

    .fr-badge-count {
        background: #dcfce7;
        color: #15803d;
        font-size: 11px;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 999px;
    }

    .fr-helper {
        margin: -4px 0 10px;
        font-size: 11.5px;
        color: #64748b;
        line-height: 1.4;
    }

    .fr-grid-2 {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 8px;
    }

    .fr-grid-3 {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 7px;
    }

    .fr-grid-4 {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 6px;
    }

    .fr-pill {
        appearance: none;
        -webkit-appearance: none;
        background: #ffffff;
        color: #334155;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 8px 6px;
        font-family: inherit;
        font-size: 11.5px;
        font-weight: 600;
        line-height: 1.25;
        text-align: center;
        cursor: pointer;
        transition: all 0.15s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
    }

    .fr-pill svg.lucide {
        width: 12px;
        height: 12px;
        stroke-width: 2.5;
        flex-shrink: 0;
    }

    .fr-pill:hover {
        border-color: #134e2b;
        color: #134e2b;
        background: #f0fdf4;
    }

    .fr-pill.is-active {
        background: #134e2b;
        color: #ffffff;
        border-color: #134e2b;
    }

    .fr-apply-btn {
        width: 100%;
        margin-top: 12px;
        padding: 10px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        background: #ffffff;
        color: #1e293b;
        font-family: inherit;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .fr-apply-btn svg.lucide {
        width: 15px;
        height: 15px;
        color: #475569;
        flex-shrink: 0;
    }

    .fr-apply-btn:hover {
        border-color: #134e2b;
        color: #134e2b;
        background: #f0fdf4;
    }

    .fr-main {
        min-width: 0;
        position: relative;
        z-index: 2;
    }

    .fr-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
    }

    .fr-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .fr-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
    }

    .fr-thumb {
        position: relative;
        height: 132px;
        background: #f1f5f9;
        overflow: hidden;
    }

    .fr-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .fr-time-badge {
        position: absolute;
        top: 8px;
        right: 8px;
        background: rgba(255, 255, 255, 0.94);
        color: #1e293b;
        font-size: 10.5px;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 999px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
    }

    .fr-body {
        padding: 12px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .fr-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
        font-size: 11px;
        margin-bottom: 6px;
    }

    .fr-cat {
        color: #15803d;
        font-weight: 700;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .fr-stock {
        color: #d97706;
        font-weight: 600;
        white-space: nowrap;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .fr-stock-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #d97706;
        display: inline-block;
    }

    .fr-card-title {
        margin: 0 0 3px;
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.3;
    }

    .fr-vendor {
        margin: 0 0 10px;
        font-size: 11.5px;
        color: #64748b;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .fr-vendor svg.lucide {
        width: 12px;
        height: 12px;
        color: #64748b;
        flex-shrink: 0;
    }

    .fr-price-row {
        display: flex;
        align-items: baseline;
        gap: 4px;
        flex-wrap: wrap;
        margin-top: auto;
        margin-bottom: 10px;
    }

    .fr-price {
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
    }

    .fr-unit {
        font-size: 11.5px;
        font-weight: 600;
        color: #475569;
    }

    .fr-old-price {
        font-size: 11px;
        color: #94a3b8;
        text-decoration: line-through;
        margin-left: 2px;
    }

    .fr-detail-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        width: 100%;
        padding: 8px 10px;
        border-radius: 999px;
        background: #134e2b;
        color: #ffffff;
        font-size: 12.5px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: background 0.15s ease;
    }

    .fr-detail-btn svg.lucide {
        width: 14px;
        height: 14px;
    }

    .fr-detail-btn:hover {
        background: #0e3a20;
    }

    .fr-empty {
        text-align: center;
        padding: 44px 16px;
        color: #64748b;
        font-size: 14px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-top: 12px;
    }

    .fr-pagination {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 24px;
        font-size: 12.5px;
        color: #64748b;
        flex-wrap: wrap;
    }

    .fr-page-btns {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .fr-page-btn {
        min-width: 32px;
        height: 32px;
        padding: 0 8px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155;
        font-family: inherit;
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .fr-page-btn svg.lucide {
        width: 14px;
        height: 14px;
    }

    .fr-page-btn:hover:not(:disabled) {
        border-color: #134e2b;
        color: #134e2b;
    }

    .fr-page-btn.is-active {
        background: #134e2b;
        color: #ffffff;
        border-color: #134e2b;
    }

    .fr-page-btn:disabled {
        opacity: 0.45;
        cursor: not-allowed;
    }

    @media (max-width: 1100px) {
        .fr-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 900px) {
        .fr-layout {
            grid-template-columns: 1fr;
        }
        .fr-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 540px) {
        .fr-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<section class="fr-katalog-page">
    <div class="fr-container">

        <!-- Breadcrumb -->
        <div class="fr-breadcrumb">
            <a href="{{ url('/') }}"><i data-lucide="home"></i> Beranda</a>
            <i data-lucide="chevron-right"></i>
            <span class="fr-current">Katalog Pakan</span>
        </div>

        <!-- Header & Urutkan -->
        <div class="fr-header">
            <div>
                <h1 class="fr-title">Katalog Pakan Surplus</h1>
                <p class="fr-subtitle">
                    Menampilkan <strong id="fr-shown-count">{{ count($products) }}</strong> dari
                    <strong>{{ count($products) }}</strong> produk pakan ternak
                </p>
            </div>
            <div class="fr-sort-box">
                <span class="fr-sort-label"><i data-lucide="arrow-up-down"></i> Urutkan:</span>
                <select class="fr-sort-select" id="fr-sort-select">
                    <option value="newest">Terbaru Diunggah</option>
                    <option value="oldest">Terlama Diunggah</option>
                </select>
            </div>
        </div>

        <!-- Filter Aktif Bar -->
        <div class="fr-active-bar" id="fr-active-bar">
            <div class="fr-active-tags">
                <span class="fr-filter-label">FILTER AKTIF:</span>
                <span id="fr-filter-chips" style="display:contents;"></span>
            </div>
            <button type="button" class="fr-clear-btn" id="fr-clear-filter-btn" style="display:none;">
                <i data-lucide="trash-2"></i> Hapus Semua Filter
            </button>
        </div>

        <!-- Layout Grid: Sidebar Kiri + Produk Kanan -->
        <div class="fr-layout">

            <!-- SIDEBAR FILTER -->
            <aside class="fr-sidebar">
                <div class="fr-sidebar-head">
                    <div>
                        <h3>Filter Pakan &amp; Radius</h3>
                        <p>Sesuaikan pencarian dengan kebutuhan ternak Anda</p>
                    </div>
                </div>

                <!-- Kategori Pakan -->
                <div class="fr-group">
                    <div class="fr-group-title">
                        <span class="fr-group-label"><i data-lucide="layout-grid"></i> Kategori Pakan</span>
                        <span class="fr-badge-count" id="fr-cat-badge" style="display:none;">0 Dipilih</span>
                    </div>
                    <div class="fr-grid-2" id="fr-cat-pills">
                        <button type="button" class="fr-pill" data-cat="Ampas">Ampas</button>
                        <button type="button" class="fr-pill" data-cat="Sayur &amp; Buah">Sayur &amp; Buah</button>
                        <button type="button" class="fr-pill" data-cat="Nasi &amp; Dapur">Nasi &amp; Dapur</button>
                        <button type="button" class="fr-pill" data-cat="Campuran">Campuran</button>
                        <button type="button" class="fr-pill" data-cat="Roti Kering">Roti Kering</button>
                    </div>
                </div>

                <!-- Radius Jarak -->
                <div class="fr-group">
                    <div class="fr-group-title">
                        <span class="fr-group-label"><i data-lucide="locate-fixed"></i> Radius Jarak Maksimal</span>
                    </div>
                    <p class="fr-helper">Pilih radius dari lokasi Anda (Bandar Lampung)</p>
                    <div class="fr-grid-3" id="fr-radius-pills">
                        <button type="button" class="fr-pill" data-radius="lt3" data-label="&lt; 3km">&lt; 3km</button>
                        <button type="button" class="fr-pill" data-radius="5" data-label="5km">5km</button>
                        <button type="button" class="fr-pill" data-radius="10" data-label="10km">10km</button>
                        <button type="button" class="fr-pill" data-radius="15" data-label="15km">15km</button>
                        <button type="button" class="fr-pill" data-radius="gt20" data-label="&gt; 20km">&gt; 20km</button>
                    </div>
                </div>

                <!-- Tipe Biaya -->
                <div class="fr-group">
                    <div class="fr-group-title">
                        <span class="fr-group-label"><i data-lucide="tag"></i> Tipe Biaya / Status Pakan</span>
                    </div>
                    <div class="fr-grid-3" id="fr-biaya-pills">
                        <button type="button" class="fr-pill is-active" data-biaya="Semua">Semua</button>
                        <button type="button" class="fr-pill" data-biaya="Murah">Murah</button>
                        <button type="button" class="fr-pill" data-biaya="Donasi Gratis">Donasi Gratis</button>
                    </div>
                </div>

                <!-- Waktu Siap Ambil -->
                <div class="fr-group">
                    <div class="fr-group-title">
                        <span class="fr-group-label"><i data-lucide="clock"></i> Waktu Siap Ambil</span>
                    </div>
                    <div class="fr-grid-4" id="fr-waktu-pills">
                        <button type="button" class="fr-pill is-active" data-waktu="Semua">Semua</button>
                        <button type="button" class="fr-pill" data-waktu="Pagi">Pagi</button>
                        <button type="button" class="fr-pill" data-waktu="Siang">Siang</button>
                        <button type="button" class="fr-pill" data-waktu="Sore">Sore</button>
                    </div>
                </div>

                <button type="button" class="fr-apply-btn" id="fr-apply-btn">
                    <i data-lucide="sliders-horizontal"></i>
                    <span>Terapkan Filter</span>
                </button>
            </aside>

            <!-- GRID KARTU PRODUK -->
            <div class="fr-main" id="fr-main-area">
                <div class="fr-grid" id="fr-product-grid" data-products="{{ json_encode($products) }}">
                    @foreach ($products as $product)
                        <article class="fr-card" data-index="{{ $loop->index }}">
                            <div class="fr-thumb">
                                <img
                                    src="{{ $product['gambar'] }}"
                                    alt="{{ $product['nama'] }}"
                                    onerror="this.onerror=null;this.src='https://placehold.co/400x300/e2e8f0/475569?text={{ urlencode($product['nama']) }}';"
                                >
                                <span class="fr-time-badge">{{ $product['batas'] }}</span>
                            </div>

                            <div class="fr-body">
                                <div class="fr-meta">
                                    <span class="fr-cat">{{ $product['kategori'] }}</span>
                                    <span class="fr-stock"><span class="fr-stock-dot"></span> {{ $product['sisa'] }}</span>
                                </div>

                                <h3 class="fr-card-title">{{ $product['nama'] }}</h3>
                                <p class="fr-vendor"><i data-lucide="store"></i> {{ $product['lokasi'] }}</p>

                                <div class="fr-price-row">
                                    <span class="fr-price">{{ $product['harga'] }}</span>
                                    @if ($product['satuan'])
                                        <span class="fr-unit">{{ $product['satuan'] }}</span>
                                    @endif
                                    @if ($product['harga_coret'])
                                        <span class="fr-old-price">{{ $product['harga_coret'] }}</span>
                                    @endif
                                </div>

                                <a href="{{ $product['url'] }}" class="fr-detail-btn">
                                    Detail <i data-lucide="arrow-right"></i>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="fr-empty" id="fr-empty-state" style="display:none;">
                    Tidak ada produk yang cocok dengan filter atau pencarian Anda.
                </div>

                <div class="fr-pagination" id="fr-pagination">
                    <p id="fr-page-info" style="margin:0;">Menampilkan halaman <strong>1</strong> dari <strong>1</strong></p>
                    <div class="fr-page-btns" id="fr-page-btns">
                        <button type="button" class="fr-page-btn" id="fr-prev-page" disabled>
                            <i data-lucide="chevron-left"></i>
                        </button>
                        <button type="button" class="fr-page-btn is-active" data-page="1">1</button>
                        <button type="button" class="fr-page-btn" id="fr-next-page" disabled>
                            <i data-lucide="chevron-right"></i>
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

@push('scripts')
    <script src="{{ asset('js/katalog.js') }}"></script>
@endpush
@endsection