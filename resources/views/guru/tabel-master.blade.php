<section aria-labelledby="judul-daftar-guru" x-data="{ selected: [], get semuaHalamanDipilih() { return pagedIds.length > 0 && pagedIds.every(id => this.selected.includes(id)) }, toggleAll() { this.selected = this.semuaHalamanDipilih ? this.selected.filter(id => !pagedIds.includes(id)) : [...new Set([...this.selected, ...pagedIds])] } }"
    class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4">
        <h2 id="judul-daftar-guru" class="font-bold text-slate-900">Daftar guru dan pegawai</h2>
        <span class="rounded-full bg-blue-50 px-3 py-1.5 text-sm font-bold text-blue-900"><span x-text="filteredTotal">{{ $guru->count() }}</span> orang</span>
    </div>
        <!-- Bulk Delete Action Bar -->
        <div x-show="selected.length > 0" x-transition class="bg-rose-50 px-6 py-3 border-b border-rose-100 flex items-center justify-between" style="display: none;">
            <span class="text-sm font-semibold text-rose-700">
                <span x-text="selected.length"></span> guru dipilih
            </span>
            <form action="{{ route('guru.bulkDestroy') }}" method="POST" @submit.prevent="if(selected.length > 0 && confirm('Apakah Anda yakin ingin menghapus ' + selected.length + ' guru terpilih?')) $el.submit()">
                @csrf
                <template x-for="id in selected">
                    <input type="hidden" name="ids[]" :value="id">
                </template>
                <button type="submit" :disabled="selected.length === 0" :class="selected.length === 0 ? 'opacity-50 cursor-not-allowed' : 'hover:bg-rose-700 shadow-rose-200'" class="px-4 py-2 bg-rose-600 text-white text-xs font-semibold rounded-[7px] transition-colors flex items-center gap-2 shadow-sm">
                    <i class="ti ti-trash text-sm"></i>
                    Hapus Terpilih
                </button>
            </form>
        </div>

        <div class="overflow-x-auto border-t border-slate-100" role="region" aria-label="Tabel guru dan pegawai" tabindex="0">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 text-[11px] font-bold uppercase tracking-wider">
                        <th class="py-2.5 px-3 w-10 text-center">
                            <input type="checkbox" @click="toggleAll()" :checked="semuaHalamanDipilih" aria-label="Pilih semua guru di halaman ini" class="w-3.5 h-3.5 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                        </th>
                        <th class="py-2.5 px-3 font-semibold text-slate-600">Nama guru</th>
                        <th class="py-2.5 px-3 font-semibold text-slate-600">NRY/NIP</th>
                        <th class="py-2.5 px-3 font-semibold text-slate-600 text-center">L/P</th>
                        <th class="py-2.5 px-3 font-semibold text-slate-600">Jabatan</th>
                        <th class="py-2.5 px-3 font-semibold text-slate-600">STATUS</th>
                        <th class="py-2.5 px-3 font-semibold text-slate-600">Terdaftar</th>
                        <th class="py-2.5 px-3 font-semibold text-slate-600 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($guru as $index => $g)
                    <tr x-show="isRowVisible('{{ $g->id }}')"
                        class="hover:bg-slate-50/70 transition-colors" :class="{'bg-rose-50/30': selected.includes('{{ $g->id }}')}">
                        <td class="py-2.5 px-3 text-center">
                            <input type="checkbox" value="{{ $g->id }}" x-model="selected" aria-label="Pilih guru {{ $g->nama_lengkap }}" class="guru-checkbox w-3.5 h-3.5 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                        </td>
                        <td class="py-2.5 px-3">
                            <div class="flex items-center gap-2.5">
                                <div class="relative shrink-0 cursor-pointer"
                                     @if($g->foto_wajah)
                                     @click="$dispatch('preview-face', { name: '{{ addslashes($g->nama_lengkap) }}', nip: '{{ $g->nip ?? '-' }}', photo: '{{ asset('storage/' . $g->foto_wajah) }}', registeredAt: '{{ $g->updated_at ? $g->updated_at->format('d M Y H:i') : '-' }}' })"
                                     title="Klik untuk melihat foto pendaftaran wajah"
                                     @else
                                     title="{{ $g->foto_guru ? 'Foto Profil Guru' : 'Belum Ada Foto' }}"
                                     @endif>
                                    @if($g->foto_wajah)
                                        <img src="{{ asset('storage/' . $g->foto_wajah) }}" alt="{{ $g->nama_lengkap }}" class="w-8 h-8 rounded-full object-cover border border-emerald-300 shadow-sm">
                                    @elseif($g->foto_guru)
                                        <img src="{{ asset('storage/' . $g->foto_guru) }}" alt="{{ $g->nama_lengkap }}" class="w-8 h-8 rounded-full object-cover border border-slate-200">
                                    @else
                                        <div class="w-8 h-8 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-xs border border-blue-100">
                                            {{ substr($g->nama_lengkap, 0, 1) }}
                                        </div>
                                    @endif
                                    <!-- Indicator dot at bottom right -->
                                    <span class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 rounded-full border-2 border-white {{ $g->foto_wajah || $g->face_descriptor ? 'bg-emerald-500' : 'bg-slate-400' }}" title="{{ $g->foto_wajah || $g->face_descriptor ? 'Wajah Terdaftar' : 'Belum Ada Face ID' }}"></span>
                                </div>
                                <div class="min-w-0">
                                    <div class="font-bold text-slate-800 text-sm leading-tight break-words">{{ $g->nama_lengkap }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-2.5 px-3 whitespace-nowrap">
                            <span class="font-mono text-[11px] font-semibold text-slate-600 bg-slate-100 px-2 py-0.5 rounded-[5px] border border-slate-200">
                                {{ $g->nip ?? '-' }}
                            </span>
                        </td>
                        <td class="py-2.5 px-3 text-center whitespace-nowrap">
                            <span class="inline-flex items-center justify-center w-5 h-5 rounded-full text-[10px] font-bold {{ $g->jenis_kelamin == 'L' ? 'bg-indigo-50 text-indigo-600' : 'bg-pink-50 text-pink-600' }}" title="{{ $g->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}">
                                {{ $g->jenis_kelamin }}
                            </span>
                        </td>
                        <td class="py-2.5 px-3">
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                <i class="ti ti-briefcase text-[11px]"></i>
                                <span>{{ $g->jabatan ?? 'Guru Pengajar' }}</span>
                            </span>
                        </td>
                        <td class="py-2.5 px-3 whitespace-nowrap">
                            <div class="flex flex-col gap-0.5">
                                @if($g->status == 'Aktif')
                                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-600">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-slate-400">
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                        Tidak aktif
                                    </span>
                                @endif

                                <span class="inline-flex items-center gap-1 text-[10px] {{ $g->foto_wajah || $g->face_descriptor ? 'text-emerald-600' : 'text-slate-400' }}">
                                    <i class="ti {{ $g->foto_wajah || $g->face_descriptor ? 'ti-face-id' : 'ti-face-id-error' }} text-[11px]"></i>
                                    {{ $g->foto_wajah || $g->face_descriptor ? 'Wajah terdaftar' : 'Wajah belum terdaftar' }}
                                </span>
                            </div>
                        </td>
                        <td class="py-2.5 px-3 whitespace-nowrap text-[11px] text-slate-500 font-medium">
                            {{ $g->created_at ? $g->created_at->locale('id')->isoFormat('D MMM Y') : '-' }}
                        </td>
                        <td class="py-2.5 px-3 text-right">
                            <div class="flex items-center justify-end gap-1">

                                {{-- Tombol Reset Wajah --}}
                                @if(!empty($g->face_descriptor) || !empty($g->foto_wajah))
                                <form action="{{ route('guru.reset-face', $g->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mereset pendaftaran wajah untuk guru {{ addslashes($g->nama_lengkap) }}?\n\nGuru harus memindai ulang wajahnya untuk absensi.');" class="inline">
                                    @csrf
                                    <button type="submit" class="inline-flex h-9 w-9 items-center justify-center text-blue-800 hover:bg-blue-50 rounded-[6px] transition-colors" title="Reset Pendaftaran Wajah">
                                        <i class="ti ti-rotate-clockwise text-sm"></i>
                                    </button>
                                </form>
                                @endif

                                <!-- View QR / ID Card Button -->
                                <button type="button" @click="$dispatch('open-qr', { id: '{{ $g->id }}', name: '{{ addslashes($g->nama_lengkap) }}', code: '{{ $g->nip ?? 'N/A' }}', printUrl: '{{ route('guru.id-card', $g->id) }}' })" class="inline-flex h-9 w-9 items-center justify-center text-blue-800 hover:bg-blue-50 rounded-[6px] transition-colors" title="Lihat QR Code & ID Card">
                                    <i class="ti ti-eye text-sm"></i>
                                </button>

                                <!-- Edit Button -->
                                <a href="{{ route('guru.edit', $g->id) }}" class="inline-flex h-9 w-9 items-center justify-center text-blue-800 hover:bg-blue-50 rounded-[6px] transition-colors" title="Edit">
                                    <i class="ti ti-pencil text-sm"></i>
                                </a>

                                <!-- Delete Button -->
                                <form action="{{ route('guru.destroy', $g->id) }}" method="POST" onsubmit="return confirm('Hapus guru ini?');" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="inline-flex h-9 w-9 items-center justify-center text-rose-700 hover:bg-rose-50 rounded-[6px] transition-colors" title="Hapus">
                                        <i class="ti ti-trash text-sm"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="p-8 text-center text-slate-400">
                            <i class="ti ti-users-minus text-3xl mb-1 block"></i>
                            Belum ada data guru.
                        </td>
                    </tr>
                    @endforelse
                    @if($guru->isNotEmpty())
                        <tr x-show="filteredTotal === 0" style="display: none">
                            <td colspan="8" class="p-8 text-center text-slate-600">Guru tidak ditemukan. Coba kata kunci lain.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <!-- Table Footer: Pagination matching the user's design -->
        <div class="px-6 py-4 bg-slate-50/70 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500 font-medium">
            <div>
                Menampilkan <span class="font-bold text-slate-700" x-text="filteredTotal === 0 ? 0 : ((currentPage - 1) * perPage + 1)"></span> - <span class="font-bold text-slate-700" x-text="Math.min(currentPage * perPage, filteredTotal)"></span> dari <span class="font-bold text-slate-700" x-text="filteredTotal"></span> guru
            </div>
            <!-- Pagination Controls matching image style -->
            <div class="flex items-center gap-1.5" x-show="totalPages > 1">
                <!-- Prev -->
                <button type="button" @click="prevPage()" :disabled="currentPage === 1"
                        class="w-8 h-8 rounded-[7px] border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 disabled:opacity-40 disabled:cursor-not-allowed flex items-center justify-center transition-colors">
                    <i class="ti ti-chevron-left text-xs"></i>
                </button>

                <!-- Page numbers -->
                <template x-for="p in paginationPages" :key="p">
                    <div>
                        <template x-if="p === '...'">
                            <span class="w-8 h-8 flex items-center justify-center text-slate-400 font-semibold">...</span>
                        </template>
                        <template x-if="p !== '...'">
                            <button type="button" @click="goToPage(p)"
                                    class="w-8 h-8 rounded-[7px] font-semibold text-xs flex items-center justify-center transition-all"
                                    :class="currentPage === p ? 'bg-blue-800 text-white shadow-sm' : 'border border-slate-200 bg-white hover:bg-slate-50 text-slate-700'"
                                    x-text="p">
                            </button>
                        </template>
                    </div>
                </template>

                <!-- Next -->
                <button type="button" @click="nextPage()" :disabled="currentPage === totalPages"
                        class="w-8 h-8 rounded-[7px] border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 disabled:opacity-40 disabled:cursor-not-allowed flex items-center justify-center transition-colors">
                    <i class="ti ti-chevron-right text-xs"></i>
                </button>
            </div>
        </div>
    </section>
