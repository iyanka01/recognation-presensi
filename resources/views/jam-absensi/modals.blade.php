<!-- Modal Form Tambah / Set Jam -->
    <div x-show="modalTambah"
         class="fixed inset-0 z-50 overflow-y-auto"
         style="display: none;"
         x-transition.opacity.duration.300ms>

        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div class="fixed inset-0 transition-opacity bg-slate-900/60 backdrop-blur-sm" @click="modalTambah = false"></div>

            <div class="relative inline-block w-full max-w-lg overflow-hidden text-left align-bottom transition-all transform bg-white dark:bg-slate-800 shadow-xl rounded-xl border border-slate-200 dark:border-slate-700 sm:my-8 sm:align-middle">

                <!-- Modal Header -->
                <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between bg-slate-50 dark:bg-slate-900/50">
                    <h3 class="text-sm font-bold text-slate-800 dark:text-slate-100 flex items-center gap-2">
                        <i class="ti ti-clock-plus text-blue-600 text-base"></i>
                        Atur Jam Absensi
                    </h3>
                    <button @click="modalTambah = false" type="button" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer">
                        <i class="ti ti-x text-lg"></i>
                    </button>
                </div>

                <form action="{{ route('jam-absensi.store') }}" method="POST">
                    @csrf
                    <div class="px-6 py-5 space-y-4">

                        <div class="grid grid-cols-2 gap-3.5">
                            @if($fixedTarget)
                                <input type="hidden" name="target_id" value="{{ $fixedTarget }}">
                            @else
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Target Absensi <span class="text-rose-500">*</span></label>
                                <select name="target_id" x-model="target_id" required class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-semibold text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                                    <optgroup label="🏢 PER DEPARTEMEN / UNIT">
                                        @foreach($departemens as $d)
                                            <option value="dep_{{ $d->id }}">Departemen: {{ $d->nama_departemen }}</option>
                                        @endforeach
                                    </optgroup>
                                    <optgroup label="👨‍🏫 GURU / TENDIK">
                                        <option value="guru">Semua Guru (Umum)</option>
                                    </optgroup>
                                </select>
                            </div>
                            @endif
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Hari <span class="text-rose-500">*</span></label>
                                <select name="hari" x-model="hari" required class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-medium text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                                    @foreach($hariList as $h)
                                        <option value="{{ $h }}">{{ $h }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Mulai Masuk</label>
                                <input type="time" name="jam_mulai" x-model="jam_mulai" required class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-mono font-bold text-center text-emerald-600 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-rose-600 mb-1">Batas Terlambat</label>
                                <input type="time" name="jam_terlambat" x-model="jam_terlambat" required class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-mono font-bold text-center text-rose-600 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Mulai Pulang</label>
                                <input type="time" name="jam_pulang" x-model="jam_pulang" required class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-mono font-bold text-center text-blue-600 focus:outline-none">
                            </div>
                        </div>

                        @unless($fixedTarget)
                        <!-- Opsi Salin Jadwal ke Departemen Lain (Jika Target adalah Departemen) -->
                        <div class="bg-blue-50/60 dark:bg-blue-950/30 p-3.5 rounded-xl border border-blue-200 dark:border-blue-800" x-show="target_id.startsWith('dep_')">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" x-model="showCopyDep" class="rounded text-blue-600 focus:ring-blue-500">
                                <span class="text-xs font-bold text-blue-900 dark:text-blue-300">
                                    <i class="ti ti-copy mr-1"></i>
                                    Salin jadwal ini ke Departemen lainnya?
                                </span>
                            </label>

                            <div x-show="showCopyDep" x-transition class="space-y-2 mt-3 pt-3 border-t border-blue-200 dark:border-blue-800 max-h-40 overflow-y-auto">
                                <p class="text-[11px] text-slate-500 dark:text-slate-400">Pilih departemen tujuan salinan:</p>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                    @foreach($departemens as $d)
                                    <label class="flex items-center gap-2 cursor-pointer bg-white dark:bg-slate-800 px-2.5 py-1.5 rounded-[5px] border border-slate-200 dark:border-slate-700 text-xs text-slate-700 dark:text-slate-300" x-show="target_id !== 'dep_{{ $d->id }}'">
                                        <input type="checkbox" name="copy_to_departemens[]" value="{{ $d->id }}" class="rounded text-blue-600" x-model="copyDepartemens">
                                        <span>{{ $d->nama_departemen }}</span>
                                    </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        @endunless
                    </div>

                    <!-- Modal Footer -->
                    <div class="px-6 py-3.5 bg-slate-50 dark:bg-slate-900/50 border-t border-slate-200 dark:border-slate-700 flex items-center justify-end gap-2.5">
                        <button type="button" @click="modalTambah = false" class="px-4 py-2 text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-800 rounded-xl transition-colors cursor-pointer">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-xl transition-all shadow-sm cursor-pointer">
                            Simpan Pengaturan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Form Edit Jam -->
    <div x-show="modalEdit"
         class="fixed inset-0 z-50 overflow-y-auto"
         style="display: none;"
         x-transition.opacity.duration.300ms>

        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div class="fixed inset-0 transition-opacity bg-slate-900/60 backdrop-blur-sm" @click="modalEdit = false"></div>

            <div class="relative inline-block w-full max-w-md overflow-hidden text-left align-bottom transition-all transform bg-white dark:bg-slate-800 shadow-xl rounded-xl border border-slate-200 dark:border-slate-700 sm:my-8 sm:align-middle">

                <!-- Modal Header -->
                <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between bg-slate-50 dark:bg-slate-900/50">
                    <div>
                        <h3 class="text-sm font-bold text-slate-800 dark:text-slate-100 flex items-center gap-2">
                            <i class="ti ti-edit text-sky-500 text-base"></i>
                            Edit Jam Absensi: <span x-text="editHari" class="text-blue-600"></span>
                        </h3>
                        <p class="text-[11px] text-slate-400 mt-0.5" x-text="editTargetNama"></p>
                    </div>
                    <button @click="modalEdit = false" type="button" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer">
                        <i class="ti ti-x text-lg"></i>
                    </button>
                </div>

                <form :action="'{{ url('jam-absensi') }}/' + editId" method="POST">
                    @csrf @method('PUT')
                    <div class="px-6 py-5 space-y-4">
                        <div class="grid grid-cols-3 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Mulai Masuk</label>
                                <input type="time" name="jam_mulai" x-model="editMulai" required class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-mono font-bold text-center text-emerald-600 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-rose-600 mb-1">Batas Terlambat</label>
                                <input type="time" name="jam_terlambat" x-model="editTerlambat" required class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-mono font-bold text-center text-rose-600 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Mulai Pulang</label>
                                <input type="time" name="jam_pulang" x-model="editPulang" required class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-mono font-bold text-center text-blue-600 focus:outline-none">
                            </div>
                        </div>
                    </div>

                    <!-- Modal Footer -->
                    <div class="px-6 py-3.5 bg-slate-50 dark:bg-slate-900/50 border-t border-slate-200 dark:border-slate-700 flex items-center justify-end gap-2.5">
                        <button type="button" @click="modalEdit = false" class="px-4 py-2 text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-800 rounded-xl transition-colors cursor-pointer">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-xl transition-all shadow-sm cursor-pointer">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
