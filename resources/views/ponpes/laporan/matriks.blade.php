<section class="card module-panel">
    <header class="module-panel-heading"><h2>Matriks Presensi Santri</h2><span class="module-count">{{ $matriks->count() }} santri</span></header>
    <div class="table">
        <table class="module-table school-table attendance-matrix">
            <thead>
                <tr>
                    <th scope="col" rowspan="2">Nama / NIS</th>
                    @if ($tanggalMatriks->isNotEmpty())<th scope="colgroup" colspan="{{ $tanggalMatriks->count() }}">Presensi per tanggal</th>@endif
                    <th scope="colgroup" colspan="4">Jumlah sesi</th>
                </tr>
                <tr>
                    @foreach ($tanggalMatriks as $tanggal)
                        <th scope="col"><time datetime="{{ $tanggal }}">{{ \Carbon\Carbon::parse($tanggal)->locale('id')->isoFormat('D MMM') }}</time></th>
                    @endforeach
                    @foreach (['Hadir', 'Izin', 'Sakit', 'Alpa'] as $status)<th scope="col">{{ $status }}</th>@endforeach
                </tr>
            </thead>
            <tbody>
                @forelse ($matriks as $row)
                    <tr>
                        <th scope="row">{{ $row['santri']->nama_lengkap }}<small>{{ $row['santri']->nis }}</small></th>
                        @foreach ($tanggalMatriks as $tanggal)
                            <td>
                                @forelse ($row['tanggal']->get($tanggal, collect()) as $status => $jumlah)
                                    <span class="attendance-tag attendance-{{ strtolower($status) }}">{{ $status }}@if($jumlah > 1) ×{{ $jumlah }}@endif</span>
                                @empty
                                    <span title="Belum ada catatan">&mdash;</span>
                                @endforelse
                            </td>
                        @endforeach
                        @foreach (['Hadir', 'Izin', 'Sakit', 'Alpa'] as $status)<td>{{ $row['total']->get($status, 0) }}</td>@endforeach
                    </tr>
                @empty
                    <tr><td colspan="{{ $tanggalMatriks->count() + 5 }}" class="module-empty">Belum ada presensi santri pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
