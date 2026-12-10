const halamanKuitansi = document.querySelector('.halaman-kuitansi');
if (halamanKuitansi) {
    halamanKuitansi.querySelectorAll('[data-cetak-kuitansi]').forEach(tombol => {
        tombol.addEventListener('click', () => {
            const termal = tombol.dataset.cetakKuitansi === 'termal';
            const lebar = document.getElementById('lebar-termal')?.value === '80' ? '80' : '58';
            halamanKuitansi.setAttribute('data-format-cetak', termal ? 'termal-' + lebar : 'a5');
            window.print();
        });
    });
}
