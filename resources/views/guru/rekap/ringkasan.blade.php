<section class="guru-rekap-ringkasan" aria-labelledby="guru-rekap-status">
    <h2 id="guru-rekap-status">Ringkasan status</h2>
    <dl>
        @foreach([
            'hadir' => 'Hadir',
            'terlambat' => 'Terlambat',
            'izin' => 'Izin',
            'sakit' => 'Sakit',
            'dispensasi' => 'Dispensasi',
            'dinas_luar' => 'Dinas Luar',
            'alpa' => 'Alpa',
        ] as $status => $label)
            <div><dt>{{ $label }}</dt><dd>{{ $rekap[$status] }} hari</dd></div>
        @endforeach
    </dl>
    <div class="guru-rekap-persentase">
        <div class="guru-rekap-cincin" style="--hadir: {{ max(0, min(100, $rekap['persen'])) }}%" aria-hidden="true">
            <span>{{ number_format($rekap['persen'], 1, ',', '.') }}%</span>
        </div>
        <p><strong>Persentase Hadir</strong><br><span>{{ number_format($rekap['persen'], 1, ',', '.') }}% dari hari efektif</span></p>
    </div>
</section>
