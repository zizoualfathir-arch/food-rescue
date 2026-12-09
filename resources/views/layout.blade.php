<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'FoodRescue - Sisa Pangan Jadi Pakan')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        html {
            scroll-behavior: smooth;
        }
        .brand-logo-img {
            width: 34px;
            height: 34px;
            object-fit: contain;
            border-radius: 8px;
            display: block;
        }
        .search-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .search-icon svg.lucide {
            width: 15px;
            height: 15px;
            color: #64748b;
        }
        /* Styling khusus tombol Login Admin agar serasi dengan navbar bawaan */
        .btn-admin-outline {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 8px 16px;
            border: 1.5px solid #134E2B;
            border-radius: 999px;
            background-color: #ffffff;
            color: #134E2B;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.2s ease;
            white-space: nowrap;
        }
        .btn-admin-outline svg.lucide {
            width: 15px;
            height: 15px;
            flex-shrink: 0;
        }
        .btn-admin-outline:hover {
            background-color: #F0FDF4;
            color: #0e3b20;
        }
        .footer-contact-list li {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .footer-contact-list li svg.lucide {
            width: 15px;
            height: 15px;
            flex-shrink: 0;
        }
        .social-circle {
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .social-circle svg,
        .social-circle svg.lucide {
            width: 16px;
            height: 16px;
        }

        /* Navbar Mobile (Default Desktop disembunyikan) */
        .mobile-menu-btn,
        .mobile-nav-panel {
            display: none;
        }

        @media (max-width: 860px) {
            .nav-links,
            .nav-actions {
                display: none !important;
            }
            .nav-inner {
                display: flex;
                align-items: center;
                justify-content: space-between;
            }
            .mobile-menu-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 40px;
                height: 40px;
                border: 1px solid #e2e8f0;
                border-radius: 10px;
                background: #ffffff;
                color: #134E2B;
                cursor: pointer;
                flex-shrink: 0;
            }
            .mobile-menu-btn:hover {
                background: #f0fdf4;
            }
            .mobile-menu-btn svg.lucide {
                width: 20px;
                height: 20px;
            }
            .mobile-nav-panel.open {
                display: flex;
                flex-direction: column;
                gap: 8px;
                padding: 14px 20px 20px;
                background: #ffffff;
                border-top: 1px solid #e5e7eb;
                box-shadow: 0 10px 20px rgba(15, 23, 42, 0.06);
            }
            .mobile-search {
                display: flex;
                align-items: center;
                gap: 8px;
                padding: 9px 14px;
                border: 1px solid #e2e8f0;
                border-radius: 999px;
                background: #f8fafc;
                margin-bottom: 4px;
            }
            .mobile-search input {
                width: 100%;
                border: none;
                outline: none;
                background: transparent;
                font-family: inherit;
                font-size: 13px;
                color: #0f172a;
            }
            .mobile-nav-link {
                padding: 10px 12px;
                border-radius: 10px;
                color: #1e293b;
                font-size: 14px;
                font-weight: 600;
                text-decoration: none;
            }
            .mobile-nav-link:hover,
            .mobile-nav-link.active {
                background: #f0fdf4;
                color: #134E2B;
            }
            .mobile-nav-actions {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 10px;
                margin-top: 6px;
                padding-top: 12px;
                border-top: 1px solid #f1f5f9;
            }
            .mobile-nav-actions .btn-primary-sm {
                text-align: center;
                justify-content: center;
                padding: 10px 12px;
            }
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <header class="navbar">
        <div class="container nav-inner">
            <a href="{{ url('/') }}" class="brand">
                <img src="{{ asset('images/logo-foodrescue.png') }}" alt="Logo FoodRescue" class="brand-logo-img">
                <span class="brand-text">Food<strong>Rescue</strong></span>
            </a>

            <nav class="nav-links">
                <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">Beranda</a>
                <a href="{{ url('/katalog') }}" class="{{ request()->is('katalog*') ? 'active' : '' }}">Katalog Pakan</a>
                <a href="{{ url('/tentang-kami') }}" class="{{ request()->is('tentang-kami*') ? 'active' : '' }}">Tentang Kami</a>
            </nav>

            <div class="nav-actions">
                @unless (request()->is('tentang*'))
                    <form action="{{ url('/katalog') }}" method="GET" class="nav-search">
                        <span class="search-icon"><i data-lucide="search"></i></span>
                        <input type="text" name="q" placeholder="Cari pakan, sayur afkir...">
                    </form>
                @endunless
                <a href="{{ url('/#unduh-app') }}" onclick="const el = document.getElementById('unduh-app'); if (el) { el.scrollIntoView({ behavior: 'smooth' }); return false; }" class="btn btn-primary-sm">Unduh Aplikasi</a>
                <a href="{{ url('/admin/dashboard') }}" class="btn-admin-outline">
                    <i data-lucide="log-in"></i> Login Admin
                </a>
            </div>

            <button type="button" class="mobile-menu-btn" id="mobile-menu-btn" aria-label="Buka menu" aria-expanded="false">
                <i data-lucide="menu"></i>
            </button>
        </div>

        <!-- DRAWER MENU MOBILE -->
        <div class="mobile-nav-panel" id="mobile-nav-panel">
            @unless (request()->is('tentang*'))
                <form action="{{ url('/katalog') }}" method="GET" class="mobile-search">
                    <span class="search-icon"><i data-lucide="search"></i></span>
                    <input type="text" name="q" placeholder="Cari pakan, sayur afkir...">
                </form>
            @endunless

            <a href="{{ url('/') }}" class="mobile-nav-link {{ request()->is('/') ? 'active' : '' }}">Beranda</a>
            <a href="{{ url('/katalog') }}" class="mobile-nav-link {{ request()->is('katalog*') ? 'active' : '' }}">Katalog Pakan</a>
            <a href="{{ url('/tentang-kami') }}" class="mobile-nav-link {{ request()->is('tentang-kami*') ? 'active' : '' }}">Tentang Kami</a>

            <div class="mobile-nav-actions">
                <a href="{{ url('/#unduh-app') }}" id="mobile-unduh-link" class="btn btn-primary-sm">Unduh Aplikasi</a>
                <a href="{{ url('/admin/dashboard') }}" class="btn-admin-outline">
                    <i data-lucide="log-in"></i> Login Admin
                </a>
            </div>
        </div>
    </header>

    <!-- KONTEN UTAMA -->
    <main>
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container footer-grid">
            <div class="footer-brand">
                <a href="{{ url('/') }}" class="brand brand-light">
                    <img src="{{ asset('images/logo-foodrescue.png') }}" alt="Logo FoodRescue" class="brand-logo-img" style="background:#ffffff; padding:3px;">
                    <span class="brand-text">Food<strong>Rescue</strong></span>
                </a>
                <p>
                    Platform penyelamatan sisa pangan di Bandar Lampung yang menghubungkan pasar, toko, dan resto dengan peternak lokal agar sisa pangan layak tidak terbuang ke TPA.
                </p>
            </div>

            <div class="footer-col">
                <h4>TAUTAN CEPAT</h4>
                <ul>
                    <li><a href="{{ url('/') }}">Beranda</a></li>
                    <li><a href="{{ url('/tentang-kami#cara-kerja-tentang') }}">Cara Kerja</a></li>
                    <li><a href="{{ url('/katalog') }}">Katalog Pakan</a></li>
                    <li><a href="{{ url('/tentang-kami') }}">Tentang Kami</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>KATEGORI PAKAN</h4>
                <ul>
                    <li><a href="{{ url('/katalog') }}">Sayur &amp; Buah Afkir</a></li>
                    <li><a href="{{ url('/katalog') }}">Ampas &amp; Hasil Olahan</a></li>
                    <li><a href="{{ url('/katalog') }}">Roti &amp; Bakery</a></li>
                    <li><a href="{{ url('/katalog') }}">Limbah Dapur</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>HUBUNGI KAMI</h4>
                <p class="footer-contact-desc">Punya pertanyaan atau ingin bergabung menjadi mitra penyuplai?</p>
                <ul class="footer-contact-list">
                    <li><i data-lucide="mail"></i> halo@foodrescue.id</li>
                    <li><i data-lucide="map-pin"></i> Bandar Lampung, Indonesia</li>
                </ul>
                <div class="footer-socials">
                    <a href="https://www.instagram.com/food_rescuee?avpt=MXhsaWt3ZWN0cnJrZw==" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="social-circle ig">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect width="20" height="20" x="2" y="2" rx="5" ry="5"></rect>
                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                            <line x1="17.5" x2="17.51" y1="6.5" y2="6.5"></line>
                        </svg>
                    </a>
                    <a href="https://wa.me/+62 895-1063-7836" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" class="social-circle wa"><i data-lucide="message-circle"></i></a>
                </div>
            </div>
        </div>

        <div class="container footer-bottom">
            <p>&copy; 2026 Food Rescue. Proyek Mahasiswa Bandar Lampung.</p>
            <div class="footer-legal">
                <a href="#">Kebijakan Privasi</a>
                <a href="#">Syarat &amp; Ketentuan</a>
                <a href="#">Pedoman Keamanan Pakan</a>
            </div>
        </div>
    </footer>

    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>