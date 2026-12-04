<section class="card module-panel">
    @php
        $totalJP = collect($rekap)->sum('jumlah_jam');
        $totalSesi = collect($rekap)->sum('sesi');
        $adaMenitLama = collect($rekap)->sum('menit_lama') > 0;
        $tampilkanAksi = !request()->boolean('cetak');
        $jumlahKolom = 7 + (int) $adaMenitLama + (int) $tampilkanAksi;
    @endphp
    <div class="table">
        <table class="module-table school-table teaching-table">
            <thead>
                <tr>
                    <th scope="col">No</th><th scope="col">Nama Ustadz dan Ustadzah</th><th scope="col">NRY/NIP</th>
                    <th scope="col">Mata Pelajaran yang Diajar</th><th scope="col">Jadwal Rutin</th>
                    <th scope="col">Sesi Terlaksana</th><th scope="col">Total Jam (JP)</th>
                    @if ($adaMenitLama)<th scope="col">Realisasi lama (menit)</th>@endif
                    @if ($tampilkanAksi)<th scope="col">Aksi</th>@endif
                </tr>
            </thead>
            <tbody>
                @forelse ($rekap as $id => $row)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <th scope="row">{{ $row['guru'] }}</th>
                        <td>{{ $row['nip'] ?? '—' }}</td>
                        <td>
                            @forelse ($row['mapel'] as $mapel)
                                <span class="teaching-mapel">{{ $mapel['nama'] }} <strong>{{ $mapel['jp'] }} JP</strong></span>
                            @empty
                                <small>Belum ada jurnal pada periode ini.</small>
                            @endforelse
                        </td>
                        <td class="teaching-number"><strong>{{ $row['jadwal'] }}</strong><small>kelas/minggu</small></td>
                        <td class="teaching-number teaching-sesi"><strong>{{ $row['sesi'] }}</strong><small>sesi</small></td>
                        <td class="teaching-number teaching-jp"><strong>{{ $row['jumlah_jam'] }} JP</strong></td>
                        @if ($adaMenitLama)<td>{{ $row['menit_lama'] ?: '—' }}</td>@endif
                        @if ($tampilkanAksi)
                            <td><a class="button secondary" target="_blank" rel="noopener"
                                href="{{ route('ponpes.rekap-jam', ['dari' => $dari, 'sampai' => $sampai, 'kelas' => $kelas, 'pengajar' => $id, 'detail' => 1]) }}">Detail</a></td>
                        @endif
                    </tr>
                @empty
                    <tr><td colspan="{{ $jumlahKolom }}" class="module-empty">Tidak ada data pengajar pada periode ini.</td></tr>
                @endforelse
            </tbody>
            @if ($rekap)
                <tfoot>
                    <tr><th scope="row" colspan="5">Total keseluruhan</th>
                        <td class="teaching-number">{{ $totalSesi }} sesi</td><td class="teaching-number">{{ $totalJP }} JP</td>
                        @if ($adaMenitLama)<td>{{ collect($rekap)->sum('menit_lama') }}</td>@endif
                        @if ($tampilkanAksi)<td></td>@endif
                    </tr>
                </tfoot>
            @endif
        </table>
    </div>
</section>
