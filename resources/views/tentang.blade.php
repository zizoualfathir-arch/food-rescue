@extends('layout')

@section('title', 'Tentang Kami - FoodRescue')

@section('content')
<style>
    .fr-about-page,
    .fr-about-page * {
        box-sizing: border-box;
    }

    .fr-about-page {
        background: #f8fafc;
        padding: 24px 0 64px;
    }

    .fr-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 24px;
    }

    /* 1. Hero Tentang Kami */
    .about-hero {
        border-radius: 22px;
        background: linear-gradient(120deg, #0b3d20 0%, #134e2b 58%, #1a6639 100%);
        color: #ffffff;
        padding: 48px 52px;
        display: grid;
        grid-template-columns: 1.25fr 0.75fr;
        gap: 36px;
        align-items: center;
        box-shadow: 0 12px 28px rgba(19, 78, 43, 0.14);
    }

    .about-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.24);
        padding: 6px 14px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        margin-bottom: 18px;
    }

    .about-badge svg.lucide {
        width: 14px;
        height: 14px;
        color: #86efac;
        flex-shrink: 0;
    }

    .about-hero-title {
        font-size: 40px;
        font-weight: 800;
        line-height: 1.18;
        margin: 0 0 16px;
        letter-spacing: -0.02em;
    }

    .about-hero-title span {
        color: #facc15;
    }

    .about-hero-desc {
        font-size: 15px;
        line-height: 1.65;
        color: #e2e8f0;
        margin: 0 0 26px;
        max-width: 520px;
    }

    .btn-scroll-work {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #ffffff;
        color: #134e2b;
        font-size: 13.5px;
        font-weight: 700;
        padding: 11px 20px;
        border-radius: 999px;
        text-decoration: none;
        transition: transform 0.15s ease, background 0.15s ease;
    }

    .btn-scroll-work:hover {
        background: #f0fdf4;
        transform: translateY(-1px);
    }

    .btn-scroll-work svg.lucide {
        width: 15px;
        height: 15px;
    }

    /* Diagram Ekosistem Samping Hero */
    .about-diagram-box {
        position: relative;
        min-height: 270px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .about-orbit-ring {
        width: 224px;
        height: 224px;
        border-radius: 50%;
        border: 1.5px dashed rgba(255, 255, 255, 0.35);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 14px;
        background: rgba(255, 255, 255, 0.06);
    }

    .about-center-card {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        background: #ffffff;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.22);
    }

    .about-center-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .orbit-node {
        position: absolute;
        background: #ffffff;
        color: #0f172a;
        border-radius: 12px;
        padding: 8px 12px;
        font-size: 11.5px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 8px 18px rgba(0, 0, 0, 0.16);
        white-space: nowrap;
    }

    .orbit-node svg.lucide {
        width: 14px;
        height: 14px;
        color: #134e2b;
        flex-shrink: 0;
    }

    .node-top { top: 4px; left: 50%; transform: translateX(-50%); }
    .node-bottom-left { bottom: 6px; left: 6px; }
    .node-bottom-right { bottom: 6px; right: 6px; }

    /* 2. Cara Kerja Food Rescue */
    .how-section {
        margin-top: 68px;
        text-align: center;
        scroll-margin-top: 90px;
    }

    .how-title {
        font-size: 30px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 10px;
    }

    .how-title span {
        color: #15803d;
    }

    .how-subtitle {
        font-size: 14px;
        color: #64748b;
        max-width: 540px;
        margin: 0 auto 36px;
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
        letter-spacing: 0.06em;
        text-transform: uppercase;
        opacity: 0.8;
        margin-bottom: 4px;
    }

    .step-heading {
        font-size: 18px;
        font-weight: 800;
        margin: 0 0 10px;
    }

    .step-desc {
        font-size: 13px;
        line-height: 1.55;
        margin: 0 0 18px;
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
        background: #cbd5e1;
        min-width: 20px;
    }

    .step-dark-green { background: #134e2b; color: #ffffff; }
    .step-dark-green .step-icon-box { background: rgba(255,255,255,0.15); color: #ffffff; }
    .step-white { background: #ffffff; color: #111827; border: 1px solid #e5e7eb; }
    .step-white .step-icon-box { background: #dcfce7; color: #134e2b; }
    .step-yellow { background: #facc15; color: #111827; }
    .step-yellow .step-icon-box { background: rgba(0,0,0,0.1); color: #111827; }
    .step-mint { background: #ecfdf5; color: #111827; border: 1px solid #d1fae5; }
    .step-mint .step-icon-box { background: #ffffff; color: #134e2b; }
    .step-slate { background: #f8fafc; color: #111827; border: 1px solid #e2e8f0; }
    .step-slate .step-icon-box { background: #dbeafe; color: #1d4ed8; }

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

    /* 3. Solusi Kami: Kami Jadi Jembatannya */
    .bridge-section {
        margin-top: 72px;
        text-align: center;
    }

    .section-eyebrow-green {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #15803d;
        margin-bottom: 6px;
    }

    .bridge-grid {
        margin-top: 28px;
        display: grid;
        grid-template-columns: 1fr auto 1fr auto 1fr;
        gap: 14px;
        align-items: center;
        text-align: left;
    }

    .bridge-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 24px;
        height: 100%;
    }

    .bridge-card.is-highlight {
        background: #134e2b;
        border-color: #134e2b;
        color: #ffffff;
    }

    .bridge-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: #dcfce7;
        color: #134e2b;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 14px;
    }

    .bridge-card.is-highlight .bridge-icon {
        background: rgba(255, 255, 255, 0.16);
        color: #ffffff;
    }

    .bridge-icon svg.lucide {
        width: 19px;
        height: 19px;
    }

    .bridge-card h3 {
        margin: 0 0 8px;
        font-size: 17px;
        font-weight: 800;
    }

    .bridge-card p {
        margin: 0;
        font-size: 13px;
        line-height: 1.55;
        color: #64748b;
    }

    .bridge-card.is-highlight p {
        color: #d1fae5;
    }

    .bridge-arrow {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: #dcfce7;
        color: #134e2b;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .bridge-arrow svg.lucide {
        width: 16px;
        height: 16px;
    }

    /* 4. Misi & Nilai */
    .values-section {
        margin-top: 72px;
        display: grid;
        grid-template-columns: 0.95fr 1.05fr;
        gap: 20px;
        align-items: stretch;
    }

    .mission-card {
        background: #dcfce7;
        border: 1px solid #bbf7d0;
        border-radius: 20px;
        padding: 36px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .mission-card h2 {
        margin: 8px 0 14px;
        font-size: 28px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.22;
    }

    .mission-card p {
        margin: 0;
        font-size: 14px;
        line-height: 1.65;
        color: #1e293b;
    }

    .values-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
    }

    .value-tile {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
    }

    .value-tile.is-dark {
        background: #134e2b;
        border-color: #134e2b;
        color: #ffffff;
    }

    .value-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 12px;
    }

    .value-code {
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
    }

    .value-tile.is-dark .value-code {
        color: #a7f3d0;
    }

    .value-icon {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        background: #dcfce7;
        color: #134e2b;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .value-tile.is-dark .value-icon {
        background: rgba(255, 255, 255, 0.16);
        color: #ffffff;
    }

    .value-icon svg.lucide {
        width: 17px;
        height: 17px;
    }

    .value-tile h3 {
        margin: 0 0 6px;
        font-size: 15px;
        font-weight: 800;
    }

    .value-tile p {
        margin: 0;
        font-size: 12.5px;
        line-height: 1.5;
        color: #64748b;
    }

    .value-tile.is-dark p {
        color: #d1fae5;
    }

    /* 5. CTA Banner Bawah */
    .about-cta {
        margin-top: 72px;
        background: #134e2b;
        border-radius: 22px;
        padding: 46px 36px;
        text-align: center;
        color: #ffffff;
    }

    .about-cta h2 {
        margin: 0 0 10px;
        font-size: 32px;
        font-weight: 800;
        line-height: 1.25;
    }

    .about-cta h2 span {
        color: #facc15;
    }

    .about-cta p {
        margin: 0 auto 24px;
        max-width: 540px;
        font-size: 14px;
        line-height: 1.6;
        color: #d1fae5;
    }

    .about-cta-actions {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        justify-content: center;
    }

    .btn-cta-white {
        background: #ffffff;
        color: #134e2b;
        padding: 11px 22px;
        border-radius: 999px;
        font-size: 13.5px;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }

    .btn-cta-outline {
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.35);
        color: #ffffff;
        padding: 11px 22px;
        border-radius: 999px;
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }

    .btn-cta-white svg.lucide,
    .btn-cta-outline svg.lucide {
        width: 15px;
        height: 15px;
    }

    @media (max-width: 960px) {
        .about-hero,
        .steps-grid,
        .bridge-grid,
        .values-section {
            grid-template-columns: 1fr;
        }
        .bridge-arrow {
            transform: rotate(90deg);
            margin: 0 auto;
        }
        .about-hero-title {
            font-size: 32px;
        }
    }

    @media (max-width: 600px) {
        .about-hero {
            padding: 32px 24px;
        }
        .values-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="fr-about-page">
    <div class="fr-container">

        {{-- 1. HERO TENTANG KAMI --}}
        <section class="about-hero">
            <div>
                <div class="about-badge">
                    <i data-lucide="leaf"></i> TENTANG KAMI
                </div>
                <h1 class="about-hero-title">
                    Dari Sisa Pangan Jadi<br>
                    <span>Pakan, Bukan Sampah</span>
                </h1>
                <p class="about-hero-desc">
                    FoodRescue adalah aplikasi surplus makanan yang menghubungkan pasar, toko, dan resto dengan peternak di Bandar Lampung, supaya sisa pangan yang masih layak olah jadi pakan ternak dan tidak berakhir terbuang ke TPA.
                </p>
                <a href="#cara-kerja-tentang" onclick="document.getElementById('cara-kerja-tentang').scrollIntoView({ behavior: 'smooth' }); return false;" class="btn-scroll-work">
                    Lihat Cara Kerjanya <i data-lucide="arrow-down"></i>
                </a>
            </div>

            <div class="about-diagram-box">
                <span class="orbit-node node-top">
                    <i data-lucide="store"></i> Mitra Penyuplai
                </span>
                <div class="about-orbit-ring">
                    <div class="about-center-card">
                        <img src="{{ asset('images/logo-foodrescue.png') }}" alt="FoodRescue">
                    </div>
                </div>
                <span class="orbit-node node-bottom-left">
                    <i data-lucide="bird"></i> Peternak
                </span>
                <span class="orbit-node node-bottom-right">
                    <i data-lucide="smartphone"></i> Aplikasi
                </span>
            </div>
        </section>

        {{-- 2. CARA KERJA FOOD RESCUE --}}
        <section id="cara-kerja-tentang" class="how-section">
            <h2 class="how-title">Cara Kerja <span>Food Rescue</span></h2>
            <p class="how-subtitle">
                Langkah simpel menyelamatkan sisa pangan jadi pakan ternak, sambil menjaga lingkungan dan isi kantong peternak.
            </p>

            <div class="steps-grid">
                <div class="step-card step-dark-green">
                    <div class="step-num">01</div>
                    <div class="step-icon-box"><i data-lucide="smartphone"></i></div>
                    <div class="step-label">LANGKAH 1</div>
                    <h3 class="step-heading">Unduh &amp; Daftar</h3>
                    <p class="step-desc">Unduh aplikasi Food Rescue, lalu daftar sebagai mitra penyuplai sisa pangan atau peternak pembeli.</p>
                    <div class="step-pills">
                        <span class="step-pill" style="background:#facc15; color:#111827;">Mitra Penjual</span>
                        <span class="step-pill" style="background:rgba(255,255,255,0.15); color:#ffffff;">Peternak Pembeli</span>
                    </div>
                </div>

                <div class="step-card step-white">
                    <div class="step-num">02</div>
                    <div class="step-icon-box"><i data-lucide="search"></i></div>
                    <div class="step-label">LANGKAH 2</div>
                    <h3 class="step-heading">Temukan Pakan Surplus</h3>
                    <p class="step-desc">Jelajah katalog sisa pangan di sekitar Bandar Lampung, lalu filter menurut kategori pakan dan jarak.</p>
                    <div class="step-pills">
                        <span class="step-pill" style="background:#f3f4f6; color:#374151;">Sayur &amp; Buah</span>
                        <span class="step-pill" style="background:#f3f4f6; color:#374151;">Roti</span>
                        <span class="step-pill" style="background:#f3f4f6; color:#374151;">Nasi</span>
                    </div>
                </div>

                <div class="step-card step-yellow">
                    <div class="step-num">03</div>
                    <div class="step-icon-box"><i data-lucide="message-square"></i></div>
                    <div class="step-label">LANGKAH 3</div>
                    <h3 class="step-heading">Pesan Lewat Aplikasi</h3>
                    <p class="step-desc">Cek stok dan kondisi bahan langsung ke penjual lewat fitur chat sebelum memesan.</p>
                    <div class="step-pills">
                        <span class="step-pill" style="background:#111827; color:#ffffff;">Chat Langsung</span>
                    </div>
                </div>

                <div class="step-card step-mint">
                    <div class="step-num">04</div>
                    <div class="step-icon-box"><i data-lucide="shopping-cart"></i></div>
                    <div class="step-label">LANGKAH 4</div>
                    <h3 class="step-heading">Pesan &amp; Checkout</h3>
                    <p class="step-desc">Tentukan jumlahnya dalam kg, lalu checkout untuk mengamankan pakanmu.</p>
                    <div class="step-pills">
                        <span class="step-pill" style="background:#ffffff; border:1px solid #d1fae5; color:#15803d;">- 5 kg +</span>
                    </div>
                </div>

                <div class="step-card step-dark-green">
                    <div class="step-num">05</div>
                    <div class="step-icon-box"><i data-lucide="qr-code"></i></div>
                    <div class="step-label">LANGKAH 5</div>
                    <h3 class="step-heading">Ambil dengan Kode QR</h3>
                    <p class="step-desc">Datangi lokasi saat waktu ambil, lalu tunjukkan kode QR pesananmu ke penjual.</p>
                    <div class="qr-card-corner">
                        <i data-lucide="qr-code"></i>
                    </div>
                </div>

                <div class="step-card step-slate">
                    <div class="step-num">06</div>
                    <div class="step-icon-box"><i data-lucide="clock"></i></div>
                    <div class="step-label">LANGKAH 6</div>
                    <h3 class="step-heading">Pantau Riwayat Transaksi</h3>
                    <p class="step-desc">Lihat semua pesananmu, dari yang sedang diproses sampai yang sudah selesai diambil.</p>
                    <div class="step-pills">
                        <span class="step-pill" style="background:#eff6ff; color:#1d4ed8;">
                            <span class="pill-dot" style="background:#1d4ed8;"></span> Diproses
                        </span>
                        <span class="step-progress-line"></span>
                        <span class="step-pill" style="background:#f0fdf4; color:#15803d;">
                            <span class="pill-dot" style="background:#15803d;"></span> Selesai
                        </span>
                    </div>
                </div>
            </div>
        </section>

        {{-- 3. SOLUSI KAMI --}}
        <section class="bridge-section">
            <div class="section-eyebrow-green">SOLUSI KAMI</div>
            <h2 class="how-title" style="margin-bottom:0;">Kami Jadi Jembatannya</h2>

            <div class="bridge-grid">
                <div class="bridge-card">
                    <div class="bridge-icon"><i data-lucide="store"></i></div>
                    <h3>Mitra Penyuplai</h3>
                    <p>Pasar, resto, dan toko mencatat sisa pangan layak dan mengunggahnya ke aplikasi.</p>
                </div>

                <div class="bridge-arrow">
                    <i data-lucide="arrow-right"></i>
                </div>

                <div class="bridge-card is-highlight">
                    <div class="bridge-icon"><i data-lucide="repeat"></i></div>
                    <h3>Food Rescue</h3>
                    <p>Kami menyelaraskan stok, jadwal pickup, dan akses ke ternak yang cocok.</p>
                </div>

                <div class="bridge-arrow">
                    <i data-lucide="arrow-right"></i>
                </div>

                <div class="bridge-card">
                    <div class="bridge-icon"><i data-lucide="bird"></i></div>
                    <h3>Peternak</h3>
                    <p>Peternak mengambil dan mengolahnya jadi pakan anggaran.</p>
                </div>
            </div>
        </section>

        {{-- 4. MISI & NILAI --}}
        <section class="values-section">
            <div class="mission-card">
                <div class="section-eyebrow-green">MISI &amp; NILAI</div>
                <h2>Kesempatan Kedua untuk Sisa Pangan</h2>
                <p>
                    Misi kami: memberi sisa pangan layak kesempatan kedua sebagai pakan ternak yang aman dan terjangkau.
                </p>
            </div>

            <div class="values-grid">
                <div class="value-tile">
                    <div class="value-top">
                        <span class="value-icon"><i data-lucide="recycle"></i></span>
                        <span class="value-code">01</span>
                    </div>
                    <h3>Nol Terbuang</h3>
                    <p>Setiap sisa pangan layak punya kesempatan kedua.</p>
                </div>

                <div class="value-tile is-dark">
                    <div class="value-top">
                        <span class="value-icon"><i data-lucide="shield-check"></i></span>
                        <span class="value-code">02</span>
                    </div>
                    <h3>Aman untuk Ternak</h3>
                    <p>Pastikan untuk mengecek kualitas surplus yang dijual.</p>
                </div>

                <div class="value-tile">
                    <div class="value-top">
                        <span class="value-icon"><i data-lucide="wallet"></i></span>
                        <span class="value-code">03</span>
                    </div>
                    <h3>Terjangkau</h3>
                    <p>Alternatif pakan hemat untuk peternak kecil.</p>
                </div>

                <div class="value-tile">
                    <div class="value-top">
                        <span class="value-icon"><i data-lucide="eye"></i></span>
                        <span class="value-code">04</span>
                    </div>
                    <h3>Transparan</h3>
                    <p>Kami menyertakan kejelasan dan foto aslinya.</p>
                </div>
            </div>
        </section>

        {{-- 5. BANNER AJAKAN BERGABUNG --}}
        <section class="about-cta">
            <h2>Mau Jadi Bagian dari <span>Gerakan Ini?</span></h2>
            <p>
                Bergabung sebagai mitra penyuplai atau peternak, dan bantu ubah sisa pangan di Bandar Lampung jadi pakan yang bermanfaat.
            </p>
            <div class="about-cta-actions">
                <a href="{{ url('/katalog') }}" class="btn-cta-white">
                    Jelajahi Katalog <i data-lucide="arrow-right"></i>
                </a>
                <a href="{{ url('/#unduh-app') }}" class="btn-cta-outline">
                    <i data-lucide="download"></i> Unduh APK (Android)
                </a>
            </div>
        </section>

    </div>
</div>

@endsection