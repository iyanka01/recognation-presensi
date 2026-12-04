<section class="card module-panel">
    @php
        $pengajar = $pengajarList->firstWhere('id', $pengajarFilter);
        $jurnal = collect($sesiLaporan)->filter(fn ($row) => $row['sesi'] !== null);
    @endphp
    <header class="module-panel-heading">
        <div><h2>Rincian Jurnal Mengajar</h2><p>{{ $pengajar?->nama }} · NRY/NIP {{ $pengajar?->nip ?? '—' }}</p></div>
        <span class="module-count">{{ $jurnal->count() }} sesi · {{ $jurnal->sum('sesi.jumlah_jam') }} JP</span>
    </header>
    <div class="table">
        <table class="module-table school-table">
            <thead><tr><th>No</th><th>Tanggal</th><th>Mata Pelajaran</th><th>Kelas</th><th>Jam (JP)</th><th>Materi Pembelajaran</th><th>Keterangan / Catatan</th></tr></thead>
            <tbody>
                @forelse ($jurnal as $row)
                    <tr>
                        <td>{{ $loop->iteration }}</td><td>{{ \Carbon\Carbon::parse($row['tanggal'])->locale('id')->isoFormat('D MMM YYYY') }}</td>
                        <td>{{ $row['jadwal']->mapel }}</td><td>{{ $row['jadwal']->kelas }}</td>
                        <td>{{ $row['sesi']->jumlah_jam ?? ($row['sesi']->menit !== null ? $row['sesi']->menit.' menit' : '—') }}</td>
                        <td>{{ $row['jurnal'] }}</td><td>{{ $row['sesi']->keterangan_pembelajaran ?? '—' }}
                            @if ($row['sesi']->materi_selanjutnya)<small>Pertemuan berikutnya: {{ $row['sesi']->materi_selanjutnya }}</small>@endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="module-empty">Belum ada jurnal pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
