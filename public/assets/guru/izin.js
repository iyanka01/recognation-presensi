function openIzinModal() {
    document.getElementById('modal-pengajuan-izin').classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
}
function closeIzinModal() {
    document.getElementById('modal-pengajuan-izin').classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
}
function previewFileName(input) {
    if (input.files && input.files[0]) {
        document.getElementById('file-label').innerText = 'File: ' + input.files[0].name;
    }
}

const izinModal = document.getElementById('modal-pengajuan-izin');
if (izinModal.dataset.open === 'true') {
    openIzinModal();
}
