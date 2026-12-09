function gantiFoto(src, btn) {
    const mainImg = document.getElementById('main-detail-img');
    if (mainImg) {
        mainImg.src = src;
    }
    document.querySelectorAll('.thumb-btn').forEach(b => b.classList.remove('active'));
    if (btn) {
        btn.classList.add('active');
    }
}