document.querySelectorAll('[data-dialog-buka]').forEach(button => {
    const dialog = document.getElementById(button.dataset.dialogBuka);
    if (!dialog) return;
    button.addEventListener('click', () => dialog.showModal());
    dialog.querySelectorAll('[data-dialog-tutup]').forEach(tutup => tutup.addEventListener('click', () => {
        dialog.close();
        if (tutup.dataset.dialogLanjut) document.getElementById(tutup.dataset.dialogLanjut)?.showModal();
    }));
    const bukaDariTautan = () => {
        if (button.id && window.location.hash === '#' + button.id && !dialog.open) dialog.showModal();
    };
    window.addEventListener('hashchange', bukaDariTautan);
    if (dialog.hasAttribute('data-dialog-error') || dialog.hasAttribute('data-dialog-awal')) dialog.showModal();
    bukaDariTautan();
});
document.querySelectorAll('[data-konfirmasi-hapus]').forEach(form => {
    form.addEventListener('submit', event => {
        if (!window.confirm(form.dataset.konfirmasiHapus)) event.preventDefault();
    });
});
