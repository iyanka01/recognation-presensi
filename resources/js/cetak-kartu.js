const SKALA_PNG = 4;
const GAMBAR_KARTU = '.foto-kartu, .logo-sekolah, .tema-kartu';

// Crop from the original image at export resolution before html2canvas draws it.
function rasterGambarKartu(kartu, clone) {
    const sumber = kartu.querySelectorAll(GAMBAR_KARTU);
    clone.querySelectorAll(GAMBAR_KARTU).forEach((gambar, index) => {
        const asli = sumber[index];
        if (!asli.naturalWidth || !asli.naturalHeight) return;

        const style = getComputedStyle(asli);
        const kotak = asli.getBoundingClientRect();
        const lebar = kotak.width - parseFloat(style.paddingLeft) - parseFloat(style.paddingRight);
        const tinggi = kotak.height - parseFloat(style.paddingTop) - parseFloat(style.paddingBottom);
        const kanvas = gambar.ownerDocument.createElement('canvas');
        kanvas.className = gambar.className;
        kanvas.width = Math.max(1, Math.round(lebar * SKALA_PNG));
        kanvas.height = Math.max(1, Math.round(tinggi * SKALA_PNG));

        const rasioLebar = kanvas.width / asli.naturalWidth;
        const rasioTinggi = kanvas.height / asli.naturalHeight;
        const rasio = style.objectFit === 'contain' ? Math.min(rasioLebar, rasioTinggi) : Math.max(rasioLebar, rasioTinggi);
        const lebarGambar = asli.naturalWidth * rasio;
        const tinggiGambar = asli.naturalHeight * rasio;
        const [posisiX, posisiY] = style.objectPosition.split(' ').map(nilai => parseFloat(nilai) / 100);
        const ctx = kanvas.getContext('2d');
        ctx.imageSmoothingQuality = 'high';
        ctx.drawImage(asli, (kanvas.width - lebarGambar) * posisiX, (kanvas.height - tinggiGambar) * posisiY, lebarGambar, tinggiGambar);
        gambar.replaceWith(kanvas);
    });
}

async function buatPng(kartu, html2canvas) {
    const tema = kartu.querySelector('.tema-kartu');
    if (tema && !tema.naturalWidth) {
        throw new Error('Tema tidak dapat dimuat.');
    }

    const canvas = await html2canvas(kartu, {
        scale: SKALA_PNG,
        logging: false,
        useCORS: true,
        backgroundColor: null,
        ignoreElements: (element) => element.classList.contains('id-card') && element !== kartu,
        onclone: (_, clone) => rasterGambarKartu(kartu, clone),
    });

    try {
        return await new Promise((resolve, reject) => {
            canvas.toBlob((blob) => {
                if (blob) resolve(blob);
                else reject(new Error('Gambar PNG tidak dapat dibuat.'));
            }, 'image/png');
        });
    } finally {
        canvas.width = 0;
        canvas.height = 0;
    }
}

function namaPng(kartu, nomor = '') {
    const nama = kartu.dataset.namaKartu.trim().replace(/[^\p{L}\p{N}]+/gu, '-').replace(/^-+|-+$/g, '').slice(0, 80);
    return `kartu-id-${nomor}${nama || 'pemilik'}.png`;
}

function unduhFile(blob, nama) {
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = nama;
    document.body.append(link);
    link.click();
    link.remove();
    setTimeout(() => URL.revokeObjectURL(url), 30_000);
}

window.addEventListener('load', () => {
    const cetak = document.getElementById('cetak-sekarang');
    const unduh = document.getElementById('unduh-kartu');
    const status = document.getElementById('status-cetak');
    const kartu = [...document.querySelectorAll('.id-card')];

    function tampilkanPesan(pesan, gagal = false) {
        status.toggleAttribute('data-error', gagal);
        status.textContent = pesan;
        status.hidden = !pesan;
    }

    if (typeof window.QRCode !== 'function') {
        tampilkanPesan('Kode QR gagal dimuat. Muat ulang halaman sebelum mencetak atau mengunduh.', true);
        return;
    }

    for (const node of document.querySelectorAll('[data-kode-qr]')) {
        new window.QRCode(node, {
            text: node.dataset.kodeQr,
            width: 76 * SKALA_PNG,
            height: 76 * SKALA_PNG,
            colorDark: '#0f172a',
            colorLight: '#ffffff',
            correctLevel: window.QRCode.CorrectLevel.H,
        });
    }

    cetak.disabled = false;
    cetak.addEventListener('click', () => window.print());
    unduh.disabled = false;
    unduh.addEventListener('click', async () => {
        unduh.disabled = true;
        tampilkanPesan('Menyiapkan gambar kartu…');
        try {
            const { default: html2canvas } = await import('html2canvas');
            if (unduh.dataset.zip === '1') {
                const { default: JSZip } = await import('jszip');
                const zip = new JSZip();
                for (const [index, item] of kartu.entries()) {
                    tampilkanPesan(`Menyiapkan kartu ${index + 1} dari ${kartu.length}…`);
                    zip.file(namaPng(item, `${index + 1}-`), await buatPng(item, html2canvas));
                }
                unduhFile(await zip.generateAsync({ type: 'blob' }), 'kartu-id.zip');
            } else {
                unduhFile(await buatPng(kartu[0], html2canvas), namaPng(kartu[0]));
            }
            tampilkanPesan('');
        } catch (error) {
            tampilkanPesan('Kartu gagal diunduh. Muat ulang halaman, lalu coba lagi.', true);
            console.error(error);
        } finally {
            unduh.disabled = false;
        }
    });
});
