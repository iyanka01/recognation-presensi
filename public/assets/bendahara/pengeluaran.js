const pengeluaran = document.querySelector('[data-form-pengeluaran]');
if (pengeluaran) {
    const nominal = pengeluaran.querySelector('[name="nominal"]');
    const total = pengeluaran.querySelector('[data-total-pengeluaran]');
    const rupiah = new Intl.NumberFormat('id-ID');
    const perbarui = () => {
        const jumlah = pengeluaran.querySelectorAll('input[name="guru_ids[]"]:checked').length;
        total.textContent = 'Rp' + rupiah.format(Number(nominal.value) * Math.max(1, jumlah));
    };
    pengeluaran.addEventListener('input', perbarui);
    perbarui();
}
