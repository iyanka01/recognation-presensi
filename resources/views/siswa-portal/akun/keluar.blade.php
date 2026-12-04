{{-- 4. Logout --}}
<form action="{{ route('siswa.logout') }}" method="POST">
    @csrf
    <button type="submit" onclick="return confirm('Apakah Anda yakin ingin keluar dari akun?')"
            class="w-full p-3 rounded-2xl hover:bg-rose-50 transition-all flex items-center gap-3.5 text-left group">
        <div class="w-11 h-11 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
            </svg>
        </div>
        <div class="flex-1 min-w-0">
            <h5 class="font-bold text-sm text-rose-600">Keluar</h5>
            <p class="text-xs text-rose-400">Keluar dari aplikasi</p>
        </div>
        <svg class="w-4 h-4 text-rose-300 group-hover:text-rose-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
    </button>
</form>
