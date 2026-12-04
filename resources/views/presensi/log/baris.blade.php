@php
    $user = $p->user;
    $guru = $p->user_type === 'guru';
    $terkunci = $guru && $p->tanggal < today()->toDateString() && !$p->jam_pulang && !$p->is_unlocked;
    $warnaStatus = match ($p->status) {
        'Hadir' => 'bg-emerald-100 text-emerald-800',
        'Terlambat' => 'bg-amber-100 text-amber-800',
        'Izin', 'Sakit' => 'bg-blue-100 text-blue-800',
        'Alpa' => 'bg-rose-100 text-rose-800',
        default => 'bg-slate-100 text-slate-800',
    };
@endphp
<tr class="hover:bg-slate-50" :class="{ 'bg-blue-50': dipilih.includes(@js($p->id)) }">
    <td class="px-4 py-3">
        <input type="checkbox" x-model="dipilih" value="{{ $p->id }}"
            aria-label="Pilih catatan {{ $loop->iteration }} untuk {{ $user?->nama_lengkap ?? 'pengguna terhapus' }}" class="h-4 w-4 cursor-pointer accent-blue-700">
    </td>
    <td class="py-3 pr-3 tabular-nums text-slate-600">{{ $loop->iteration }}</td>
    <th scope="row" class="min-w-40 p-3 text-left font-bold text-slate-900">
        {{ $user?->nama_lengkap ?? 'Data terhapus' }}
        <span class="mt-1 block text-xs font-medium text-slate-600">
            {{ $guru ? 'Guru' : 'Siswa' }} · {{ $guru ? 'NRY/NIP' : 'NIS' }} {{ ($guru ? $user?->nip : $user?->nis) ?? '-' }}
        </span>
    </th>
    <td class="whitespace-nowrap p-3 text-xs text-slate-700">
        {{ \Carbon\Carbon::parse($p->tanggal)->locale('id')->isoFormat('D MMM Y') }}
    </td>
    <td class="whitespace-nowrap p-3 font-semibold tabular-nums text-slate-800">{{ $p->jam_masuk ?? '—' }}</td>
    <td class="whitespace-nowrap p-3 font-semibold tabular-nums text-slate-800">
        @if($terkunci)
            <span class="rounded-lg bg-amber-50 px-2 py-1 text-xs text-amber-900">Belum pulang</span>
        @else
            {{ $p->jam_pulang ?? '—' }}
            @if($p->alasan_pulang_awal !== null)
                <details class="mt-1 max-w-xs whitespace-normal break-words text-xs text-amber-800">
                    <summary class="cursor-pointer font-semibold">Pulang lebih awal</summary>
                    <p class="mt-1">{{ $p->alasan_pulang_awal }}</p>
                </details>
            @endif
        @endif
    </td>
    <td class="p-3">
        <span class="inline-flex rounded-lg px-2.5 py-1 text-xs font-bold {{ $warnaStatus }}">{{ $p->status }}</span>
    </td>
    <td class="whitespace-nowrap p-3">
        @if($p->latitude !== null && $p->longitude !== null)
            <a href="https://www.google.com/maps?q={{ $p->latitude }},{{ $p->longitude }}" target="_blank" rel="noopener noreferrer"
                class="inline-flex items-center gap-1 text-xs font-bold text-blue-800 hover:underline">
                <i class="ti ti-map-pin" aria-hidden="true"></i> Lihat di Maps
            </a>
            <p class="mt-1 text-xs tabular-nums text-slate-600">
                {{ number_format($p->latitude, 4) }}, {{ number_format($p->longitude, 4) }}
                @if($p->distance_meter !== null) · {{ $p->distance_meter }} m @endif
            </p>
        @else
            <span class="text-xs text-slate-600">Tanpa GPS</span>
        @endif
    </td>
    <td class="whitespace-nowrap p-3">
        @if($guru && $p->jam_masuk && !$p->jam_pulang)
            @if($p->is_unlocked)
                <span class="inline-flex items-center gap-1 rounded-lg bg-blue-50 px-2.5 py-1.5 text-xs font-semibold text-blue-900" title="Dibuka oleh {{ $p->unlocked_by ?? 'Admin' }}">
                    <i class="ti ti-lock-open" aria-hidden="true"></i> Kunci dibuka
                </span>
            @else
                <form action="{{ route('presensi.unlock', $p->id) }}" method="POST" onsubmit="return confirm('Buka kunci presensi ini agar guru dapat absen masuk kembali?')">
                    @csrf
                    <button class="inline-flex min-h-10 items-center gap-1.5 rounded-lg border border-amber-200 bg-amber-50 px-3 text-xs font-semibold text-amber-900 hover:bg-amber-100">
                        <i class="ti ti-lock-open" aria-hidden="true"></i> Buka Kunci
                    </button>
                </form>
            @endif
        @else
            <span class="text-slate-500">—</span>
        @endif
    </td>
</tr>
