<!-- Container Utama -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm p-5 sm:p-6">

        @if($fixedTarget)
            <h2 class="mb-5 text-sm font-bold">{{ $targetDepartemen[0]['nama'] ?? 'Jam Absensi Departemen' }}</h2>
        @else
        <!-- Target Selector Dropdown dengan Grouping Jelas -->
        <div class="mb-5 max-w-lg">
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 uppercase tracking-wider mb-2">
                Target jadwal
            </label>
            <div class="relative">
                <select x-model="selectedTarget" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl text-xs font-semibold text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/20 cursor-pointer">
                    <option value="" disabled>-- Pilih Target Aturan Jam --</option>

                    @if(count($targetDepartemen) > 0)
                    <optgroup label="Departemen / unit sekolah">
                        @foreach($targetDepartemen as $t)
                            <option value="{{ $t['id'] }}">Departemen: {{ $t['nama'] }}</option>
                        @endforeach
                    </optgroup>
                    @endif

                    <optgroup label="Guru / tenaga kependidikan">
                        @foreach($targetGuru as $t)
                            <option value="{{ $t['id'] }}">{{ $t['nama'] }}</option>
                        @endforeach
                    </optgroup>
                </select>
            </div>
        </div>

        @endif

        <form method="GET" action="{{ route('jam-absensi.index') }}" class="mb-5 flex flex-wrap items-end gap-3 rounded-xl border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-900/50">
            @unless($fixedTarget)
                <input type="hidden" name="target" :value="selectedTarget">
            @endunless
            <label class="grid gap-1 text-sm font-semibold text-slate-800 dark:text-slate-200">
                Pilih pekan
                <input type="date" name="pekan" value="{{ $awalPekan->toDateString() }}" required
                    class="min-h-10 rounded-lg border border-slate-300 px-3 text-sm">
            </label>
            <button class="min-h-10 rounded-lg bg-blue-800 px-4 text-sm font-semibold text-white hover:bg-blue-900">Tampilkan</button>
            <p class="basis-full text-sm text-slate-600 dark:text-slate-300 sm:basis-auto sm:pb-2">
                {{ $awalPekan->copy()->locale('id')->isoFormat('D MMM Y') }} &ndash; {{ $akhirPekan->copy()->locale('id')->isoFormat('D MMM Y') }}
            </p>
        </form>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
            @foreach($kalenderJadwal as $hari => $kalender)
                @if($kalender['libur'])
                    <article data-tanggal="{{ $kalender['tanggal'] }}" class="rounded-2xl border border-amber-200 bg-amber-50 p-4 dark:border-amber-800/60 dark:bg-amber-950/30">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h3 class="text-sm font-bold text-slate-900 dark:text-slate-100">{{ $hari }}</h3>
                            <span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-bold text-amber-900 dark:bg-amber-900 dark:text-amber-100">Libur</span>
                        </div>
                        <time datetime="{{ $kalender['tanggal'] }}" class="mt-1 block text-xs text-slate-600 dark:text-slate-300">{{ $kalender['label'] }}</time>
                        @if(filled($kalender['keterangan']))
                            <p class="mt-3 break-words text-sm text-slate-700 dark:text-slate-200">{{ $kalender['keterangan'] }}</p>
                        @endif
                    </article>
                    @continue
                @endif

                    <div x-data="{ hari: @js($hari) }" data-tanggal="{{ $kalender['tanggal'] }}" class="relative overflow-hidden rounded-2xl border transition-all duration-200"
                         :class="matrix[selectedTarget] && matrix[selectedTarget][hari] ? 'bg-white dark:bg-slate-900/50 border-slate-200 dark:border-slate-700 shadow-sm' : 'bg-slate-50 dark:bg-slate-900/20 border-slate-200/60 dark:border-slate-800 '">

                        <!-- Header Hari -->
                        <div class="px-3.5 py-2.5 border-b flex items-center justify-between"
                             :class="matrix[selectedTarget] && matrix[selectedTarget][hari] ? 'bg-blue-50 dark:bg-blue-950/30 border-blue-100 dark:border-blue-900/50' : 'bg-slate-100 dark:bg-slate-800 border-slate-200 dark:border-slate-700'">
                            <div>
                                <h3 class="text-xs font-bold text-slate-900 dark:text-slate-100">{{ $hari }}</h3>
                                <time datetime="{{ $kalender['tanggal'] }}" class="block text-xs text-slate-600 dark:text-slate-300">{{ $kalender['label'] }}</time>
                            </div>

                            <!-- Badge status aktif/libur -->
                            <span class="text-[10px] font-bold px-1.5 py-0.2 rounded"
                                  :class="matrix[selectedTarget] && matrix[selectedTarget][hari] ? 'bg-blue-100 text-blue-900 dark:bg-blue-950 dark:text-blue-200' : 'bg-slate-200 text-slate-500 dark:bg-slate-800'"
                                  x-text="matrix[selectedTarget] && matrix[selectedTarget][hari] ? (selectedTarget.startsWith('dep_') && matrix[selectedTarget][hari].tipe === 'guru' ? 'Bawaan Pusat' : 'Aktif') : 'Belum diatur'">
                            </span>
                        </div>

                        <!-- Isi Waktu -->
                        <div class="p-3.5 flex flex-col gap-2">
                            <template x-if="matrix[selectedTarget] && matrix[selectedTarget][hari]">
                                <div class="space-y-2">
                                    <div class="flex items-center justify-between p-2 rounded-[5px] bg-blue-50 dark:bg-blue-950/30 border border-blue-100 dark:border-blue-900/40">
                                        <span class="text-[10px] font-semibold text-blue-800 dark:text-blue-300">Mulai Masuk</span>
                                        <span class="text-xs font-bold font-mono text-blue-950 dark:text-blue-100" x-text="matrix[selectedTarget][hari].jam_mulai.substring(0,5)"></span>
                                    </div>
                                    <div class="flex items-center justify-between p-2 rounded-[5px] bg-amber-50 dark:bg-amber-950/20 border border-amber-100 dark:border-amber-900/40">
                                        <span class="text-[10px] font-semibold text-amber-800 dark:text-amber-300">Batas Terlambat</span>
                                        <span class="text-xs font-bold font-mono text-amber-950 dark:text-amber-100" x-text="matrix[selectedTarget][hari].jam_terlambat.substring(0,5)"></span>
                                    </div>
                                    <div class="flex items-center justify-between p-2 rounded-[5px] bg-blue-50/70 dark:bg-blue-950/20 border border-blue-100 dark:border-blue-900/40">
                                        <span class="text-[10px] font-semibold text-blue-700 dark:text-blue-400 uppercase tracking-wider">Mulai Pulang</span>
                                        <span class="text-xs font-bold font-mono text-blue-800 dark:text-blue-300" x-text="matrix[selectedTarget][hari].jam_pulang.substring(0,5)"></span>
                                    </div>

                                    <p x-show="selectedTarget.startsWith('dep_') && matrix[selectedTarget][hari].tipe === 'guru'"
                                        class="text-xs text-slate-600 dark:text-slate-300">Jam ini berasal dari Admin Pusat. Gunakan Atur Jam Cabang untuk membuat pengaturan sendiri.</p>
                                    <div class="pt-2 border-t border-slate-100 dark:border-slate-800 flex flex-wrap items-center justify-end gap-1.5">
                                        <!-- Tombol Edit -->
                                        <button type="button"
                                                @click="openEdit(matrix[selectedTarget][hari], getSelectedTargetName())"
                                                title="Edit Jam Hari Ini"
                                                class="inline-flex min-h-10 items-center gap-1.5 rounded-lg border border-blue-200 px-3 text-xs font-bold text-blue-800 hover:bg-blue-50">
                                            <i class="ti ti-edit text-xs"></i>
                                            <span x-text="selectedTarget.startsWith('dep_') && matrix[selectedTarget][hari].tipe === 'guru' ? 'Atur Jam Cabang' : 'Edit'"></span>
                                        </button>

                                        <!-- Tombol Hapus -->
                                        <form x-show="!selectedTarget.startsWith('dep_') || matrix[selectedTarget][hari].tipe !== 'guru'" :action="'{{ url('jam-absensi') }}/' + matrix[selectedTarget][hari].id" method="POST" onsubmit="return confirm('Hapus pengaturan jam absensi untuk hari ini?');" class="inline">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                    title="Hapus pengaturan jam"
                                                    class="inline-flex min-h-10 items-center justify-center gap-1.5 rounded-lg border border-rose-200 px-3 text-xs font-bold text-rose-700 hover:bg-rose-50 dark:hover:bg-rose-950/40">
                                                <i class="ti ti-trash text-sm" aria-hidden="true"></i>
                                                <span>Hapus</span>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </template>

                            <template x-if="!matrix[selectedTarget] || !matrix[selectedTarget][hari]">
                                <div class="py-5 flex flex-col items-center justify-center text-slate-400 dark:text-slate-600">
                                    <i class="ti ti-calendar-off text-2xl mb-1 "></i>
                                    <span class="text-[11px] font-semibold uppercase tracking-wider mb-2">Belum diatur</span>
                                    <button @click="openTambahForDay(selectedTarget, hari)" type="button" class="px-2.5 py-1 bg-slate-100 hover:bg-blue-50 dark:bg-slate-800 dark:hover:bg-blue-950 text-slate-600 hover:text-blue-600 dark:text-slate-300 text-[10px] font-bold rounded-[5px] border border-slate-200 dark:border-slate-700 transition-all cursor-pointer">
                                        + Set Jam
                                    </button>
                                </div>
                            </template>
                        </div>

                    </div>
            @endforeach
        </div>
    </div>
