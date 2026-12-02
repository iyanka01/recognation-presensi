@php
    $slot = $jadwal->groupBy(fn ($item) => substr($item->mulai, 0, 5).'–'.substr($item->selesai, 0, 5))->sortKeys();
    $kolomHari = $tanggal ? array_intersect_key($hari, [$tanggal->dayOfWeekIso => true])
        : ($hariFilter ? array_intersect_key($hari, [$hariFilter => true]) : $hari);
@endphp
<div class="table">
    <table class="module-table school-table">
        <thead><tr><th scope="col">Waktu</th>@foreach ($kolomHari as $nama)<th scope="col">{{ $nama }}</th>@endforeach</tr></thead>
        <tbody>
            @forelse ($slot as $jam => $sesi)
                <tr><th scope="row">{{ $jam }}</th>
                    @foreach ($kolomHari as $nomor => $nama)
                        <td>@forelse ($sesi->where('hari', $nomor) as $item)
                            <div class="school-slot"><strong>{{ $item->mapel }}</strong><small>{{ $item->kelas }} · {{ $item->guru }}</small>
                                @if (!$item->berlaku_sampai)
                                    <small><a href="{{ route('ponpes.jadwal.index', $jadwalFilter + ['edit' => $item->id]) }}">Edit</a></small>
                                @endif
                            </div>
                        @empty
                            &mdash;
                        @endforelse</td>
                    @endforeach
                </tr>
            @empty
                <tr><td colspan="{{ count($kolomHari) + 1 }}" class="module-empty">{{ $tanggalLibur ? 'Hari libur Ponpes.' : 'Belum ada jadwal untuk pilihan ini.' }}</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
