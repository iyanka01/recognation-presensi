<section aria-labelledby="judul-daftar-kegiatan" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
        <h2 id="judul-daftar-kegiatan" class="font-bold text-slate-900">Daftar kegiatan</h2>
        <span class="rounded-full bg-blue-50 px-3 py-1.5 text-sm font-bold text-blue-900">{{ $kegiatans->total() }} kegiatan</span>
    </div>

    @if($kegiatans->isEmpty())
        <div class="px-5 py-12 text-center">
            <i class="ti ti-calendar-off text-3xl text-blue-700" aria-hidden="true"></i>
            <p class="mt-2 font-bold text-slate-900">{{ filled($search) || filled($status) ? 'Kegiatan tidak ditemukan' : 'Belum ada kegiatan khusus' }}</p>
            @if(filled($search) || filled($status))
                <p class="mt-1 text-sm text-slate-600">Coba ubah kata kunci atau status.</p>
            @endif
        </div>
    @else
        <div class="overflow-x-auto" role="region" aria-label="Tabel kegiatan khusus" tabindex="0">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-700">
                    <tr>
                        <th scope="col" class="p-3 sm:pl-5">No.</th>
                        <th scope="col" class="p-3">Kegiatan</th>
                        <th scope="col" class="p-3">Jadwal</th>
                        <th scope="col" class="p-3">Mode absen</th>
                        <th scope="col" class="p-3">Kehadiran</th>
                        <th scope="col" class="p-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($kegiatans as $k)
                        <tr class="hover:bg-slate-50">
                            <td class="p-3 tabular-nums text-slate-600 sm:pl-5">{{ $kegiatans->firstItem() + $loop->index }}</td>
                            <th scope="row" class="min-w-44 p-3 text-slate-900">
                                <span class="block break-words font-bold">{{ $k->nama_kegiatan }}</span>
                                <span class="mt-1 flex flex-wrap items-center gap-2 text-xs font-medium text-slate-600">
                                    <span class="font-mono">{{ $k->kode_kegiatan }}</span>
                                    <span class="rounded-md px-1.5 py-0.5 {{ $k->status === 'Aktif' ? 'bg-blue-100 text-blue-900' : 'bg-slate-100 text-slate-700' }}">{{ $k->status }}</span>
                                </span>
                                <span class="mt-1 block text-xs font-medium text-slate-600">{{ $k->sasaran_peserta }}</span>
                                @if($k->keterangan)
                                    <span class="mt-1 block text-xs font-normal text-slate-600">{{ \Illuminate\Support\Str::limit($k->keterangan, 60) }}</span>
                                @endif
                            </th>
                            <td class="p-3">
                                <p class="font-semibold">{{ $k->tipe_kegiatan === 'rutin' ? $k->hari_label : ($k->tanggal?->locale('id')->isoFormat('D MMM Y') ?? '—') }}</p>
                                <p class="mt-1 whitespace-nowrap text-xs tabular-nums text-slate-600">{{ $k->jam_range }}</p>
                            </td>
                            <td class="p-3">
                                <span class="inline-flex rounded-lg bg-blue-50 px-2.5 py-1.5 text-xs font-semibold text-blue-900">{{ $k->mode_absen }}</span>
                            </td>
                            <td class="whitespace-nowrap p-3 font-semibold tabular-nums">{{ $k->presensi_count }} hadir</td>
                            <td class="p-3">@include('kegiatan-khusus.aksi')</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($kegiatans->hasPages()) <div class="border-t border-slate-100 p-4">{{ $kegiatans->links() }}</div> @endif
    @endif
</section>
