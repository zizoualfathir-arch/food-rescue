<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Detail Produk - FoodRescue</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <style>
        .is-hidden { display: none !important; }
        .is-block { display: block; }
        .is-flex { display: flex; }
        .is-grid { display: grid; }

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

        .admin-topbar { display: flex; align-items: center; justify-content: space-between; gap: 16px; margin-bottom: 20px; }
        .btn-back-produk {
            display: inline-flex; align-items: center; gap: 8px; padding: 9px 16px;
            background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px;
            color: #334155 !important; font-size: 13px; font-weight: 500; text-decoration: none !important;
        }
        .btn-back-produk:hover { background: #f8fafc; }
        .btn-back-produk svg.lucide { width: 16px; height: 16px; }

        .form-layout-grid { display: grid; grid-template-columns: 1.55fr 0.85fr; gap: 20px; align-items: start; }
        .left-form-card {
            background: #ffffff; border: 1px solid #edf2f7; border-radius: 16px; padding: 24px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
        }
        .form-sec-title { font-size: 15.5px; font-weight: 700; color: #0f172a; margin: 0 0 3px; }
        .form-sec-sub { font-size: 12px; color: #64748b; margin: 0 0 18px; }
        .sec-divider { border: none; border-top: 1px solid #f1f5f9; margin: 24px 0; }

        .f-group { margin-bottom: 16px; }
        .f-group.no-mb { margin-bottom: 0; }
        .f-label { display: block; font-size: 12.5px; font-weight: 600; color: #1e293b; margin-bottom: 6px; }
        .f-label .req { color: #ef4444; }
        .f-label .opt { color: #94a3b8; font-weight: 400; }

        .f-input, .f-textarea {
            width: 100%; padding: 10px 14px; border: 1px solid #e2e8f0; border-radius: 10px;
            background: #ffffff; font-family: inherit; font-size: 13px; color: #0f172a; outline: none; box-sizing: border-box;
        }
        .f-input:focus, .f-textarea:focus { border-color: #0b4f2c; }
        .f-textarea { min-height: 105px; resize: vertical; line-height: 1.5; }
        .f-help { font-size: 11.5px; color: #94a3b8; margin-top: 6px; }

        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 14px; }

        .multi-kat-wrap { position: relative; }
        .multi-kat-trigger {
            width: 100%; min-height: 40px; padding: 7px 34px 7px 12px;
            border: 1px solid #e2e8f0; border-radius: 10px; background: #ffffff;
            display: flex; align-items: center; flex-wrap: wrap; gap: 6px;
            cursor: pointer; font-size: 13px; color: #0f172a; box-sizing: border-box; position: relative;
        }
        .multi-kat-trigger:hover { border-color: #cbd5e1; }
        .multi-kat-trigger.open { border-color: #0b4f2c; }
        .multi-kat-arrow {
            position: absolute; right: 12px; top: 50%; transform: translateY(-50%);
            color: #64748b; pointer-events: none; display: inline-flex; align-items: center;
        }
        .multi-kat-arrow svg.lucide { width: 15px; height: 15px; }
        .kat-placeholder { color: #94a3b8; font-size: 13px; }
        .kat-chip {
            background: #dcfce7; color: #14532d; font-size: 11.5px; font-weight: 600;
            padding: 2px 8px; border-radius: 999px; display: inline-flex; align-items: center; gap: 4px;
        }
        .multi-kat-menu {
            position: absolute; left: 0; right: 0; top: calc(100% + 6px);
            background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08); padding: 6px;
            z-index: 40; display: none; max-height: 220px; overflow-y: auto;
        }
        .multi-kat-menu.show { display: block; }
        .multi-kat-option {
            display: flex; align-items: center; gap: 9px; padding: 8px 10px;
            border-radius: 8px; cursor: pointer; font-size: 13px; color: #1e293b; user-select: none;
        }
        .multi-kat-option:hover { background: #f8fafc; }
        .multi-kat-option input[type="checkbox"] { accent-color: #0b4f2c; width: 15px; height: 15px; cursor: pointer; }

        .affix-box {
            display: flex; align-items: center; border: 1px solid #e2e8f0; border-radius: 10px;
            background: #ffffff; padding: 0 12px; height: 40px;
        }
        .affix-box:focus-within { border-color: #0b4f2c; }
        .affix-prefix { font-size: 12.5px; font-weight: 500; color: #64748b; margin-right: 8px; }
        .affix-suffix { font-size: 12.5px; font-weight: 500; color: #64748b; margin-left: 8px; }
        .affix-box input { width: 100%; border: none; outline: none; background: transparent; font-family: inherit; font-size: 13px; color: #0f172a; padding: 0; }

        .right-col-stack { display: flex; flex-direction: column; gap: 16px; }
        .side-card {
            background: #ffffff; border: 1px solid #edf2f7; border-radius: 16px; padding: 18px 20px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
        }
        .side-card-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; }
        .side-card-head h3 { font-size: 14.5px; font-weight: 700; color: #0f172a; margin: 0; }
        .side-card-head span { font-size: 12px; color: #94a3b8; font-weight: 500; display: inline-flex; align-items: center; }
        .side-card-head span svg.lucide { width: 16px; height: 16px; }

        .photo-preview-box {
            width: 100%; height: 155px; border-radius: 12px; overflow: hidden;
            background: #f8fafc; border: 1.5px dashed #cbd5e1; margin-bottom: 10px;
            display: flex; align-items: center; justify-content: center;
        }
        .photo-preview-box.has-img { border-style: solid; border-color: #e2e8f0; }
        .photo-preview-box img { width: 100%; height: 100%; object-fit: cover; }
        .photo-empty-state {
            text-align: center; color: #94a3b8; font-size: 12px; padding: 16px;
            display: flex; flex-direction: column; align-items: center; gap: 8px;
        }
        .photo-empty-state svg.lucide { width: 28px; height: 28px; color: #94a3b8; }

        .thumb-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 8px; margin-bottom: 12px; }
        .thumb-item {
            position: relative; aspect-ratio: 1 / 1; border-radius: 8px; overflow: hidden;
            border: 2px solid #e2e8f0; cursor: pointer; background: #f8fafc;
        }
        .thumb-item.active { border-color: #0b4f2c; }
        .thumb-item img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .thumb-remove {
            position: absolute; top: 2px; right: 2px; width: 18px; height: 18px;
            border-radius: 999px; border: none; background: rgba(15, 23, 42, 0.72);
            color: #ffffff; cursor: pointer;
            display: flex; align-items: center; justify-content: center; padding: 0;
        }
        .thumb-remove svg.lucide { width: 11px; height: 11px; }
        .thumb-remove:hover { background: #dc2626; }

        .btn-upload-outline {
            width: 100%; height: 38px; border: 1px solid #e2e8f0; border-radius: 10px;
            background: #ffffff; color: #1e293b; font-family: inherit; font-size: 12.5px; font-weight: 600;
            cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 7px;
        }
        .btn-upload-outline:hover { background: #f8fafc; }
        .btn-upload-outline svg.lucide { width: 15px; height: 15px; }

        .catalog-preview-inner { border: 1px solid #e2e8f0; border-radius: 12px; padding: 10px; background: #ffffff; }
        .catalog-preview-media {
            width: 100%; height: 112px; border-radius: 8px; background: #f1f5f9;
            margin-bottom: 10px; overflow: hidden; display: flex; align-items: center; justify-content: center;
            color: #94a3b8; font-size: 11.5px;
        }
        .catalog-preview-media img { width: 100%; height: 100%; object-fit: cover; }
        .catalog-preview-title { font-size: 13.5px; font-weight: 700; color: #0f172a; margin-bottom: 2px; }
        .catalog-preview-shop { font-size: 11.5px; color: #64748b; margin-bottom: 8px; }
        .catalog-preview-price { font-size: 13.5px; font-weight: 700; color: #15803d; }

        .toggle-row { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 12px; }
        .toggle-title { font-size: 13.5px; font-weight: 700; color: #0f172a; }
        .toggle-sub { font-size: 11.5px; color: #64748b; margin-top: 2px; }
        .toggle-switch { position: relative; width: 42px; height: 24px; flex-shrink: 0; }
        .toggle-switch input { opacity: 0; width: 0; height: 0; }
        .toggle-slider { position: absolute; inset: 0; background-color: #cbd5e1; border-radius: 999px; cursor: pointer; transition: 0.2s; }
        .toggle-slider::before { content: ""; position: absolute; height: 18px; width: 18px; left: 3px; bottom: 3px; background-color: #ffffff; border-radius: 50%; transition: 0.2s; }
        .toggle-switch input:checked + .toggle-slider { background-color: #0b4f2c; }
        .toggle-switch input:checked + .toggle-slider::before { transform: translateX(18px); }

        .status-note-active {
            background: #ecfdf5; border: 1px solid #bbf7d0; color: #15803d;
            font-size: 11.5px; font-weight: 500; padding: 9px 12px; border-radius: 10px;
            display: flex; align-items: center; gap: 7px;
        }
        .status-note-inactive {
            background: #f8fafc; border: 1px solid #e2e8f0; color: #64748b;
            font-size: 11.5px; font-weight: 500; padding: 9px 12px; border-radius: 10px;
            display: flex; align-items: center; gap: 7px;
        }
        .status-icon-wrap { display: inline-flex; align-items: center; flex-shrink: 0; }
        .status-icon-wrap svg.lucide { width: 15px; height: 15px; }

        .form-bottom-actions { display: flex; align-items: center; justify-content: flex-end; gap: 10px; margin-top: 4px; }
        .btn-cancel-form {
            padding: 10px 18px; border: 1px solid #e2e8f0; border-radius: 10px;
            background: #ffffff; color: #334155 !important; font-size: 13px; font-weight: 600; text-decoration: none !important;
        }
        .btn-cancel-form:hover { background: #f8fafc; }
        .btn-save-form {
            padding: 10px 18px; border: none; border-radius: 10px; background: #0b4f2c;
            color: #ffffff; font-family: inherit; font-size: 13px; font-weight: 600; cursor: pointer;
            display: inline-flex; align-items: center; gap: 7px;
        }
        .btn-save-form:hover { background: #083b21; }
        .btn-save-form svg.lucide { width: 15px; height: 15px; }

        .alert-err { background: #fee2e2; border: 1px solid #fecaca; color: #b91c1c; padding: 12px 16px; border-radius: 12px; font-size: 13px; margin-bottom: 16px; }
        .alert-err ul { margin: 6px 0 0 18px; padding: 0; }

        @media (max-width: 960px) {
            .form-layout-grid, .grid-2, .grid-3 { grid-template-columns: 1fr; }
            .btn-back-produk { align-self: flex-start; }
        }

        @media (max-width: 640px) {
            .left-form-card, .side-card { padding: 16px; }
            .form-bottom-actions { flex-direction: column-reverse; align-items: stretch; }
            .btn-cancel-form, .btn-save-form { justify-content: center; text-align: center; width: 100%; }
        }
    </style>
</head>
<body class="admin-body">

@php
    $namaTokoVal = old('nama_toko', $produk->mitra->nama_toko ?? ($produk->link_eksternal ?? ''));
    $hasExistingFoto = !empty($produk->gambar);
    $fotoUrls = $hasExistingFoto ? ($produk->daftar_gambar_urls ?? [$produk->foto_utama_url]) : [];
    $fotoUtama = $fotoUrls[0] ?? '';
    $jumlahFoto = count($fotoUrls);

    $existingKats = [];
    if (!empty($produk->kategori_ids)) {
        $decoded = is_array($produk->kategori_ids) ? $produk->kategori_ids : json_decode($produk->kategori_ids, true);
        if (is_array($decoded)) {
            $existingKats = array_map('strval', $decoded);
        }
    }
    if (empty($existingKats) && !empty($produk->id_kategori)) {
        $existingKats = [(string) $produk->id_kategori];
    }
    $selectedKats = array_map('strval', (array) old('id_kategori', $existingKats));

    $mulaiVal = old('mulai_pengambilan', $produk->mulai_pengambilan ? substr($produk->mulai_pengambilan, 0, 5) : '15:00');
    $batasVal = old('batas_pengambilan', $produk->batas_pengambilan ? substr($produk->batas_pengambilan, 0, 5) : '17:00');
    $stokAwal = old('stok', rtrim(rtrim(number_format((float) ($produk->stok ?? 0), 1, '.', ''), '0'), '.') ?: '0');
    $isAktif = (bool) old('is_active', $produk->is_active ?? true);

    $daftarKategori = $kategoris ?? \App\Models\Kategori::all();
    $formAction = \Illuminate\Support\Facades\Route::has('admin.produk.update')
        ? route('admin.produk.update', $produk->id_produk)
        : url('/admin/produk/' . $produk->id_produk);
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
            <a href="{{ route('admin.produk.index') }}" class="active"><i data-lucide="box"></i> Manajemen Produk</a>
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
                    <div class="admin-crumb">FoodRescue / Manajemen Produk / Edit Produk</div>
                    <h1 class="admin-title">Edit Detail Produk</h1>
                </div>
            </div>
            <a href="{{ route('admin.produk.index') }}" class="btn-back-produk">
                <i data-lucide="arrow-left"></i> Kembali ke Daftar
            </a>
        </div>

        @if ($errors->any())
            <div class="alert-err">
                <strong>Periksa kembali isian formulir:</strong>
                <ul>
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ $formAction }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-layout-grid">
                <!-- KOLOM KIRI -->
                <div class="left-form-card">
                    <h2 class="form-sec-title">Informasi Dasar Pakan</h2>
                    <p class="form-sec-sub">Perbarui nama bahan, kategori, mitra penyuplai, dan deskripsi pakan.</p>

                    <div class="f-group">
                        <label class="f-label" for="inp-nama">Nama Produk Pakan <span class="req">*</span></label>
                        <input type="text" id="inp-nama" name="nama_produk" class="f-input"
                               value="{{ old('nama_produk', $produk->nama_produk) }}"
                               placeholder="Contoh: Ampas Tahu Segar / Potongan Sayur Afkir" required>
                    </div>

                    <div class="grid-2 f-group">
                        <div>
                            <label class="f-label">Kategori Pakan <span class="req">*</span></label>
                            <div class="multi-kat-wrap" id="multi-kat-wrap">
                                <div class="multi-kat-trigger" id="multi-kat-trigger" tabindex="0">
                                    <div id="kat-chips-display" class="is-flex" style="flex-wrap:wrap; gap:6px;"></div>
                                    <span class="multi-kat-arrow"><i data-lucide="chevron-down"></i></span>
                                </div>
                                <div class="multi-kat-menu" id="multi-kat-menu">
                                    @foreach ($daftarKategori as $kat)
                                        @php $katId = (string) ($kat->id_kategori ?? $kat->id); @endphp
                                        <label class="multi-kat-option">
                                            <input type="checkbox"
                                                   name="id_kategori[]"
                                                   value="{{ $katId }}"
                                                   data-label="{{ $kat->nama_kategori }}"
                                                   {{ in_array($katId, $selectedKats, true) ? 'checked' : '' }}>
                                            <span>{{ $kat->nama_kategori }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="f-label" for="inp-toko">Nama Mitra / Toko <span class="req">*</span></label>
                            <input type="text" id="inp-toko" name="nama_toko" class="f-input"
                                   value="{{ $namaTokoVal }}"
                                   placeholder="Contoh: Pasar Tugu / Pabrik Tahu Jaya" required>
                        </div>
                    </div>

                    <div class="f-group no-mb">
                        <label class="f-label" for="inp-deskripsi">Deskripsi &amp; Kondisi Bahan <span class="opt">(Opsional)</span></label>
                        <textarea id="inp-deskripsi" name="deskripsi" class="f-textarea"
                                  placeholder="Jelaskan kondisi pakan, saran pengolahan, atau jenis ternak yang cocok...">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                    </div>

                    <hr class="sec-divider">

                    <h2 class="form-sec-title">Harga &amp; Ketersediaan Stok</h2>
                    <p class="form-sec-sub">Isi 0 pada harga surplus jika pakan diberikan sebagai donasi gratis.</p>

                    <div class="grid-3 f-group no-mb">
                        <div>
                            <label class="f-label" for="inp-harga">Harga Surplus <span class="req">*</span></label>
                            <div class="affix-box">
                                <span class="affix-prefix">Rp</span>
                                <input type="number" id="inp-harga" name="harga" min="0"
                                       value="{{ old('harga', (int) ($produk->harga ?? 0)) }}" required>
                            </div>
                        </div>

                        <div>
                            <label class="f-label" for="inp-harga-normal">Harga Normal <span class="opt">(Opsional)</span></label>
                            <div class="affix-box">
                                <span class="affix-prefix">Rp</span>
                                <input type="number" id="inp-harga-normal" name="harga_normal" min="0"
                                       value="{{ old('harga_normal', (int) ($produk->harga_normal ?? 0)) }}">
                            </div>
                        </div>

                        <div>
                            <label class="f-label" for="inp-stok">Stok Tersedia <span class="req">*</span></label>
                            <div class="affix-box">
                                <input type="number" id="inp-stok" name="stok" min="0" step="0.1"
                                       value="{{ $stokAwal }}" required>
                                <span class="affix-suffix">kg</span>
                            </div>
                        </div>
                    </div>

                    <hr class="sec-divider">

                    <h2 class="form-sec-title">Jadwal &amp; Lokasi Pengambilan</h2>
                    <p class="form-sec-sub">Atur rentang waktu peternak dapat mengambil pakan di lokasi mitra.</p>

                    <div class="grid-2 f-group">
                        <div>
                            <label class="f-label" for="inp-mulai">Mulai Pengambilan</label>
                            <input type="time" id="inp-mulai" name="mulai_pengambilan" class="f-input" value="{{ $mulaiVal }}">
                        </div>
                        <div>
                            <label class="f-label" for="inp-batas">Batas Pengambilan</label>
                            <input type="time" id="inp-batas" name="batas_pengambilan" class="f-input" value="{{ $batasVal }}">
                        </div>
                    </div>

                    <div class="f-group no-mb">
                        <label class="f-label" for="inp-alamat">Alamat / Titik Pengambilan <span class="opt">(Opsional)</span></label>
                        <input type="text" id="inp-alamat" name="alamat" class="f-input"
                               value="{{ old('alamat', $produk->mitra->alamat ?? 'Bandar Lampung') }}"
                               placeholder="Contoh: Jl. Z.A. Pagar Alam No. 12, Rajabasa">
                    </div>
                </div>

                <!-- KOLOM KANAN -->
                <div class="right-col-stack">
                    <!-- FOTO PRODUK -->
                    <div class="side-card">
                        <div class="side-card-head">
                            <h3>Foto Produk</h3>
                            <span id="foto-count-label">{{ $jumlahFoto }}/5 Foto</span>
                        </div>

                        <div class="photo-preview-box {{ $fotoUtama !== '' ? 'has-img' : '' }}" id="photo-preview-box">
                            @if ($fotoUtama !== '')
                                <img id="main-preview-img" src="{{ $fotoUtama }}" alt="Preview Produk">
                            @else
                                <div class="photo-empty-state" id="photo-empty-state">
                                    <i data-lucide="image"></i>
                                    <span>Belum ada foto produk</span>
                                </div>
                            @endif
                        </div>

                        <div class="thumb-grid" id="thumb-grid">
                            @foreach ($fotoUrls as $idx => $url)
                                <div class="thumb-item {{ $idx === 0 ? 'active' : '' }}" data-src="{{ $url }}">
                                    <img src="{{ $url }}" alt="Foto {{ $idx + 1 }}">
                                    <input type="hidden" name="existing_gambar[]" value="{{ $url }}">
                                    <button type="button" class="thumb-remove" aria-label="Hapus foto">
                                        <i data-lucide="x"></i>
                                    </button>
                                </div>
                            @endforeach
                        </div>

                        <input type="file" id="inp-gambar" name="gambar[]" accept="image/*" multiple class="is-hidden">
                        <button type="button" class="btn-upload-outline" id="btn-trigger-upload">
                            <i data-lucide="upload"></i> Ganti / Tambah Foto
                        </button>
                        <p class="f-help">Format JPG, PNG, atau WEBP maksimal 2 MB per foto.</p>
                    </div>

                    <!-- PRATINJAU KARTU KATALOG -->
                    <div class="side-card">
                        <div class="side-card-head">
                            <h3>Pratinjau Katalog</h3>
                            <span><i data-lucide="eye"></i></span>
                        </div>
                        <div class="catalog-preview-inner">
                            <div class="catalog-preview-media" id="prev-media">
                                @if ($fotoUtama !== '')
                                    <img src="{{ $fotoUtama }}" alt="Pratinjau Katalog">
                                @else
                                    <span>Tanpa Foto</span>
                                @endif
                            </div>
                            <div class="catalog-preview-title" id="prev-title">{{ $produk->nama_produk }}</div>
                            <div class="catalog-preview-shop" id="prev-shop">{{ $namaTokoVal ?: 'Mitra FoodRescue' }}</div>
                            <div class="catalog-preview-price" id="prev-price">
                                {{ (int) ($produk->harga ?? 0) === 0 ? 'Gratis (Donasi)' : 'Rp ' . number_format((int) $produk->harga, 0, ',', '.') . ' / kg' }}
                            </div>
                        </div>
                    </div>

                    <!-- STATUS TAYANG -->
                    <div class="side-card">
                        <div class="toggle-row">
                            <div>
                                <div class="toggle-title">Tayangkan di Aplikasi</div>
                                <div class="toggle-sub">Tampilkan pakan di katalog publik</div>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" id="chk-active" name="is_active" value="1" {{ $isAktif ? 'checked' : '' }}>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>

                        <div id="status-note-box" class="{{ $isAktif ? 'status-note-active' : 'status-note-inactive' }}">
                            <span class="status-icon-wrap">
                                <i data-lucide="{{ $isAktif ? 'check-circle-2' : 'eye-off' }}"></i>
                            </span>
                            <span id="status-note-text">
                                {{ $isAktif ? 'Produk aktif dan dapat dipesan peternak.' : 'Produk disembunyikan dari katalog publik.' }}
                            </span>
                        </div>
                    </div>

                    <!-- TOMBOL AKSI -->
                    <div class="form-bottom-actions">
                        <a href="{{ route('admin.produk.index') }}" class="btn-cancel-form">Batal</a>
                        <button type="submit" class="btn-save-form">
                            <i data-lucide="save"></i> Simpan Perubahan
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </main>
</div>

<script src="https://unpkg.com/lucide@latest"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    function refreshIcons() {
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    }

    // Drawer Sidebar Mobile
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

    // 1. Multi-select Kategori
    const katWrap = document.getElementById('multi-kat-wrap');
    const katTrigger = document.getElementById('multi-kat-trigger');
    const katMenu = document.getElementById('multi-kat-menu');
    const katChips = document.getElementById('kat-chips-display');
    const katCheckboxes = Array.from(katMenu.querySelectorAll('input[type="checkbox"]'));

    function renderKatChips() {
        katChips.innerHTML = '';
        const checked = katCheckboxes.filter(cb => cb.checked);
        if (checked.length === 0) {
            const ph = document.createElement('span');
            ph.className = 'kat-placeholder';
            ph.textContent = 'Pilih kategori pakan...';
            katChips.appendChild(ph);
            return;
        }
        checked.forEach(cb => {
            const chip = document.createElement('span');
            chip.className = 'kat-chip';
            chip.textContent = cb.dataset.label || cb.value;
            katChips.appendChild(chip);
        });
    }

    katTrigger.addEventListener('click', function () {
        const isOpen = katMenu.classList.toggle('show');
        katTrigger.classList.toggle('open', isOpen);
    });

    document.addEventListener('click', function (e) {
        if (!katWrap.contains(e.target)) {
            katMenu.classList.remove('show');
            katTrigger.classList.remove('open');
        }
    });

    katCheckboxes.forEach(cb => cb.addEventListener('change', renderKatChips));
    renderKatChips();

    // 2. Live Preview Nama, Toko, Harga
    const inpNama = document.getElementById('inp-nama');
    const inpToko = document.getElementById('inp-toko');
    const inpHarga = document.getElementById('inp-harga');
    const prevTitle = document.getElementById('prev-title');
    const prevShop = document.getElementById('prev-shop');
    const prevPrice = document.getElementById('prev-price');

    function syncPreview() {
        prevTitle.textContent = inpNama.value.trim() || 'Nama Produk Pakan';
        prevShop.textContent = inpToko.value.trim() || 'Mitra FoodRescue';
        const val = parseInt(inpHarga.value || '0', 10);
        prevPrice.textContent = val <= 0
            ? 'Gratis (Donasi)'
            : 'Rp ' + val.toLocaleString('id-ID') + ' / kg';
    }

    inpNama.addEventListener('input', syncPreview);
    inpToko.addEventListener('input', syncPreview);
    inpHarga.addEventListener('input', syncPreview);

    // 3. Preview & Upload Foto Produk
    const inpGambar = document.getElementById('inp-gambar');
    const btnUpload = document.getElementById('btn-trigger-upload');
    const previewBox = document.getElementById('photo-preview-box');
    const thumbGrid = document.getElementById('thumb-grid');
    const prevMedia = document.getElementById('prev-media');
    const countLabel = document.getElementById('foto-count-label');

    function updatePhotoState() {
        const items = Array.from(thumbGrid.querySelectorAll('.thumb-item'));
        countLabel.textContent = items.length + '/5 Foto';

        if (items.length === 0) {
            previewBox.classList.remove('has-img');
            previewBox.innerHTML = '<div class="photo-empty-state"><i data-lucide="image"></i><span>Belum ada foto produk</span></div>';
            prevMedia.innerHTML = '<span>Tanpa Foto</span>';
            refreshIcons();
            return;
        }

        let activeItem = thumbGrid.querySelector('.thumb-item.active') || items[0];
        activeItem.classList.add('active');
        const src = activeItem.dataset.src;

        previewBox.classList.add('has-img');
        previewBox.innerHTML = '<img src="' + src + '" alt="Preview Produk">';
        prevMedia.innerHTML = '<img src="' + src + '" alt="Pratinjau Katalog">';
    }

    thumbGrid.addEventListener('click', function (e) {
        const removeBtn = e.target.closest('.thumb-remove');
        if (removeBtn) {
            e.stopPropagation();
            const item = removeBtn.closest('.thumb-item');
            if (item) item.remove();
            updatePhotoState();
            return;
        }
        const item = e.target.closest('.thumb-item');
        if (item) {
            thumbGrid.querySelectorAll('.thumb-item').forEach(el => el.classList.remove('active'));
            item.classList.add('active');
            updatePhotoState();
        }
    });

    btnUpload.addEventListener('click', () => inpGambar.click());

    inpGambar.addEventListener('change', function () {
        const files = Array.from(this.files || []);
        if (files.length === 0) return;

        // Hapus thumbnail baru sebelumnya agar tidak dobel saat pilih ulang
        thumbGrid.querySelectorAll('.thumb-item.is-new').forEach(el => el.remove());

        files.slice(0, 5).forEach((file, idx) => {
            const url = URL.createObjectURL(file);
            const div = document.createElement('div');
            div.className = 'thumb-item is-new' + (idx === 0 ? ' active' : '');
            div.dataset.src = url;
            div.innerHTML = '<img src="' + url + '" alt="Foto Baru">';
            if (idx === 0) {
                thumbGrid.querySelectorAll('.thumb-item').forEach(el => el.classList.remove('active'));
            }
            thumbGrid.appendChild(div);
        });

        updatePhotoState();
    });

    // 4. Toggle Status Tayang
    const chkActive = document.getElementById('chk-active');
    const noteBox = document.getElementById('status-note-box');

    chkActive.addEventListener('change', function () {
        if (this.checked) {
            noteBox.className = 'status-note-active';
            noteBox.innerHTML = '<span class="status-icon-wrap"><i data-lucide="check-circle-2"></i></span><span>Produk aktif dan dapat dipesan peternak.</span>';
        } else {
            noteBox.className = 'status-note-inactive';
            noteBox.innerHTML = '<span class="status-icon-wrap"><i data-lucide="eye-off"></i></span><span>Produk disembunyikan dari katalog publik.</span>';
        }
        refreshIcons();
    });

    refreshIcons();
});
</script>
</body>
</html>