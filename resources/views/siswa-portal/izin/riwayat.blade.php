<section class="rounded-3xl border border-emerald-100 bg-white p-4 shadow-sm" aria-labelledby="judul-riwayat-izin">
    <h2 id="judul-riwayat-izin" class="mb-3 text-base font-extrabold text-emerald-950">Riwayat Izin &amp; Sakit</h2>

    <ul class="space-y-3">
        @forelse($riwayatIzin as $izin)
            <li class="rounded-2xl border border-emerald-100 bg-emerald-50 p-3.5">
                <div class="flex flex-wrap items-start justify-between gap-2">
                    <div>
                        <h3 class="text-sm font-extrabold text-emerald-950">{{ $izin->status }}</h3>
                        <time datetime="{{ \Carbon\Carbon::parse($izin->tanggal)->toDateString() }}" class="text-xs text-emerald-800">
                            {{ \Carbon\Carbon::parse($izin->tanggal)->locale('id')->isoFormat('dddd, D MMMM Y') }}
                        </time>
                    </div>
                    @include('siswa-portal.izin.status', ['status' => $izin->status_approval ?? 'approved'])
                </div>
                @if($izin->keterangan)
                    <p class="mt-2 break-words text-sm text-slate-800">{{ $izin->keterangan }}</p>
                @endif
                @if($izin->catatan_approval)
                    <p class="mt-2 break-words border-t border-emerald-200 pt-2 text-xs text-slate-700">
                        <strong>Catatan sekolah</strong><br>
                        {{ $izin->catatan_approval }}
                    </p>
                @endif
            </li>
        @empty
            <li class="rounded-2xl bg-emerald-50 p-4 text-sm text-emerald-900">Belum ada riwayat perizinan atau sakit.</li>
        @endforelse
    </ul>
</section>
