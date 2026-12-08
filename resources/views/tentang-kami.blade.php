@extends('layout')

@section('title', 'Tentang Kami - FoodRescue')

@section('content')
<style>
    .about-page { background: #F8FAFC; padding: 28px 0 64px; }

    /* 1. HERO BANNER TENTANG KAMI */
    .about-hero {
        background: linear-gradient(135deg, #0D5432 0%, #093E24 100%);
        border-radius: 24px;
        padding: 48px 52px;
        color: #FFFFFF;
        display: grid;
        grid-template-columns: 1.25fr 0.95fr;
        gap: 32px;
        align-items: center;
        position: relative;
        overflow: hidden;
    }
    .about-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: #D1FAE5;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.05em;
        padding: 6px 14px;
        border-radius: 999px;
        margin-bottom: 18px;
    }
    .about-hero h1 {
        font-size: 38px;
        font-weight: 800;
        line-height: 1.2;
        margin-bottom: 16px;
    }
    .about-hero h1 span { color: #FACC15; }
    .about-hero p {
        font-size: 15px;
        line-height: 1.7;
        color: #E2E8F0;
        max-width: 500px;
        margin-bottom: 26px;
    }
    .btn-hero-white {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #FFFFFF;
        color: #0B4F2C;
        font-size: 13px;
        font-weight: 700;
        padding: 12px 22px;
        border-radius: 999px;
        text-decoration: none;
        transition: 0.2s;
    }
    .btn-hero-white:hover { background: #F0FDF4; transform: translateY(-2px); }

    /* Orbit Grafik Kanan Hero */
    .orbit-wrap {
        position: relative;
        width: 280px;
        height: 280px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .orbit-ring-1 {
        position: absolute;
        inset: 0;
        border: 1px dashed rgba(255, 255, 255, 0.24);
        border-radius: 50%;
    }
    .orbit-ring-2 {
        position: absolute;
        inset: 38px;
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 50%;
    }
    .orbit-center {
        width: 96px;
        height: 96px;
        border-radius: 24px;
        background: #FFFFFF;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.22);
        z-index: 2;
    }
    .orbit-center img { width: 64px; height: 64px; object-fit: contain; }
    .orbit-node {
        position: absolute;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 4px;
        z-index: 3;
    }
    .orbit-node-ico {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: #FFFFFF;
        color: #0B4F2C;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }
    .orbit-node span {
        font-size: 11px;
        font-weight: 600;
        color: #E2E8F0;
        white-space: nowrap;
    }
    .node-top { top: -12px; left: 50%; transform: translateX(-50%); }
    .node-left { bottom: 26px; left: -12px; }
    .node-right { bottom: 26px; right: -12px; }

    /* 2. CARA KERJA FOOD RESCUE (6 LANGKAH) */
    .steps-section { padding: 64px 0 48px; }
    .section-center-head { text-align: center; max-width: 580px; margin: 0 auto 38px; }
    .section-center-head h2 { font-size: 28px; font-weight: 800; color: #0F172A; margin-bottom: 8px; }
    .section-center-head p { font-size: 14px; color: #64748B; line-height: 1.6; }

    .steps-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
    .step-card {
        border-radius: 20px;
        padding: 26px;
        position: relative;
        overflow: hidden;
        min-height: 225px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        border: 1px solid #E2E8F0;
    }
    .step-num-bg {
        position: absolute;
        top: 10px;
        right: 20px;
        font-size: 56px;
        font-weight: 800;
        line-height: 1;
        opacity: 0.14;
        pointer-events: none;
    }
    .step-ico {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        margin-bottom: 18px;
    }
    .step-kicker { font-size: 10px; font-weight: 800; letter-spacing: 0.06em; text-transform: uppercase; margin-bottom: 4px; opacity: 0.8; }
    .step-card h3 { font-size: 17px; font-weight: 800; margin-bottom: 8px; }
    .step-card p { font-size: 13px; line-height: 1.6; margin-bottom: 16px; }
    .step-tags { display: flex; gap: 6px; flex-wrap: wrap; align-items: center; }
    .step-tag { font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 999px; }

    /* Variasi Warna 6 Kartu */
    .card-dark-green { background: #0D5432; color: #FFFFFF; border-color: #0D5432; }
    .card-dark-green .step-ico { background: rgba(255,255,255,0.14); color: #FFFFFF; }
    .card-dark-green p { color: #D1FAE5; }
    .card-dark-green .tag-yellow { background: #FACC15; color: #0F172A; }
    .card-dark-green .tag-glass { background: rgba(255,255,255,0.16); color: #FFFFFF; }

    .card-white { background: #FFFFFF; color: #0F172A; }
    .card-white .step-ico { background: #ECFDF5; color: #0D5432; }
    .card-white p { color: #64748B; }
    .card-white .tag-soft { background: #F1F5F9; color: #334155; }

    .card-yellow { background: #FACC15; color: #0F172A; border-color: #FACC15; }
    .card-yellow .step-ico { background: rgba(15,23,42,0.1); color: #0F172A; }
    .card-yellow p { color: #334155; }
    .card-yellow .tag-dark { background: #0F172A; color: #FFFFFF; }

    .card-mint { background: #ECFDF5; color: #0F172A; border-color: #D1FAE5; }
    .card-mint .step-ico { background: #FFFFFF; color: #0D5432; }
    .card-mint p { color: #475569; }
    .qty-pill { display: inline-flex; align-items: center; gap: 10px; background: #FFFFFF; border: 1px solid #CBD5E1; padding: 4px 12px; border-radius: 999px; font-size: 12px; font-weight: 700; }

    .card-blue-soft { background: #EFF6FF; color: #0F172A; border-color: #DBEAFE; }
    .card-blue-soft .step-ico { background: #FFFFFF; color: #1D4ED8; }
    .card-blue-soft p { color: #475569; }

    /* 3. SOLUSI KAMI: KAMI JADI JEMBATANNYA */
    .bridge-section { padding: 36px 0 48px; }
    .bridge-kicker { text-align: center; font-size: 11px; font-weight: 800; color: #15803D; letter-spacing: 0.08em; text-transform: uppercase; margin-bottom: 6px; }
    .bridge-grid { display: grid; grid-template-columns: 1fr auto 1.15fr auto 1fr; gap: 16px; align-items: center; }
    .bridge-card { background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 18px; padding: 24px; }
    .bridge-card.center { background: #0D5432; color: #FFFFFF; border-color: #0D5432; box-shadow: 0 12px 28px rgba(13, 84, 50, 0.18); }
    .bridge-ico { width: 38px; height: 38px; border-radius: 10px; background: #F1F5F9; color: #0D5432; display: flex; align-items: center; justify-content: center; font-size: 17px; margin-bottom: 14px; }
    .bridge-card.center .bridge-ico { background: rgba(255,255,255,0.16); color: #FFFFFF; }
    .bridge-card h3 { font-size: 16px; font-weight: 800; margin-bottom: 6px; }
    .bridge-card p { font-size: 13px; color: #64748B; line-height: 1.6; }
    .bridge-card.center p { color: #D1FAE5; }
    .bridge-arrow { width: 32px; height: 32px; border-radius: 50%; background: #DCFCE7; color: #15803D; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 14px; }

    /* 4. MISI & NILAI */
    .mission-section { padding: 32px 0 56px; }
    .mission-grid { display: grid; grid-template-columns: 1fr 1.45fr; gap: 20px; align-items: stretch; }
    .mission-main-card {
        background: #BBF7D0;
        border-radius: 22px;
        padding: 34px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        color: #064E3B;
    }
    .mission-main-card span { font-size: 11px; font-weight: 800; letter-spacing: 0.06em; text-transform: uppercase; }
    .mission-main-card h2 { font-size: 28px; font-weight: 800; line-height: 1.25; margin: 12px 0 auto; color: #0F172A; }
    .mission-main-card p { font-size: 14px; line-height: 1.65; color: #1E293B; margin-top: 28px; }

    .values-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .val-card { background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 18px; padding: 22px; position: relative; }
    .val-card.green { background: #0D5432; color: #FFFFFF; border-color: #0D5432; }
    .val-card.blue { background: #EFF6FF; border-color: #DBEAFE; }
    .val-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; }
    .val-ico { width: 34px; height: 34px; border-radius: 9px; background: #F1F5F9; color: #0D5432; display: flex; align-items: center; justify-content: center; font-size: 15px; }
    .val-card.green .val-ico { background: rgba(255,255,255,0.16); color: #FFFFFF; }
    .val-card.blue .val-ico { background: #FFFFFF; color: #1D4ED8; }
    .val-num { font-size: 11px; font-weight: 700; opacity: 0.5; }
    .val-card h4 { font-size: 15px; font-weight: 800; margin-bottom: 6px; }
    .val-card p { font-size: 12.5px; line-height: 1.55; color: #64748B; }
    .val-card.green p { color: #D1FAE5; }

    /* 5. CTA BANNER BAWAH */
    .about-cta {
        background: linear-gradient(135deg, #0D5432 0%, #093E24 100%);
        border-radius: 24px;
        padding: 48px 32px;
        text-align: center;
        color: #FFFFFF;
    }
    .about-cta h2 { font-size: 30px; font-weight: 800; line-height: 1.25; margin-bottom: 12px; }
    .about-cta h2 span { color: #FACC15; }
    .about-cta p { font-size: 14px; color: #D1FAE5; max-width: 520px; margin: 0 auto 26px; line-height: 1.6; }
    .cta-btn-group { display: flex; justify-content: center; gap: 12px; flex-wrap: wrap; }
    .btn-cta-outline {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.28);
        color: #FFFFFF;
        font-size: 13px;
        font-weight: 700;
        padding: 12px 22px;
        border-radius: 999px;
        text-decoration: none;
        transition: 0.2s;
    }
    .btn-cta-outline:hover { background: rgba(255, 255, 255, 0.2); }

    @media (max-width: 960px) {
        .about-hero, .mission-grid { grid-template-columns: 1fr; }
        .about-hero { padding: 32px 24px; }
        .steps-grid { grid-template-columns: 1fr; }
        .bridge-grid { grid-template-columns: 1fr; }
        .bridge-arrow { margin: 0 auto; transform: rotate(90deg); }
        .values-grid { grid-template-columns: 1fr; }
    }
</style>

<div class="about-page">
    <div class="container">
        <!-- 1. HERO BANNER -->
        <section class="about-hero">
            <div>
                <span class="about-badge">• TENTANG KAMI</span>
                <h1>Dari Sisa Pangan Jadi <span>Pakan, Bukan Sampah</span></h1>
                <p>
                    Food Rescue adalah Aplikasi Surplus Makanan yang menghubungkan pasar, resto, dan toko dengan peternak di Bandar Lampung, supaya sisa pangan yang masih layak diolah jadi pakan ternak dan tidak berakhir terbuang di TPA.
                </p>
                <a href="#cara-kerja" class="btn-hero-white">Lihat Cara Kerjanya ↓</a>
            </div>

            <div class="orbit-wrap">
                <div class="orbit-ring-1"></div>
                <div class="orbit-ring-2"></div>

                <div class="orbit-node node-top">
                    <div class="orbit-node-ico">🏪</div>
                    <span>Mitra Penyuplai</span>
                </div>
                <div class="orbit-node node-left">
                    <div class="orbit-node-ico">🐄</div>
                    <span>Peternak</span>
                </div>
                <div class="orbit-node node-right">
                    <div class="orbit-node-ico">📱</div>
                    <span>Aplikasi</span>
                </div>

                <div class="orbit-center">
                    <img src="{{ asset('images/logo-foodrescue.png') }}" alt="Logo FoodRescue">
                </div>
            </div>
        </section>

        <!-- 2. CARA KERJA FOOD RESCUE -->
        <section id="cara-kerja" class="steps-section">
            <div class="section-center-head">
                <h2>Cara Kerja Food Rescue</h2>
                <p>Langkah simpel menyelamatkan sisa pangan jadi pakan ternak, sambil menjaga lingkungan dan isi kantong peternak.</p>
            </div>

            <div class="steps-grid">
                <!-- Langkah 1 -->
                <article class="step-card card-dark-green">
                    <span class="step-num-bg">01</span>
                    <div>
                        <div class="step-ico">📱</div>
                        <div class="step-kicker">LANGKAH 1</div>
                        <h3>Unduh &amp; Daftar</h3>
                        <p>Unduh aplikasi Food Rescue, lalu daftar sebagai mitra penyuplai sisa pangan atau peternak pembeli.</p>
                    </div>
                    <div class="step-tags">
                        <span class="step-tag tag-yellow">Mitra Penjual</span>
                        <span class="step-tag tag-glass">Peternak Pembeli</span>
                    </div>
                </article>

                <!-- Langkah 2 -->
                <article class="step-card card-white">
                    <span class="step-num-bg">02</span>
                    <div>
                        <div class="step-ico">🔍</div>
                        <div class="step-kicker">LANGKAH 2</div>
                        <h3>Temukan Pakan Surplus</h3>
                        <p>Jelajahi katalog sisa pangan di sekitar Bandar Lampung, lalu filter menurut kategori pakan dan jarak.</p>
                    </div>
                    <div class="step-tags">
                        <span class="step-tag tag-soft">Sayur &amp; Buah</span>
                        <span class="step-tag tag-soft">Roti</span>
                        <span class="step-tag tag-soft">Nasi</span>
                    </div>
                </article>

                <!-- Langkah 3 -->
                <article class="step-card card-yellow">
                    <span class="step-num-bg">03</span>
                    <div>
                        <div class="step-ico">💬</div>
                        <div class="step-kicker">LANGKAH 3</div>
                        <h3>Pesan Lewat Aplikasi</h3>
                        <p>Cek stok dan kondisi bahan langsung ke penjual lewat fitur chat sebelum memesan.</p>
                    </div>
                    <div class="step-tags">
                        <span class="step-tag tag-dark">Opsional</span>
                    </div>
                </article>

                <!-- Langkah 4 -->
                <article class="step-card card-mint">
                    <span class="step-num-bg">04</span>
                    <div>
                        <div class="step-ico">🛒</div>
                        <div class="step-kicker">LANGKAH 4</div>
                        <h3>Pesan &amp; Checkout</h3>
                        <p>Tentukan jumlahnya dalam kg, lalu checkout untuk mengamankan pakanmu.</p>
                    </div>
                    <div class="step-tags">
                        <span class="qty-pill">− &nbsp; 2 kg &nbsp; +</span>
                    </div>
                </article>

                <!-- Langkah 5 -->
                <article class="step-card card-dark-green">
                    <span class="step-num-bg">05</span>
                    <div>
                        <div class="step-ico">🏁</div>
                        <div class="step-kicker">LANGKAH 5</div>
                        <h3>Ambil dengan Kode QR</h3>
                        <p>Datang ke lokasi sesuai waktu ambil, lalu tunjukkan kode QR pesananmu ke penjual.</p>
                    </div>
                    <div class="step-tags" style="justify-content:flex-end;">
                        <span style="background:#FFFFFF; color:#0F172A; padding:6px 10px; border-radius:10px; font-weight:800; font-size:12px;">⊞ QR Code</span>
                    </div>
                </article>

                <!-- Langkah 6 -->
                <article class="step-card card-blue-soft">
                    <span class="step-num-bg">06</span>
                    <div>
                        <div class="step-ico">🕒</div>
                        <div class="step-kicker">LANGKAH 6</div>
                        <h3>Pantau Riwayat Transaksi</h3>
                        <p>Lihat status pesananmu, dari yang sedang diproses sampai yang sudah selesai diambil.</p>
                    </div>
                    <div class="step-tags" style="font-size:11px; font-weight:700; color:#1D4ED8;">
                        <span>● Diproses</span>
                        <span style="color:#94A3B8;">──────</span>
                        <span style="color:#15803D;">● Selesai</span>
                    </div>
                </article>
            </div>
        </section>

        <!-- 3. SOLUSI KAMI -->
        <section class="bridge-section">
            <div class="bridge-kicker">SOLUSI KAMI</div>
            <div class="section-center-head" style="margin-bottom:28px;">
                <h2>Kami Jadi Jembatannya</h2>
            </div>

            <div class="bridge-grid">
                <div class="bridge-card">
                    <div class="bridge-ico">🏪</div>
                    <h3>Mitra Penyuplai</h3>
                    <p>Pasar, resto, dan toko mendaftarkan pangan layak olah yang tidak habis terjual.</p>
                </div>

                <div class="bridge-arrow">→</div>

                <div class="bridge-card center">
                    <div class="bridge-ico">📱</div>
                    <h3>Food Rescue</h3>
                    <p>Kami menyediakan katalog pakan untuk diakses peternak yang cocok.</p>
                </div>

                <div class="bridge-arrow">→</div>

                <div class="bridge-card">
                    <div class="bridge-ico">🌾</div>
                    <h3>Peternak</h3>
                    <p>Memesan, mengambil, lalu mengolahnya jadi pakan yang aman.</p>
                </div>
            </div>
        </section>

        <!-- 4. MISI & NILAI -->
        <section class="mission-section">
            <div class="mission-grid">
                <div class="mission-main-card">
                    <div>
                        <span>MISI &amp; NILAI</span>
                        <h2>Kesempatan Kedua untuk Sisa Pangan</h2>
                    </div>
                    <p>
                        Misi kami: memberi sisa pangan layak kesempatan kedua sebagai pakan ternak yang aman dan terjangkau.
                    </p>
                </div>

                <div class="values-grid">
                    <div class="val-card">
                        <div class="val-top">
                            <div class="val-ico">♻️</div>
                            <span class="val-num">01</span>
                        </div>
                        <h4>Nol Terbuang</h4>
                        <p>Setiap sisa pangan layak punya kesempatan kedua.</p>
                    </div>

                    <div class="val-card green">
                        <div class="val-top">
                            <div class="val-ico">🛡️</div>
                            <span class="val-num">02</span>
                        </div>
                        <h4>Aman untuk Ternak</h4>
                        <p>Panduan jelas mengenai kualitas bahan yang dijual.</p>
                    </div>

                    <div class="val-card blue">
                        <div class="val-top">
                            <div class="val-ico">🏷️</div>
                            <span class="val-num">03</span>
                        </div>
                        <h4>Terjangkau</h4>
                        <p>Alternatif pakan hemat untuk peternak lokal.</p>
                    </div>

                    <div class="val-card">
                        <div class="val-top">
                            <div class="val-ico">📋</div>
                            <span class="val-num">04</span>
                        </div>
                        <h4>Transparan</h4>
                        <p>Kami menjaga kejelasan kondisi pakan melalui foto dan catatan.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 5. CTA BANNER BAWAH -->
        <section class="about-cta">
            <h2>Mau Jadi Bagian dari<br><span>Gerakan Ini?</span></h2>
            <p>
                Bergabung sebagai mitra penyuplai atau peternak, dan bantu ubah sisa pangan di Bandar Lampung jadi pakan yang bermanfaat.
            </p>
            <div class="cta-btn-group">
                <a href="{{ url('/katalog') }}" class="btn-hero-white">Jadi Mitra Penyuplai →</a>
                <a href="{{ url('/#unduh-app') }}" class="btn-cta-outline">⬇ Unduh APK (Android)</a>
            </div>
        </section>
    </div>
</div>
@endsection