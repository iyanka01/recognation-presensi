<form action="{{ route('siswa.izin.store') }}" method="POST" enctype="multipart/form-data" class="mt-4 space-y-4">
        @csrf

        {{-- Jenis Izin --}}
        <fieldset>
            <legend class="mb-1.5 text-xs font-bold text-slate-700">Kategori Izin <span class="text-rose-500">*</span></legend>
            <div class="grid grid-cols-2 gap-2">
                <label class="flex items-center gap-2 p-2.5 rounded-xl border border-slate-200 cursor-pointer hover:border-emerald-400 text-xs font-semibold">
                    <input type="radio" name="status" value="Sakit" @checked(old('status') === 'Sakit') required class="text-emerald-600 focus:ring-emerald-500">
                    <span>Sakit</span>
                </label>
                <label class="flex items-center gap-2 p-2.5 rounded-xl border border-slate-200 cursor-pointer hover:border-emerald-400 text-xs font-semibold">
                    <input type="radio" name="status" value="Izin" @checked(old('status') === 'Izin') required class="text-emerald-600 focus:ring-emerald-500">
                    <span>Izin Keperluan</span>
                </label>
            </div>
            @error('status') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
        </fieldset>

        {{-- Tanggal Mulai & Selesai --}}
        <div class="grid grid-cols-1 gap-3 min-[380px]:grid-cols-2">
            <div>
                <label for="izin-tanggal_mulai" class="block text-xs font-bold text-slate-700 mb-1">Mulai Tanggal <span class="text-rose-500">*</span></label>
                <input type="date" id="izin-tanggal_mulai" name="tanggal_mulai" value="{{ old('tanggal_mulai', today()->toDateString()) }}" required
                       class="w-full min-w-0 px-3 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-emerald-400/30">
                @error('tanggal_mulai') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="izin-tanggal_selesai" class="block text-xs font-bold text-slate-700 mb-1">Sampai Tanggal <span class="text-rose-500">*</span></label>
                <input type="date" id="izin-tanggal_selesai" name="tanggal_selesai" value="{{ old('tanggal_selesai', today()->toDateString()) }}" required
                       class="w-full min-w-0 px-3 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-emerald-400/30">
                @error('tanggal_selesai') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- Keterangan / Alasan --}}
        <div>
            <label for="izin-keterangan" class="block text-xs font-bold text-slate-700 mb-1">Alasan Ketidakhadiran <span class="text-rose-500">*</span></label>
            <textarea id="izin-keterangan" name="keterangan" rows="3" required placeholder="Jelaskan alasan ketidakhadiran (contoh: Mengalami demam dan disarankan dokter istirahat)"
                      class="w-full min-w-0 px-3 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-emerald-400/30">{{ old('keterangan') }}</textarea>
            @error('keterangan') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Upload Bukti Surat Dokter / Surat Izin --}}
        <div>
            <label for="izin-bukti" class="block text-xs font-bold text-slate-700 mb-1">Foto Bukti Surat (Opsional)</label>
            <input type="file" id="izin-bukti" name="bukti" accept="image/jpeg,image/png,image/jpg"
                   class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
            <p class="text-[11px] text-slate-400 mt-1">JPG atau PNG, maksimal 3 MB.</p>
            @error('bukti') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="w-full py-3 bg-emerald-800 hover:bg-emerald-900 text-white font-bold text-xs rounded-xl shadow-md transition-all active:scale-[0.99]">
            Kirim Pengajuan Izin
        </button>
    </form>
