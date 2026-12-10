const formKatalog = document.querySelector('[data-form-katalog]');
if (formKatalog) {
    const jenis = formKatalog.elements.katalog_jenis;
    const nama = formKatalog.elements.nama;
    const rencana = formKatalog.querySelector('[data-rencana-spp]');
    const khususSpp = formKatalog.querySelectorAll('[data-khusus-spp]');
    const labelNominal = formKatalog.querySelector('[data-label-nominal]');
    const simpan = formKatalog.querySelector('[data-simpan-katalog]');

    function pilihJenis() {
        const spp = jenis.value === 'spp';
        formKatalog.action = spp ? formKatalog.dataset.spp : formKatalog.dataset.iuran;
        nama.closest('[data-nama-iuran]').hidden = spp;
        nama.disabled = spp;
        rencana.hidden = !spp;
        khususSpp.forEach(kolom => { kolom.disabled = !spp; });
        labelNominal.textContent = spp ? 'Nominal per bulan (Rp)' : 'Nominal per siswa (Rp)';
        simpan.textContent = spp ? 'Simpan dan Aktifkan SPP' : 'Simpan dan Siapkan Tagihan';
    }

    jenis.addEventListener('change', pilihJenis);
    pilihJenis();
}
