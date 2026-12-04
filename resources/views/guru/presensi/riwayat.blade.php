<section class="guru-presensi-riwayat" aria-labelledby="presensi-riwayat">
    <h2 id="presensi-riwayat">Riwayat 7 Hari Terakhir</h2>
    <ul>
        @for($selisih = 0; $selisih < 7; $selisih++)
            @php
                $tanggal = $hariIni->copy()->subDays($selisih);
                $kunci = $tanggal->toDateString();
                $catatan = $riwayat->get($kunci);
                $status = $catatan?->status ?? (isset($tanggalLibur[$kunci]) ? 'Libur' : 'Belum tercatat');
            @endphp
            <li @if($selisih === 0) aria-current="date" @endif>
                <strong>{{ $tanggal->locale('id')->isoFormat('ddd') }}</strong>
                <time datetime="{{ $kunci }}">{{ $tanggal->locale('id')->isoFormat('D MMM') }}</time>
                <span class="guru-presensi-tanda" title="{{ $status }}">
                    <span aria-hidden="true">{{ in_array($status, ['Hadir', 'Terlambat'], true) ? '✓' : ($catatan ? '•' : '–') }}</span>
                    <span class="sr-only">{{ $status }}</span>
                </span>
            </li>
        @endfor
    </ul>
    <details class="guru-presensi-rincian">
        <summary>Rincian jam masuk dan pulang</summary>
        @forelse($riwayat->sortByDesc('tanggal') as $catatan)
            <p>
                <span>{{ \Carbon\Carbon::parse($catatan->tanggal)->locale('id')->isoFormat('D MMM') }} · {{ $catatan->status }}</span>
                <span>{{ $catatan->jam_masuk ? substr($catatan->jam_masuk, 0, 5) : '—' }} / {{ $catatan->jam_pulang ? substr($catatan->jam_pulang, 0, 5) : '—' }}</span>
            </p>
        @empty
            <p>Belum ada catatan pada periode ini.</p>
        @endforelse
    </details>
</section>
