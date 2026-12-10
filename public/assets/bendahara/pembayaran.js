const formPembayaran = document.querySelector('[data-form-pembayaran]');
if (formPembayaran) {
    const tagihan = Array.from(formPembayaran.querySelectorAll('[data-nominal]'));
    const totalTampilan = formPembayaran.querySelector('[data-total-pembayaran]');
    const simpan = formPembayaran.querySelector('button[type="submit"]');
    const rupiah = new Intl.NumberFormat('id-ID');
    const jumlahTampilan = formPembayaran.querySelector('[data-jumlah-tagihan]');
    const metode = formPembayaran.querySelector('[name="metode"]');
    const detailTransfer = formPembayaran.querySelector('[data-detail-transfer]');

    const hitungTotal = () => {
        const dipilih = tagihan.filter(pilihan => pilihan.checked);
        const total = dipilih.reduce((jumlah, pilihan) => jumlah + Number(pilihan.dataset.nominal), 0);
        jumlahTampilan.textContent = dipilih.length ? dipilih.length + ' tagihan dipilih' : 'Belum ada tagihan dipilih';
        totalTampilan.textContent = 'Rp' + rupiah.format(total);
        simpan.disabled = total === 0;
    };

    tagihan.forEach(pilihan => pilihan.addEventListener('change', hitungTotal));
    const tampilkanTransfer = () => {
        detailTransfer.hidden = metode.value !== 'transfer';
    };
    metode.addEventListener('change', tampilkanTransfer);
    tampilkanTransfer();
    hitungTotal();
}
