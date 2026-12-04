    <div id="profil" class="bg-white rounded-3xl p-5 border border-slate-100 shadow-sm space-y-4">
        <div class="flex items-center gap-3 pb-3 border-b border-slate-100">
            <div class="w-10 h-10 rounded-2xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-600 shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
            <div>
                <h4 class="font-extrabold text-sm text-slate-800">Pengaturan Profil</h4>
                <p class="text-xs text-slate-400">Ubah tanggal lahir, tempat lahir, dan nomor kontak Anda</p>
            </div>
        </div>

        <form action="{{ route('guru.akun.profil') }}" method="POST" class="space-y-3.5">
            @csrf
            @method('PUT')

            {{-- Info Readonly: NIP & Username --}}
            <div class="grid grid-cols-2 gap-2.5 p-3 bg-slate-50 border border-slate-100 rounded-2xl text-xs">
                <div>
                    <span class="text-slate-400 block font-medium">NRY/NIP</span>
                    <span class="font-bold text-slate-700">{{ $guru->nip ?: '-' }}</span>
                </div>
                <div>
                    <span class="text-slate-400 block font-medium">Username Login</span>
                    <span class="font-bold text-slate-700">{{ $guru->username ?: '-' }}</span>
                </div>
            </div>

            {{-- Input Tempat Lahir --}}
            <div>
                <label for="tempat_lahir" class="block text-xs font-bold text-slate-700 mb-1.5">Tempat Lahir</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </span>
                    <input type="text" name="tempat_lahir" id="tempat_lahir"
                           value="{{ old('tempat_lahir', $guru->tempat_lahir) }}"
                           placeholder="Kota kelahiran Anda (contoh: Jakarta)"
                           class="w-full pl-10 pr-3.5 py-2.5 text-xs sm:text-sm bg-slate-50 border border-slate-200 rounded-2xl focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-all">
                </div>
            </div>

            {{-- Input Tanggal Lahir (Permintaan Utama) --}}
            <div>
                <label for="tanggal_lahir" class="block text-xs font-bold text-slate-700 mb-1.5">
                    Tanggal Lahir <span class="text-emerald-600 font-semibold">(Bisa Diedit)</span>
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </span>
                    <input type="date" name="tanggal_lahir" id="tanggal_lahir"
                           value="{{ old('tanggal_lahir', $guru->tanggal_lahir ? \Carbon\Carbon::parse($guru->tanggal_lahir)->format('Y-m-d') : '') }}"
                           class="w-full pl-10 pr-3.5 py-2.5 text-xs sm:text-sm bg-slate-50 border border-slate-200 rounded-2xl focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-all font-medium text-slate-700">
                </div>
                <p class="text-[11px] text-slate-400 mt-1">Pilih tanggal lahir sesuai identitas resmi Anda.</p>
            </div>

            {{-- Input No HP / WhatsApp --}}
            <div>
                <label for="no_hp" class="block text-xs font-bold text-slate-700 mb-1.5">Nomor WhatsApp / HP</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    </span>
                    <input type="tel" name="no_hp" id="no_hp"
                           value="{{ old('no_hp', $guru->no_hp) }}"
                           placeholder="081234567890"
                           class="w-full pl-10 pr-3.5 py-2.5 text-xs sm:text-sm bg-slate-50 border border-slate-200 rounded-2xl focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-all">
                </div>
            </div>

            {{-- Tombol Simpan Profil --}}
            <button type="submit"
                    class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs sm:text-sm shadow-md shadow-emerald-200 transition-all active:scale-[0.98] flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                <span>Simpan Perubahan Profil</span>
            </button>
        </form>
    </div>
