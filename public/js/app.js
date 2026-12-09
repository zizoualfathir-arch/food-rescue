document.addEventListener('DOMContentLoaded', function () {
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

    const menuBtn = document.getElementById('mobile-menu-btn');
    const navPanel = document.getElementById('mobile-nav-panel');
    const unduhMobile = document.getElementById('mobile-unduh-link');

    if (menuBtn && navPanel) {
        menuBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            const isOpen = navPanel.classList.toggle('open');
            menuBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });

        document.addEventListener('click', function (e) {
            if (!navPanel.contains(e.target) && !menuBtn.contains(e.target)) {
                navPanel.classList.remove('open');
                menuBtn.setAttribute('aria-expanded', 'false');
            }
        });
    }

    if (unduhMobile) {
        unduhMobile.addEventListener('click', function (e) {
            const el = document.getElementById('unduh-app');
            if (el) {
                e.preventDefault();
                navPanel.classList.remove('open');
                if (menuBtn) {
                    menuBtn.setAttribute('aria-expanded', 'false');
                }
                el.scrollIntoView({ behavior: 'smooth' });
            }
        });
    }
});