<div class="bg-white rounded-3xl p-4 sm:p-5 border border-slate-100 shadow-sm space-y-1">
    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider px-2 py-1 mb-1">Pengaturan</h4>

    {{-- 1. Profile --}}
    <div class="p-3 rounded-2xl hover:bg-slate-50 transition-all flex items-center gap-3.5">
        <div class="w-11 h-11 rounded-2xl bg-emerald-100/80 text-emerald-600 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
            </svg>
        </div>
        <div class="flex-1 min-w-0">
            <h5 class="font-bold text-sm text-slate-800">Profile</h5>
            <p class="text-xs text-slate-400 truncate">Nama: {{ $siswa->nama_lengkap }} ({{ $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }})</p>
        </div>
    </div>

    <div class="border-t border-slate-100 my-1"></div>

    {{-- 2. Keamanan (Ubah Password) --}}
    <a href="{{ route('siswa.password') }}" class="p-3 rounded-2xl hover:bg-slate-50 transition-all flex items-center gap-3.5 group">
        <div class="w-11 h-11 rounded-2xl bg-emerald-100/80 text-emerald-600 flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
            </svg>
        </div>
        <div class="flex-1 min-w-0">
            <h5 class="font-bold text-sm text-slate-800 group-hover:text-emerald-600 transition-colors">Keamanan</h5>
            <p class="text-xs text-slate-400">Ubah Password Akun Siswa</p>
        </div>
        <svg class="w-4 h-4 text-slate-300 group-hover:text-emerald-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
    </a>

    <div class="border-t border-slate-100 my-1"></div>

    {{-- 3. Tampilan --}}
    <div class="p-3 rounded-2xl hover:bg-slate-50 transition-all flex items-center gap-3.5">
        <div class="w-11 h-11 rounded-2xl bg-emerald-100/80 text-emerald-600 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 3c-4.97 0-9 4.03-9 9s4.03 9 9 9c.83 0 1.5-.67 1.5-1.5 0-.39-.15-.74-.39-1.01-.23-.26-.38-.61-.38-.99 0-.83.67-1.5 1.5-1.5H16c2.76 0 5-2.24 5-5 0-4.42-4.03-8-9-8zm-5.5 9c-.83 0-1.5-.67-1.5-1.5S5.67 9 6.5 9 8 9.67 8 10.5 7.33 12 6.5 12zm3-4C8.67 8 8 7.33 8 6.5S8.67 5 9.5 5s1.5.67 1.5 1.5S10.33 8 9.5 8zm5 0c-.83 0-1.5-.67-1.5-1.5S13.67 5 14.5 5s1.5.67 1.5 1.5S15.33 8 14.5 8zm3 4c-.83 0-1.5-.67-1.5-1.5S16.67 9 17.5 9s1.5.67 1.5 1.5-.67 1.5-1.5 1.5z"/>
            </svg>
        </div>
        <div class="flex-1 min-w-0">
            <h5 class="font-bold text-sm text-slate-800">Tampilan</h5>
            <p class="text-xs text-slate-400">Tema hijau</p>
        </div>
    </div>

    <div class="border-t border-slate-100 my-1"></div>

    @include('siswa-portal.akun.keluar')
</div>
