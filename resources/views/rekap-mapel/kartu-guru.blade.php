<section aria-labelledby="rekap-mapel-hasil">
    <div class="rekap-mapel-hasil">
        <h2 id="rekap-mapel-hasil">{{ $selectedKelas ? 'Kelas '.$selectedKelas->tingkat.' '.$selectedKelas->nama_rombel : 'Hasil Rekap' }}</h2>
        @if($selectedKelas)<span>{{ $rekap->count() }} siswa</span>@endif
    </div>
    @if($rekap->isEmpty())
        <p class="rekap-mapel-kosong">
            {{ $filterKelas ? 'Belum ada siswa terdaftar di kelas ini.' : ($kelasList->isEmpty() ? 'Belum ada jadwal mengajar yang ditugaskan kepada Anda.' : 'Pilih kelas dan periode untuk melihat rekap.') }}
        </p>
    @else
        <ul class="rekap-mapel-kartu-grid">
            @foreach($rekap as $baris)
                <li class="rekap-mapel-kartu">
                    <div class="rekap-mapel-kartu-judul">
                        <h3>{{ $baris->siswa->nama_lengkap }}</h3>
                        <span class="rekap-mapel-persen" aria-label="Persentase kehadiran">
                            {{ $baris->persen === null ? 'Belum tercatat' : $baris->persen.'%' }}
                        </span>
                    </div>
                    <dl>
                        @foreach(['hadir' => 'Hadir', 'izin' => 'Izin', 'sakit' => 'Sakit', 'alpa' => 'Alpa'] as $status => $label)
                            <div class="rekap-mapel-status-{{ $status }}">
                                <dt>{{ $label }}</dt>
                                <dd>{{ $baris->$status }}</dd>
                            </div>
                        @endforeach
                    </dl>
                    @include('rekap-mapel.cetak-siswa', ['siswaCetak' => $baris->siswa])
                </li>
            @endforeach
        </ul>
    @endif
</section>
