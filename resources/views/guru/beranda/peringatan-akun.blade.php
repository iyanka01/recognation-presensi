    {{-- Alert Keamanan jika guru masih menggunakan password default (guru123) --}}
    @if(\Illuminate\Support\Facades\Hash::check(\App\Http\Controllers\GuruController::PASSWORD_DEFAULT, $guru->password))
    <div class="bg-gradient-to-r from-amber-50 to-orange-50 border border-amber-200 rounded-2xl p-4 flex items-start gap-3 shadow-sm">
        <div class="w-9 h-9 rounded-xl bg-amber-500/15 border border-amber-300/40 flex items-center justify-center shrink-0 text-amber-600 mt-0.5">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
        </div>
        <div class="flex-1 min-w-0">
            <h4 class="font-bold text-amber-900 text-sm">Peringatan Keamanan Akun</h4>
            <p class="text-xs text-amber-800/90 mt-0.5 leading-relaxed">
                Anda masih menggunakan password standar (<strong>guru123</strong>). Demi keamanan data presensi dan akun Anda, mohon segera ganti password akun Anda.
            </p>
            <div class="mt-2.5">
                <a href="{{ route('guru.password') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs shadow-sm shadow-amber-200 transition-all active:scale-95">
                    <span>Ubah Password Sekarang</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>
    </div>
    @endif
