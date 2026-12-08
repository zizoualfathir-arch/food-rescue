<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Detail Produk - Admin FoodRescue</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <style>
        .brand-link { text-decoration: none; color: inherit; }
        .brand-logo-img { width: 24px; height: 24px; object-fit: contain; }
        .logout-form { margin-top: 10px; }

        /* Alignment ikon sidebar sama persis dengan Dashboard */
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

        .btn-inline-icon {
            display: inline-flex; align-items: center; justify-content: center; gap: 6px;
        }
        .btn-inline-icon svg.lucide { width: 15px; height: 15px; }
        .admin-top-actions .btn-outline { width: auto; }

        /* Layout Form Edit Produk */
        .edit-alert {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 13px;
            margin-bottom: 18px;
        }
        .edit-grid {
            display: grid;
            grid-template-columns: 1.6fr 0.95fr;
            gap: 20px;
            align-items: start;
            margin-top: 18px;
        }
        .edit-sec {
            padding-bottom: 20px;
            margin-bottom: 20px;
            border-bottom: 1px solid #e5e7eb;
        }
        .edit-sec:last-child {
            padding-bottom: 0;
            margin-bottom: 0;
            border-bottom: none;
        }
        .edit-sec-title {
            font-size: 15px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 3px;
        }
        .edit-sec-sub {
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 16px;
        }
        .f-group { margin-bottom: 14px; }
        .f-group:last-child { margin-bottom: 0; }
        .f-label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 6px;
        }
        .f-req { color: #dc2626; }
        .f-opt { color: #9ca3af; font-weight: 400; }
        .f-input {
            width: 100%;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 9px 12px;
            font-family: inherit;
            font-size: 13px;
            color: #111827;
            outline: none;
            transition: 0.15s;
        }
        .f-input:focus {
            background: #ffffff;
            border-color: #0b4f2c;
            box-shadow: 0 0 0 3px rgba(11, 79, 44, 0.08);
        }
        textarea.f-input {
            min-height: 86px;
            resize: vertical;
            line-height: 1.5;
        }
        .f-hint {
            font-size: 11px;
            color: #9ca3af;
            margin-top: 5px;
            line-height: 1.45;
        }
        .f-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .f-row-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 12px; }

        .f-addon {
            display: flex;
            align-items: center;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 0 11px;
        }
        .f-addon:focus-within {
            background: #ffffff;
            border-color: #0b4f2c;
        }
        .f-addon span {
            font-size: 12.5px;
            font-weight: 600;
            color: #6b7280;
            user-select: none;
        }
        .f-addon input {
            width: 100%;
            border: none;
            background: transparent;
            padding: 9px 7px;
            font-family: inherit;
            font-size: 13px;
            color: #111827;
            outline: none;
        }

        /* Kolom Kanan */
        .edit-right { display: flex; flex-direction: column; gap: 18px; }
        .card-top-flex {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }
        .photo-badge { font-size: 11.5px; color: #9ca3af; font-weight: 600; }
        .photo-frame {
            width: 100%;
            height: 156px;
            border-radius: 12px;
            overflow: hidden;
            background: #f3f4f6;
            border: 1px solid #e5e7eb;
            margin-bottom: 12px;
        }
        .photo-frame img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .btn-upload-foto {
            width: 100%;
            padding: 9px 12px;
            background: #ffffff;
            border: 1px solid #d1d5db;
            border-radius: 10px;
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 600;
            color: #1f2937;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
        }
        .btn-upload-foto:hover { border-color: #0b4f2c; color: #0b4f2c; background: #f0fdf4; }
        .btn-upload-foto svg.lucide { width: 15px; height: 15px; }

        /* Pratinjau Katalog */
        .prev-box {
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            overflow: hidden;
            background: #ffffff;
        }
        .prev-img { height: 112px; background: #f3f4f6; }
        .prev-img img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .prev-info { padding: 11px 13px; }
        .prev-name { font-size: 13.5px; font-weight: 700; color: #111827; margin-bottom: 2px; }
        .prev-store { font-size: 11.5px; color: #6b7280; margin-bottom: 7px; }
        .prev-price { font-size: 13.5px; font-weight: 700; color: #0b4f2c; }

        /* Toggle Switch */
        .toggle-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 12px;
        }
        .fr-switch {
            position: relative;
            display: inline-block;
            width: 44px;
            height: 24px;
            flex-shrink: 0;
        }
        .fr-switch input { opacity: 0; width: 0; height: 0; }
        .fr-slider {
            position: absolute;
            cursor: pointer;
            inset: 0;
            background-color: #cbd5e1;
            transition: 0.2s;
            border-radius: 999px;
        }
        .fr-slider:before {
            position: absolute;
            content: "";
            height: 18px;
            width: 18px;
            left: 3px;
            bottom: 3px;
            background-color: #ffffff;
            transition: 0.2s;
            border-radius: 50%;
        }
        input:checked + .fr-slider { background-color: #0b4f2c; }
        input:checked + .fr-slider:before { transform: translateX(20px); }

        .status-note {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #047857;
            font-size: 12px;
            font-weight: 500;
            padding: 9px 12px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 7px;
        }
        .status-note.is-off {
            background: #f9fafb;
            border-color: #e5e7eb;
            color: #6b7280;
        }
        .status-note svg.lucide { width: 15px; height: 15px; flex-shrink: 0; }

        /* Tombol Bawah (Batalkan & Simpan Perubahan) */
        .edit-actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 10px;
            margin-top: 20px;
        }
        .btn-edit-cancel {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #ffffff;
            border: 1px solid #d1d5db;
            color: #1f2937;
            padding: 10px 18px;
            border-radius: 10px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.15s;
        }
        .btn-edit-cancel:hover {
            background: #f9fafb;
            border-color: #9ca3af;
        }
        .btn-edit-save {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            background: #0b4f2c;
            border: none;
            color: #ffffff;
            padding: 10px 20px;
            border-radius: 10px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.15s;
        }
        .btn-edit-save:hover {
            background: #083b21;
        }
        .btn-edit-save svg.lucide {
            width: 15px;
            height: 15px;
        }

        @media (max-width: 960px) {
            .edit-grid { grid-template-columns: 1fr; }
            .f-row-2, .f-row-3 { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body class="admin-body">
@php
    $idProduk = $produk->id_produk ?? $produk->id ?? 1;
    $namaProduk = old('nama_produk', $produk->nama_produk ?? 'Nasi Campur Sisa MBG');
    $kategoriId = old('id_kategori', $produk->id_kategori ?? '');
    $mitraId = old('id_mitra', $produk->id_mitra ?? '');
    $deskripsi = old('deskripsi', $produk->deskripsi ?? 'Nasi dan campuran sayur campur yang dijadikan satu ke dalam plastik kiloan untuk pakan hewan ternak atau yang lainnya.');
    $hargaDiskon = old('harga', $produk->harga ?? 2500);
    $hargaNormal = old('harga_normal', $produk->harga_normal ?? '');
    $stok = old('stok', $produk->stok ?? 18);
    $mulaiAmbil = old('mulai_pengambilan', isset($produk->mulai_pengambilan) ? substr($produk->mulai_pengambilan, 0, 5) : '15:00');
    $batasAmbil = old('batas_pengambilan', isset($produk->batas_pengambilan) ? substr($produk->batas_pengambilan, 0, 5) : '17:00');
    $isActive = old('is_active', $produk->is_active ?? true);
    $fotoUrl = $produk->foto_utama_url ?? asset('images/logo-foodrescue.png');
    $namaMitraAwal = $produk->mitra->nama_toko ?? 'Dapur MBG Rajabasa';

    $listKategori = $kategoris ?? collect();
    $listMitra = $mitras ?? collect();
    $jumlahMenunggu = $transaksiMenunggu ?? 0;
@endphp

<div class="admin-shell">
    <!-- SIDEBAR -->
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
            <a href="{{ url('/admin/produk') }}" class="active"><i data-lucide="box"></i> Manajemen Produk</a>
            <a href="{{ url('/admin/transaksi') }}">
                <i data-lucide="receipt"></i> Riwayat Transaksi
                @if ($jumlahMenunggu > 0)
                    <span class="nav-badge">{{ $jumlahMenunggu }}</span>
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

    <!-- KONTEN UTAMA -->
    <main class="admin-main">
        <div class="admin-topbar">
            <div>
                <div class="admin-crumb">FoodRescue / Katalog / Edit produk</div>
                <h1 class="admin-title">Edit detail produk</h1>
            </div>
            <div class="admin-top-actions">
                <a href="{{ url('/admin/produk') }}" class="btn-outline btn-inline-icon" style="text-decoration:none;">
                    <i data-lucide="arrow-left"></i> Kembali ke Produk
                </a>
            </div>
        </div>

        @if ($errors->any())
            <div class="edit-alert">
                <strong>Periksa kembali input Anda:</strong>
                <ul style="margin-top:6px; padding-left:18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ url('/admin/produk/' . $idProduk) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="edit-grid">
                <!-- KOLOM KIRI -->
                <div class="admin-card">
                    <div class="edit-sec">
                        <h2 class="edit-sec-title">Informasi produk</h2>
                        <p class="edit-sec-sub">Detail ini akan tampil pada katalog aplikasi.</p>

                        <div class="f-group">
                            <label class="f-label" for="input-nama">Nama produk</label>
                            <input type="text" id="input-nama" name="nama_produk" class="f-input" value="{{ $namaProduk }}" required>
                        </div>

                        <div class="f-row-2 f-group">
                            <div>
                                <label class="f-label" for="select-kategori">Kategori</label>
                                <select id="select-kategori" name="id_kategori" class="f-input">
                                    @forelse ($listKategori as $kat)
                                        @php $katVal = $kat->id_kategori ?? $kat->id; @endphp
                                        <option value="{{ $katVal }}" {{ $kategoriId == $katVal ? 'selected' : '' }}>
                                            {{ $kat->nama_kategori }}
                                        </option>
                                    @empty
                                        <option value="1" selected>Nasi &amp; Sisa Dapur</option>
                                        <option value="2">Sayur &amp; Buah</option>
                                        <option value="3">Ampas</option>
                                        <option value="4">Campuran</option>
                                        <option value="5">Roti Kering</option>
                                    @endforelse
                                </select>
                            </div>

                            <div>
                                <label class="f-label" for="select-mitra">Mitra toko</label>
                                <select id="select-mitra" name="id_mitra" class="f-input">
                                    @forelse ($listMitra as $m)
                                        @php $mitraVal = $m->id_mitra ?? $m->id; @endphp
                                        <option value="{{ $mitraVal }}" {{ $mitraId == $mitraVal ? 'selected' : '' }}>
                                            {{ $m->nama_toko }}
                                        </option>
                                    @empty
                                        <option value="1" selected>{{ $namaMitraAwal }}</option>
                                    @endforelse
                                </select>
                            </div>
                        </div>

                        <div class="f-group">
                            <label class="f-label" for="input-deskripsi">Deskripsi produk</label>
                            <textarea id="input-deskripsi" name="deskripsi" class="f-input">{{ $deskripsi }}</textarea>
                            <div class="f-hint">Deskripsi singkat dan jelas membantu pelanggan memilih produk</div>
                        </div>
                    </div>

                    <div class="edit-sec">
                        <h2 class="edit-sec-title">Harga &amp; stok</h2>
                        <p class="edit-sec-sub">Atur harga khusus dan jumlah porsi yang tersedia.</p>

                        <div class="f-row-3">
                            <div>
                                <label class="f-label" for="input-harga">Harga setelah diskon <span class="f-req">*</span></label>
                                <div class="f-addon">
                                    <span>Rp</span>
                                    <input type="number" id="input-harga" name="harga" value="{{ $hargaDiskon }}" min="0" required>
                                </div>
                            </div>

                            <div>
                                <label class="f-label" for="input-harga-normal">Harga normal <span class="f-opt">(opsional)</span></label>
                                <div class="f-addon">
                                    <span>Rp</span>
                                    <input type="number" id="input-harga-normal" name="harga_normal" value="{{ $hargaNormal }}" placeholder="-" min="0">
                                </div>
                            </div>

                            <div>
                                <label class="f-label" for="input-stok">Stok tersedia <span class="f-req">*</span></label>
                                <div class="f-addon">
                                    <input type="number" id="input-stok" name="stok" value="{{ $stok }}" step="0.5" min="0" required>
                                    <span>Kg</span>
                                </div>
                            </div>
                        </div>
                        <div class="f-hint">Atur harga surplus dan jumlah stok yang tersedia.</div>
                    </div>

                    <div class="edit-sec">
                        <h2 class="edit-sec-title">Jadwal pengambilan</h2>
                        <p class="edit-sec-sub">Tentukan kapan pembeli dapat mengambil pesanannya.</p>

                        <div class="f-row-2">
                            <div>
                                <label class="f-label" for="input-mulai">Mulai pengambilan <span class="f-req">*</span></label>
                                <input type="time" id="input-mulai" name="mulai_pengambilan" class="f-input" value="{{ $mulaiAmbil }}">
                            </div>

                            <div>
                                <label class="f-label" for="input-batas">Batas pengambilan <span class="f-req">*</span></label>
                                <input type="time" id="input-batas" name="batas_pengambilan" class="f-input" value="{{ $batasAmbil }}">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- KOLOM KANAN -->
                <div class="edit-right">
                    <div class="admin-card">
                        <div class="card-top-flex">
                            <h3 class="edit-sec-title" style="margin:0;">Foto produk</h3>
                            <span class="photo-badge">1/5 foto</span>
                        </div>

                        <div class="photo-frame">
                            <img id="img-produk-main" src="{{ $fotoUrl }}" alt="Foto Produk" onerror="this.src='{{ asset('images/potongan-sayur.jpg') }}';">
                        </div>

                        <input type="file" id="input-foto" name="foto" accept="image/*" style="display:none;">
                        <button type="button" class="btn-upload-foto" onclick="document.getElementById('input-foto').click();">
                            <i data-lucide="upload"></i> Ganti foto
                        </button>
                        <p class="f-hint" style="margin-top:9px;">
                            Gunakan foto yang jelas dan menunjukkan kondisi produk sebenarnya
                        </p>
                    </div>

                    <div class="admin-card">
                        <div class="card-top-flex">
                            <h3 class="edit-sec-title" style="margin:0;">Pratinjau katalog</h3>
                            <i data-lucide="smartphone" style="width:15px; height:15px; color:#9ca3af;"></i>
                        </div>

                        <div class="prev-box">
                            <div class="prev-img">
                                <img id="img-produk-preview" src="{{ $fotoUrl }}" alt="Pratinjau" onerror="this.src='{{ asset('images/potongan-sayur.jpg') }}';">
                            </div>
                            <div class="prev-info">
                                <div class="prev-name" id="prev-nama">{{ $namaProduk }}</div>
                                <div class="prev-store" id="prev-mitra">{{ $namaMitraAwal }}</div>
                                <div class="prev-price" id="prev-harga">Rp {{ number_format((int)$hargaDiskon, 0, ',', '.') }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="admin-card">
                        <div class="toggle-header">
                            <div>
                                <div class="edit-sec-title" style="font-size:14px;">Tampilkan produk</div>
                                <div style="font-size:11.5px; color:#6b7280;">Produk langsung terlihat di aplikasi</div>
                            </div>
                            <label class="fr-switch">
                                <input type="checkbox" id="toggle-active" name="is_active" value="1" {{ $isActive ? 'checked' : '' }}>
                                <span class="fr-slider"></span>
                            </label>
                        </div>

                        <div id="status-banner" class="status-note {{ $isActive ? '' : 'is-off' }}">
                            <i data-lucide="{{ $isActive ? 'check-circle-2' : 'pause-circle' }}"></i>
                            <span id="status-text">{{ $isActive ? 'Produk akan aktif setelah disimpan' : 'Produk disembunyikan dari katalog' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="edit-actions">
                <a href="{{ url('/admin/produk') }}" class="btn-edit-cancel">Batalkan</a>
                <button type="submit" class="btn-edit-save">
                    <i data-lucide="save"></i> Simpan perubahan
                </button>
            </div>
        </form>
    </main>
</div>

<script src="https://unpkg.com/lucide@latest"></script>
<script>
    lucide.createIcons();

    const inputNama = document.getElementById('input-nama');
    const selectMitra = document.getElementById('select-mitra');
    const inputHarga = document.getElementById('input-harga');
    const inputFoto = document.getElementById('input-foto');
    const toggleActive = document.getElementById('toggle-active');

    inputNama.addEventListener('input', function () {
        document.getElementById('prev-nama').textContent = this.value.trim() || 'Nama Produk';
    });

    selectMitra.addEventListener('change', function () {
        const opt = this.options[this.selectedIndex];
        document.getElementById('prev-mitra').textContent = opt ? opt.text.trim() : 'Mitra Toko';
    });

    inputHarga.addEventListener('input', function () {
        const angka = parseInt(this.value, 10) || 0;
        document.getElementById('prev-harga').textContent = 'Rp ' + angka.toLocaleString('id-ID');
    });

    inputFoto.addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function (ev) {
            document.getElementById('img-produk-main').src = ev.target.result;
            document.getElementById('img-produk-preview').src = ev.target.result;
        };
        reader.readAsDataURL(file);
    });

    toggleActive.addEventListener('change', function () {
        const banner = document.getElementById('status-banner');
        const text = document.getElementById('status-text');
        const oldIcon = banner.querySelector('svg, i');
        const newIcon = document.createElement('i');

        if (this.checked) {
            banner.classList.remove('is-off');
            newIcon.setAttribute('data-lucide', 'check-circle-2');
            text.textContent = 'Produk akan aktif setelah disimpan';
        } else {
            banner.classList.add('is-off');
            newIcon.setAttribute('data-lucide', 'pause-circle');
            text.textContent = 'Produk disembunyikan dari katalog';
        }

        if (oldIcon) oldIcon.replaceWith(newIcon);
        lucide.createIcons();
    });
</script>
</body>
</html>