<div class="siswa-presensi-tab" role="group" aria-label="Jenis riwayat presensi">
    <button type="button" @click="tab = 'harian'" :aria-pressed="tab === 'harian'" aria-controls="rekap-harian">Harian</button>
    <button type="button" @click="tab = 'mapel'" :aria-pressed="tab === 'mapel'" aria-controls="rekap-ekbm">E-KBM</button>
</div>
