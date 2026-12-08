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

        .admin-topbar { display: flex; align-items: center; justify-content: space-between; gap: 16px; }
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
            flex-direction: column; align-items: center; gap: 8px;
        }
        .photo-empty-state svg.lucide { width: 28px; height: 28px; color: #94a3b8; }

        .thumb-grid { grid-template-columns: repeat(5, 1fr); gap: 8px; margin-bottom: 12px; }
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

        @media (max-width: 960px) { .form-layout-grid, .grid-2, .grid-3 { grid-template-columns: 1fr; } }
    </style>
</head>
<body class="admin-body">

@php
    $namaTokoVal = old('nama_toko', $produk->mitra->nama_toko ?? ($produk->link_eksternal ?? ''));
    $hasExistingFoto = !empty($produk->gambar);
    $fotoUrls =$hasExistingFoto ? ($produk->daftar_gambar_urls ?? [$produk->foto_utama_url]) : [];
    $fotoUtama =$fotoUrls[0] ?? '';
    $jumlahFoto = count($fotoUrls);

    $existingKats = [];
    if (!empty($produk->kategori_ids)) {
        $decoded = is_array($produk->kategori_ids) ? $produk->kategori_ids : json_decode($produk->kategori_ids, true);
        if (is_array($decoded)) {
            $existingKats = array_map('strval',$decoded);
        }
    }
    if (empty($existingKats) && !empty($produk->id_kategori)) {
        $existingKats = [(string)$produk->id_kategori];
    }
    $selectedKats = array_map('strval', (array) old('id_kategori',$existingKats));

    $mulaiVal = old('mulai_pengambilan',$produk->mulai_pengambilan ? substr($produk->mulai_pengambilan, 0, 5) : '15:00');$batasVal = old('batas_pengambilan', $produk->batas_pengambilan ? substr($produk->batas_pengambilan, 0, 5) : '17:00');
    $stokAwal = old('stok', rtrim(rtrim(number_format((float) ($produk->stok ?? 0), 1, '.', ''), '0'), '.') ?: '0');
@endphp

<div class="admin-shell">
    <aside class="admin-sidebar">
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