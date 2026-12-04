<section aria-labelledby="judul-daftar-jabatan" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4">
        <h2 id="judul-daftar-jabatan" class="font-bold text-slate-900">Daftar jabatan</h2>
        <span class="rounded-full bg-blue-50 px-3 py-1.5 text-sm font-bold text-blue-900">{{ $jabatans->total() }} data</span>
    </div>
    <div class="overflow-x-auto border-t border-slate-100" role="region" aria-label="Daftar jabatan" tabindex="0">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-600 font-bold uppercase tracking-wider text-[11px]">
                        <th class="py-3 px-4 w-12 text-center">No</th>
                        <th class="py-3 px-4">Nama Jabatan</th>
                        <th class="py-3 px-4">Kategori Pegawai</th>
                        <th class="py-3 px-4 text-center">Urutan</th>
                        <th class="py-3 px-4 text-center">Jumlah Pegawai</th>
                        <th class="py-3 px-4">Keterangan</th>
                        <th class="py-3 px-4 text-center w-28">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($jabatans as $idx => $j)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="py-3 px-4 text-center text-slate-400">{{ $jabatans->firstItem() + $idx }}</td>
                            <td class="py-3 px-4 font-bold text-slate-800">{{ $j->nama_jabatan }}</td>
                            <td class="py-3 px-4">
                                @if($j->kategori === 'guru')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                        <i class="ti ti-school text-xs"></i>
                                        Pendidik (Guru)
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-800">
                                        <i class="ti ti-briefcase text-xs"></i>
                                        Tenaga Kependidikan
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-center font-mono text-slate-600">{{ $j->urutan }}</td>
                            <td class="py-3 px-4 text-center">
                                <span class="px-2 py-0.5 rounded-md bg-slate-100 font-bold text-slate-700 font-mono">
                                    {{ $j->gurus_count }} orang
                                </span>
                            </td>
                            <td class="py-3 px-4 text-slate-500">{{ $j->keterangan ?: '-' }}</td>
                            <td class="py-3 px-4 text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    <button type="button" @click="openEdit(@js($j))" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-blue-200 text-blue-800 hover:bg-blue-50" title="Edit" aria-label="Edit {{ $j->nama_jabatan }}">
                                        <i class="ti ti-pencil text-sm"></i>
                                    </button>
                                    <form action="{{ route('jabatan.destroy', $j->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus jabatan ini?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-rose-200 text-rose-700 hover:bg-rose-50" title="Hapus" aria-label="Hapus {{ $j->nama_jabatan }}">
                                            <i class="ti ti-trash text-sm"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">
                                <i class="ti ti-briefcase-off text-2xl mb-1 block"></i>
                                Belum ada data jabatan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($jabatans->hasPages())
        <div class="px-4 py-3 border-t border-slate-100">
            {{ $jabatans->links() }}
        </div>
        @endif
    </section>
