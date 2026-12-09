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

    const selectedCats = new Set();
    let selectedRadius = null;
    let selectedBiaya = 'Semua';
    let selectedWaktu = 'Semua';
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

    function syncPillStates() {
        catPills.forEach(btn => {
            const catName = btn.dataset.cat;
            const active = selectedCats.has(catName);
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
        if (selectedCats.size > 0) {
            badge.style.display = 'inline-block';
            badge.textContent = selectedCats.size + ' Dipilih';
        } else {
            badge.style.display = 'none';
        }

        radiusPills.forEach(btn => {
            const rKey = btn.dataset.radius;
            const active = selectedRadius === rKey;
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
            btn.classList.toggle('is-active', btn.dataset.biaya === selectedBiaya);
        });

        waktuPills.forEach(btn => {
            btn.classList.toggle('is-active', btn.dataset.waktu === selectedWaktu);
        });

        const chipsWrap = document.getElementById('fr-filter-chips');
        chipsWrap.innerHTML = '';

        selectedCats.forEach(cat => {
            addChip(cat, () => selectedCats.delete(cat));
        });
        if (selectedRadius && radiusDefs[selectedRadius]) {
            addChip(radiusDefs[selectedRadius].label, () => { selectedRadius = null; });
        }
        if (selectedBiaya !== 'Semua') {
            addChip('Biaya: ' + selectedBiaya, () => { selectedBiaya = 'Semua'; });
        }
        if (selectedWaktu !== 'Semua') {
            addChip('Waktu: ' + selectedWaktu, () => { selectedWaktu = 'Semua'; });
        }

        const hasAnyFilter = selectedCats.size > 0 || Boolean(selectedRadius) || selectedBiaya !== 'Semua' || selectedWaktu !== 'Semua';
        document.getElementById('fr-clear-filter-btn').style.display = hasAnyFilter ? 'inline-flex' : 'none';
    }

    function renderPagination(totalPages) {
        const pageInfo = document.getElementById('fr-page-info');
        const btnsWrap = document.getElementById('fr-page-btns');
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
                if (selectedCats.size > 0) {
                    const matched = Array.from(selectedCats).some(cat => {
                        const fn = catMatchers[cat];
                        return fn ? fn(p) : (p.kategori || '').toLowerCase().includes(cat.toLowerCase());
                    });
                    if (!matched) return false;
                }

                if (selectedRadius && radiusDefs[selectedRadius]) {
                    const dist = typeof p.jarak_km === 'number' ? p.jarak_km : 5.0;
                    if (!radiusDefs[selectedRadius].ok(dist)) return false;
                }

                const hargaVal = getHarga(p);
                if (selectedBiaya === 'Donasi Gratis' && hargaVal > 0) return false;
                if (selectedBiaya === 'Murah' && hargaVal <= 0) return false;

                if (selectedWaktu !== 'Semua' && (p.waktu_ambil || 'Sore') !== selectedWaktu) {
                    return false;
                }

                if (searchQuery) {
                    const hay = (p.nama + ' ' + p.kategori + ' ' + p.lokasi).toLowerCase();
                    if (!hay.includes(searchQuery)) return false;
                }

                return true;
            });

        if (sortBy === 'asc') {
            filtered.sort((a, b) => getHarga(a.p) - getHarga(b.p));
        } else if (sortBy === 'desc') {
            filtered.sort((a, b) => getHarga(b.p) - getHarga(a.p));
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

        document.getElementById('fr-shown-count').textContent = String(totalFiltered);
        document.getElementById('fr-empty-state').style.display = totalFiltered === 0 ? 'block' : 'none';

        syncPillStates();
        renderPagination(totalPages);
        refreshIcons();
    }

    function resetAll() {
        selectedCats.clear();
        selectedRadius = null;
        selectedBiaya = 'Semua';
        selectedWaktu = 'Semua';
        currentPage = 1;
        render();
    }

    catPills.forEach(btn => {
        btn.addEventListener('click', function () {
            const cat = this.dataset.cat;
            if (selectedCats.has(cat)) {
                selectedCats.delete(cat);
            } else {
                selectedCats.add(cat);
            }
            currentPage = 1;
            render();
        });
    });

    radiusPills.forEach(btn => {
        btn.addEventListener('click', function () {
            const r = this.dataset.radius;
            selectedRadius = selectedRadius === r ? null : r;
            currentPage = 1;
            render();
        });
    });

    biayaPills.forEach(btn => {
        btn.addEventListener('click', function () {
            selectedBiaya = this.dataset.biaya;
            currentPage = 1;
            render();
        });
    });

    waktuPills.forEach(btn => {
        btn.addEventListener('click', function () {
            selectedWaktu = this.dataset.waktu;
            currentPage = 1;
            render();
        });
    });

    document.getElementById('fr-clear-filter-btn').addEventListener('click', resetAll);
    document.getElementById('fr-apply-btn').addEventListener('click', function () {
        render();
        document.getElementById('fr-main-area').scrollIntoView({ behavior: 'smooth', block: 'start' });
    });

    document.getElementById('fr-sort-select').addEventListener('change', function (e) {
        sortBy = e.target.value;
        currentPage = 1;
        render();
    });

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