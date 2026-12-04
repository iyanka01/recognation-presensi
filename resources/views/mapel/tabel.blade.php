<section aria-labelledby="judul-daftar-mapel" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4">
        <h2 id="judul-daftar-mapel" class="font-bold text-slate-900">Daftar mata pelajaran</h2>
        <span class="rounded-full bg-blue-50 px-3 py-1.5 text-sm font-bold text-blue-900">{{ $mapels->count() }} data</span>
    </div>
    <div class="overflow-x-auto border-t border-slate-100" role="region" aria-label="Daftar mata pelajaran" tabindex="0">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-slate-500 text-xs uppercase tracking-wider">
                        <th class="p-4 font-semibold">Kode</th>
                        <th class="p-4 font-semibold">Nama Mata Pelajaran</th>
                        <th class="p-4 font-semibold text-center">Jumlah Jadwal</th>
                        <th class="p-4 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($mapels as $m)
                    <tr class="hover:bg-sky-50/30 transition-colors">
                        <td class="p-4">
                            <span class="inline-flex px-2.5 py-1 rounded-md bg-blue-100 text-blue-900 font-bold">{{ $m->kode_mapel }}</span>
                        </td>
                        <td class="p-4 font-medium text-slate-800">{{ $m->nama_mapel }}</td>
                        <td class="p-4 text-center text-slate-500">{{ $m->jadwal_count }} jadwal</td>
                        <td class="p-4"><div class="flex items-center justify-end gap-2">
                            <button type="button" onclick="openEdit(@js($m->id), @js($m->kode_mapel), @js($m->nama_mapel))" title="Edit" aria-label="Edit {{ $m->nama_mapel }}" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-blue-200 text-blue-800 hover:bg-blue-50">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                            </button>
                            <form action="{{ route('mapel.destroy', $m->id) }}" method="POST" onsubmit="return confirm('Hapus mata pelajaran ini?');">
                                @csrf @method('DELETE')
                                <button type="submit" title="Hapus" aria-label="Hapus {{ $m->nama_mapel }}" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-rose-200 text-rose-700 hover:bg-rose-50">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="p-8 text-center text-slate-500">
                            Belum ada data mata pelajaran.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
