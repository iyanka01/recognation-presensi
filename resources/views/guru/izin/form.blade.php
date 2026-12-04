
<!-- ======================== MODAL POPUP FORM PENGAJUAN ======================== -->
<div id="modal-pengajuan-izin" data-open="{{ $openModal || $errors->any() ? 'true' : 'false' }}" class="fixed inset-0 z-50 overflow-y-auto hidden">
    <!-- Backdrop Blur -->
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" onclick="closeIzinModal()"></div>

    <!-- Modal Dialog -->
    <div class="flex min-h-screen items-center justify-center p-3 sm:p-4 text-center">
        <div class="relative w-full max-w-lg transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all z-10 p-5 sm:p-6 border border-slate-100">

            <!-- Modal Header -->
            <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-100">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-sm sm:text-base font-black text-slate-800">Form Pengajuan Permohonan</h3>
                        <p class="text-[10px] sm:text-xs text-slate-400">Pilih jenis permohonan dan isi keterangan lengkap.</p>
                    </div>
                </div>
                <button type="button" onclick="closeIzinModal()" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Form -->
            <form action="{{ route('guru.izin.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <!-- Pilihan Jenis: 5 Kategori Interaktif -->
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Jenis Permohonan <span class="text-rose-500">*</span></label>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                        @php
                        $opsi = [
                            ['key' => 'Izin',       'desc' => 'Urusan Pribadi', 'peer' => 'peer-checked:border-sky-500 peer-checked:bg-sky-50 peer-checked:text-sky-700'],
                            ['key' => 'Sakit',      'desc' => 'Surat Dokter',   'peer' => 'peer-checked:border-amber-500 peer-checked:bg-amber-50 peer-checked:text-amber-700'],
                            ['key' => 'Dinas Luar', 'desc' => 'Tugas/MGMP',    'peer' => 'peer-checked:border-emerald-500 peer-checked:bg-emerald-50 peer-checked:text-emerald-700'],
                            ['key' => 'Cuti',       'desc' => 'Cuti Resmi',     'peer' => 'peer-checked:border-purple-500 peer-checked:bg-purple-50 peer-checked:text-purple-700'],
                            ['key' => 'Dispensasi', 'desc' => 'Penugasan Khusus','peer' => 'peer-checked:border-teal-500 peer-checked:bg-teal-50 peer-checked:text-teal-700'],
                        ];
                        @endphp
                        @foreach($opsi as $op)
                        <label class="cursor-pointer">
                            <input type="radio" name="status" value="{{ $op['key'] }}" {{ $loop->first ? 'checked' : '' }} class="peer sr-only">
                            <div class="p-2.5 rounded-xl border-2 border-slate-200 text-center transition-all hover:border-slate-300 {{ $op['peer'] }}">
                                <span class="block text-xs font-black">{{ $op['key'] }}</span>
                                <span class="block text-[9px] text-slate-400 mt-0.5">{{ $op['desc'] }}</span>
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>

                <!-- Rentang Tanggal -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Mulai Tanggal <span class="text-rose-500">*</span></label>
                        <input type="date" name="tanggal_mulai" required value="{{ date('Y-m-d') }}"
                               class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400/30">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Sampai Tanggal <span class="text-rose-500">*</span></label>
                        <input type="date" name="tanggal_selesai" required value="{{ date('Y-m-d') }}"
                               class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400/30">
                    </div>
                </div>

                <!-- Alasan / Keterangan -->
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Alasan / Keterangan Lengkap <span class="text-rose-500">*</span></label>
                    <textarea name="keterangan" rows="3" required placeholder="Jelaskan keperluan izin, kondisi sakit, atau tugas dinas luar..."
                              class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400/30"></textarea>
                </div>

                <!-- Upload Dokumen / Foto Bukti -->
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">
                        Lampiran Surat Dokter / Surat Tugas <span class="text-slate-400 font-normal">(Opsional)</span>
                    </label>
                    <div class="relative border-2 border-dashed border-slate-200 hover:border-indigo-400 rounded-2xl p-3 sm:p-4 text-center bg-slate-50 transition-colors">
                        <input type="file" name="bukti" accept="image/*,.pdf" capture="environment" id="file-bukti" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" onchange="previewFileName(this)">
                        <div class="flex flex-col items-center justify-center pointer-events-none">
                            <svg class="w-6 h-6 text-indigo-500 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <p id="file-label" class="text-xs font-bold text-slate-700">Pilih / Jepret Foto Surat Keterangan</p>
                            <p class="text-[9px] sm:text-[10px] text-slate-400">JPG, PNG, atau PDF (Maksimal 5MB)</p>
                        </div>
                    </div>
                </div>

                <!-- Footer Buttons -->
                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" onclick="closeIzinModal()"
                            class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-bold text-xs hover:bg-slate-50 transition-colors">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs rounded-xl shadow-md shadow-indigo-300 transition-all flex items-center gap-1.5 active:scale-95">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Kirim Permohonan
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
