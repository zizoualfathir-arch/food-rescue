document.addEventListener('DOMContentLoaded', function () {
    function refreshIcons() {
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    }

    const grid = document.getElementById('fr-product-grid');
    if (!grid) return;

    const products = JSON.parse(grid.dataset.products || '[]');
    const perPage = 12;

    const catMatchers = {
        'Ampas': p => (p.kategori + ' ' + p.nama).toLowerCase().includes('ampas') || p.nama.toLowerCase().includes('dedak'),
        'Sayur & Buah': p => (p.kategori + ' ' + p.nama).toLowerCase().includes('sayur') || (p.kategori + ' ' + p.nama).toLowerCase().includes('buah') || p.nama.toLowerCase().includes('wortel') || p.nama.toLowerCase().includes('sawi') || p.nama.toLowerCase().includes('kangkung') || p.nama.toLowerCase().includes('pepaya'),
        'Nasi & Dapur': p => (p.kategori + ' ' + p.nama).toLowerCase().includes('nasi') || (p.kategori + ' ' + p.nama).toLowerCase().includes('dapur'),
        'Campuran': p => (p.kategori + ' ' + p.nama).toLowerCase().includes('campur'),
        'Roti Kering': p => (p.kategori + ' ' + p.nama).toLowerCase().includes('roti')
    };

    const radiusDefs = {
        lt3:  { label: 'Radius < 3km',  ok: d => d < 3 },
        '5':  { label: 'Radius 5km',    ok: d => d <= 5 },
        '10': { label: 'Radius 10km',   ok: d => d <= 10 },
        '15': { label: 'Radius 15km',   ok: d => d <= 15 },
        gt20: { label: 'Radius > 20km', ok: d => d > 20 }
    };

    // State aktif (yang sudah diterapkan ke katalog)
    const appliedCats = new Set();
    let appliedRadius = null;
    let appliedBiaya = 'Semua';
    let appliedWaktu = 'Semua';

    // State draft (pilihan di sidebar sebelum klik "Terapkan Filter")
    const draftCats = new Set();
    let draftRadius = null;
    let draftBiaya = 'Semua';
    let draftWaktu = 'Semua';

    let searchQuery = '';
    let sortBy = 'newest';
    let currentPage = 1;

    const cards = Array.from(grid.querySelectorAll('.fr-card'));
    const catPills = Array.from(document.querySelectorAll('#fr-cat-pills .fr-pill'));
    const radiusPills = Array.from(document.querySelectorAll('#fr-radius-pills .fr-pill'));
    const biayaPills = Array.from(document.querySelectorAll('#fr-biaya-pills .fr-pill'));
    const waktuPills = Array.from(document.querySelectorAll('#fr-waktu-pills .fr-pill'));
    const searchInput = document.querySelector('input[name="q"]');

    function getHarga(p) {
        if (typeof p.harga_angka === 'number') return p.harga_angka;
        return parseInt(String(p.harga || '0').replace(/\D/g, ''), 10) || 0;
    }

    function getJarakKm(p) {
        if (typeof p.jarak_km === 'number' && !Number.isNaN(p.jarak_km)) {
            return p.jarak_km;
        }
        const parsed = parseFloat(String(p.jarak_km ?? '').replace(',', '.'));
        if (!Number.isNaN(parsed)) return parsed;

        const match = String(p.lokasi || '').match(/(\d+(?:[.,]\d+)?)\s*km/i);
        if (match) {
            return parseFloat(match[1].replace(',', '.'));
        }
        return 5.0;
    }

    function getWaktuKategori(p) {
        if (p.waktu_ambil) {
            const w = String(p.waktu_ambil).trim().toLowerCase();
            if (w === 'pagi' || w.includes('pagi')) return 'Pagi';
            if (w === 'siang' || w.includes('siang')) return 'Siang';
            if (w === 'sore' || w === 'malam' || w.includes('sore') || w.includes('malam')) return 'Sore';
        }

        const jamMatch = String(p.batas || '').match(/(\d{1,2})[:.](\d{2})/);
        if (jamMatch) {
            const jam = parseInt(jamMatch[1], 10);
            if (jam < 11) return 'Pagi';
            if (jam < 15) return 'Siang';
            return 'Sore';
        }

        return 'Siang';
    }

    function addChip(label, onRemove) {
        const chipsWrap = document.getElementById('fr-filter-chips');
        const chip = document.createElement('span');
        chip.className = 'fr-chip';
        chip.appendChild(document.createTextNode(label));

        const closeBtn = document.createElement('button');
        closeBtn.type = 'button';
        closeBtn.setAttribute('aria-label', 'Hapus filter ' + label);
        closeBtn.innerHTML = '<i data-lucide="x"></i>';
        closeBtn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            onRemove();
            currentPage = 1;
            render();
        });

        chip.appendChild(closeBtn);
        chipsWrap.appendChild(chip);
    }

    function syncDraftPills() {
        catPills.forEach(btn => {
            const catName = btn.dataset.cat;
            const active = draftCats.has(catName);
            btn.classList.toggle('is-active', active);
            btn.innerHTML = '';
            if (active) {
                const ico = document.createElement('i');
                ico.setAttribute('data-lucide', 'check');
                btn.appendChild(ico);
            }
            btn.appendChild(document.createTextNode(catName));
        });

        const badge = document.getElementById('fr-cat-badge');
        if (badge) {
            if (draftCats.size > 0) {
                badge.style.display = 'inline-block';
                badge.textContent = draftCats.size + ' Dipilih';
            } else {
                badge.style.display = 'none';
            }
        }

        radiusPills.forEach(btn => {
            const rKey = btn.dataset.radius;
            const active = draftRadius === rKey;
            btn.classList.toggle('is-active', active);
            const rawLabel = btn.dataset.label || btn.textContent.trim();
            btn.innerHTML = '';
            if (active) {
                const ico = document.createElement('i');
                ico.setAttribute('data-lucide', 'check');
                btn.appendChild(ico);
            }
            btn.appendChild(document.createTextNode(rawLabel));
        });

        biayaPills.forEach(btn => {
            btn.classList.toggle('is-active', btn.dataset.biaya === draftBiaya);
        });

        waktuPills.forEach(btn => {
            const wKey = btn.dataset.waktu;
            const active = draftWaktu === wKey;
            btn.classList.toggle('is-active', active);
            btn.innerHTML = '';
            if (active && wKey !== 'Semua') {
                const ico = document.createElement('i');
                ico.setAttribute('data-lucide', 'check');
                btn.appendChild(ico);
            }
            btn.appendChild(document.createTextNode(wKey));
        });

        refreshIcons();
    }

    function syncAppliedChips() {
        const chipsWrap = document.getElementById('fr-filter-chips');
        if (!chipsWrap) return;
        chipsWrap.innerHTML = '';

        appliedCats.forEach(cat => {
            addChip(cat, () => {
                appliedCats.delete(cat);
                draftCats.delete(cat);
            });
        });

        if (appliedRadius && radiusDefs[appliedRadius]) {
            const rKey = appliedRadius;
            addChip(radiusDefs[rKey].label, () => {
                appliedRadius = null;
                if (draftRadius === rKey) draftRadius = null;
            });
        }

        if (appliedBiaya !== 'Semua') {
            addChip('Biaya: ' + appliedBiaya, () => {
                appliedBiaya = 'Semua';
                draftBiaya = 'Semua';
            });
        }

        if (appliedWaktu !== 'Semua') {
            addChip('Waktu: ' + appliedWaktu, () => {
                appliedWaktu = 'Semua';
                draftWaktu = 'Semua';
            });
        }

        const hasAnyFilter =
            appliedCats.size > 0 ||
            Boolean(appliedRadius) ||
            appliedBiaya !== 'Semua' ||
            appliedWaktu !== 'Semua';

        const clearBtn = document.getElementById('fr-clear-filter-btn');
        if (clearBtn) {
            clearBtn.style.display = hasAnyFilter ? 'inline-flex' : 'none';
        }
    }

    function renderPagination(totalPages) {
        const pageInfo = document.getElementById('fr-page-info');
        const btnsWrap = document.getElementById('fr-page-btns');
        if (!pageInfo || !btnsWrap) return;

        pageInfo.innerHTML = 'Menampilkan halaman <strong>' + currentPage + '</strong> dari <strong>' + Math.max(1, totalPages) + '</strong>';
        btnsWrap.innerHTML = '';

        const prevBtn = document.createElement('button');
        prevBtn.type = 'button';
        prevBtn.className = 'fr-page-btn';
        prevBtn.innerHTML = '<i data-lucide="chevron-left"></i>';
        prevBtn.disabled = currentPage <= 1;
        prevBtn.addEventListener('click', () => {
            if (currentPage > 1) {
                currentPage--;
                render();
            }
        });
        btnsWrap.appendChild(prevBtn);

        for (let p = 1; p <= Math.max(1, totalPages); p++) {
            const pBtn = document.createElement('button');
            pBtn.type = 'button';
            pBtn.className = 'fr-page-btn' + (p === currentPage ? ' is-active' : '');
            pBtn.textContent = String(p);
            pBtn.addEventListener('click', () => {
                currentPage = p;
                render();
            });
            btnsWrap.appendChild(pBtn);
        }

        const nextBtn = document.createElement('button');
        nextBtn.type = 'button';
        nextBtn.className = 'fr-page-btn';
        nextBtn.innerHTML = '<i data-lucide="chevron-right"></i>';
        nextBtn.disabled = currentPage >= totalPages;
        nextBtn.addEventListener('click', () => {
            if (currentPage < totalPages) {
                currentPage++;
                render();
            }
        });
        btnsWrap.appendChild(nextBtn);
    }

    function render() {
        let filtered = products
            .map((p, idx) => ({ p, idx }))
            .filter(({ p }) => {
                if (appliedCats.size > 0) {
                    const matched = Array.from(appliedCats).some(cat => {
                        const fn = catMatchers[cat];
                        return fn ? fn(p) : (p.kategori || '').toLowerCase().includes(cat.toLowerCase());
                    });
                    if (!matched) return false;
                }

                if (appliedRadius && radiusDefs[appliedRadius]) {
                    const dist = getJarakKm(p);
                    if (!radiusDefs[appliedRadius].ok(dist)) return false;
                }

                const hargaVal = getHarga(p);
                if (appliedBiaya === 'Donasi Gratis' && hargaVal > 0) return false;
                if (appliedBiaya === 'Murah' && hargaVal <= 0) return false;

                if (appliedWaktu !== 'Semua' && getWaktuKategori(p) !== appliedWaktu) {
                    return false;
                }

                if (searchQuery) {
                    const hay = (p.nama + ' ' + p.kategori + ' ' + p.lokasi).toLowerCase();
                    if (!hay.includes(searchQuery)) return false;
                }

                return true;
            });

        if (sortBy === 'oldest') {
            filtered.sort((a, b) => b.idx - a.idx);
        } else {
            filtered.sort((a, b) => a.idx - b.idx);
        }

        const totalFiltered = filtered.length;
        const totalPages = Math.max(1, Math.ceil(totalFiltered / perPage));
        if (currentPage > totalPages) currentPage = totalPages;

        const start = (currentPage - 1) * perPage;
        const pageItems = filtered.slice(start, start + perPage);
        const pageIndexSet = new Set(pageItems.map(item => item.idx));

        cards.forEach(card => {
            const idx = Number(card.dataset.index);
            card.style.display = pageIndexSet.has(idx) ? '' : 'none';
        });

        pageItems.forEach(item => {
            if (cards[item.idx]) {
                grid.appendChild(cards[item.idx]);
            }
        });

        const shownCountEl = document.getElementById('fr-shown-count');
        if (shownCountEl) shownCountEl.textContent = String(totalFiltered);

        const emptyStateEl = document.getElementById('fr-empty-state');
        if (emptyStateEl) emptyStateEl.style.display = totalFiltered === 0 ? 'block' : 'none';

        syncDraftPills();
        syncAppliedChips();
        renderPagination(totalPages);
        refreshIcons();
    }

    function applyDraftFilters() {
        appliedCats.clear();
        draftCats.forEach(cat => appliedCats.add(cat));
        appliedRadius = draftRadius;
        appliedBiaya = draftBiaya;
        appliedWaktu = draftWaktu;
        currentPage = 1;
        render();
    }

    function resetAll() {
        appliedCats.clear();
        appliedRadius = null;
        appliedBiaya = 'Semua';
        appliedWaktu = 'Semua';

        draftCats.clear();
        draftRadius = null;
        draftBiaya = 'Semua';
        draftWaktu = 'Semua';

        currentPage = 1;
        render();
    }

    catPills.forEach(btn => {
        btn.addEventListener('click', function () {
            const cat = this.dataset.cat;
            if (draftCats.has(cat)) {
                draftCats.delete(cat);
            } else {
                draftCats.add(cat);
            }
            syncDraftPills();
        });
    });

    radiusPills.forEach(btn => {
        btn.addEventListener('click', function () {
            const r = this.dataset.radius;
            draftRadius = draftRadius === r ? null : r;
            syncDraftPills();
        });
    });

    biayaPills.forEach(btn => {
        btn.addEventListener('click', function () {
            draftBiaya = this.dataset.biaya;
            syncDraftPills();
        });
    });

    waktuPills.forEach(btn => {
        btn.addEventListener('click', function () {
            draftWaktu = this.dataset.waktu;
            syncDraftPills();
        });
    });

    const clearBtn = document.getElementById('fr-clear-filter-btn');
    if (clearBtn) clearBtn.addEventListener('click', resetAll);

    const applyBtn = document.getElementById('fr-apply-btn');
    if (applyBtn) {
        applyBtn.addEventListener('click', function () {
            applyDraftFilters();
            const mainArea = document.getElementById('fr-main-area');
            if (mainArea) mainArea.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    }

    const sortSelect = document.getElementById('fr-sort-select');
    if (sortSelect) {
        sortSelect.addEventListener('change', function (e) {
            sortBy = e.target.value;
            currentPage = 1;
            render();
        });
    }

    if (searchInput) {
        searchQuery = searchInput.value.trim().toLowerCase();
        searchInput.addEventListener('input', function (e) {
            searchQuery = e.target.value.trim().toLowerCase();
            currentPage = 1;
            render();
        });
        const form = searchInput.closest('form');
        if (form && window.location.pathname.includes('/katalog')) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                searchQuery = searchInput.value.trim().toLowerCase();
                currentPage = 1;
                render();
            });
        }
    }

    render();
});