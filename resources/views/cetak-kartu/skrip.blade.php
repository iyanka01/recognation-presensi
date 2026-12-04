@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('cetakKartu', () => ({
            tipe: 'siswa',
            modeSiswa: 'kelas',
            modeGuru: 'semua',
            kelas: '',
            pilihanSiswa: '',
            siswa: [],
            tema: '',
            memuat: false,
            gagal: false,
            pesanSiswa: '',
            nomorPermintaan: 0,

            async muatSiswa() {
                const nomor = ++this.nomorPermintaan;
                this.pilihanSiswa = '';
                this.siswa = [];
                this.gagal = false;
                this.pesanSiswa = '';
                this.memuat = Boolean(this.kelas);
                if (!this.kelas) return;

                try {
                    const response = await fetch(this.$el.dataset.siswaUrl.replace('KELAS_ID', encodeURIComponent(this.kelas)), {
                        headers: { Accept: 'application/json' },
                    });
                    if (!response.ok) throw new Error('Gagal memuat siswa');
                    const siswa = await response.json();
                    if (nomor !== this.nomorPermintaan) return;
                    this.siswa = siswa;
                    if (!siswa.length) this.pesanSiswa = 'Belum ada siswa di kelas ini.';
                } catch {
                    if (nomor !== this.nomorPermintaan) return;
                    this.gagal = true;
                    this.pesanSiswa = 'Daftar siswa gagal dimuat.';
                } finally {
                    if (nomor === this.nomorPermintaan) this.memuat = false;
                }
            },
        }));
    });
</script>
@endpush
