@php
    $jumlahStatus = $catatan->countBy('status');
    $statusRingkasan = ['Hadir', 'Izin', 'Sakit', 'Alpa'];
    if ($satuan === 'hari') {
        $statusRingkasan = array_merge(
            ['Hadir', 'Terlambat', 'Izin', 'Sakit', 'Alpa'],
            $jumlahStatus->keys()->diff(['Hadir', 'Terlambat', 'Izin', 'Sakit', 'Alpa'])->all()
        );
    }
@endphp
@if($catatan->isEmpty())
    <p class="siswa-presensi-kosong">Belum ada catatan pada periode ini. Coba pilih rentang tanggal lain.</p>
@else
    <dl class="siswa-presensi-ringkasan">
        @foreach($statusRingkasan as $status)
            <div>
                <dt>{{ $status === 'Alpa' ? 'Tanpa keterangan' : $status }}</dt>
                <dd>{{ $jumlahStatus->get($status, 0) }} <span>{{ $satuan }}</span></dd>
            </div>
        @endforeach
    </dl>
@endif
