{{-- ======== MODAL POPUP KHUSUS PRESENSI TERKUNCI ======== --}}
@if(isset($lockedPresensi) && $lockedPresensi)
@php
    $tglLockedStr = \Carbon\Carbon::parse($lockedPresensi->tanggal)->locale('id')->isoFormat('dddd, D MMMM Y');
@endphp
<div id="modal-locked-popup" class="fixed inset-0 z-[110] flex items-center justify-center p-4 bg-slate-950/75 backdrop-blur-sm animate-fade-in">
    <div class="bg-white rounded-3xl max-w-sm w-full p-6 text-center shadow-2xl border border-rose-200 transform transition-all animate-scale-up relative">

        {{-- Tombol X Tutup --}}
        <button type="button" onclick="closeLockedPopup()" class="absolute top-4 right-4 w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-800 flex items-center justify-center transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>

        {{-- Ikon Gembok Merah --}}
        <div class="w-16 h-16 mx-auto mb-3.5 rounded-full bg-rose-100 flex items-center justify-center text-rose-600 shadow-md shadow-rose-200">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
            </svg>
        </div>

        <h3 class="text-lg font-black text-slate-900 leading-tight">Presensi Anda Terkunci</h3>

        <p class="text-xs text-slate-600 mt-2 leading-relaxed">
            Anda tidak melakukan <strong>absen pulang</strong> pada hari <br><span class="font-bold text-rose-600 bg-rose-50 px-2 py-0.5 rounded-md border border-rose-100 inline-block mt-1">{{ $tglLockedStr }}</span>.
        </p>

        <p class="text-[11px] text-slate-500 mt-2 leading-relaxed">
            Sistem mengunci absen masuk Anda hari ini sampai diizinkan / dibuka oleh admin.
        </p>

        {{-- Kotak Hubungi Admin --}}
        <div class="mt-4 p-3 bg-rose-50/80 border border-rose-200/80 rounded-2xl text-[11px] font-semibold text-rose-800 flex items-start gap-2 text-left">
            <span class="text-base shrink-0">💬</span>
            <span class="leading-snug">Silakan hubungi <strong>Administrator Sekolah</strong> untuk membuka kunci kehadiran Anda.</span>
        </div>

        {{-- Tombol Tutup --}}
        <button type="button" onclick="closeLockedPopup()" class="w-full mt-4 py-3 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-xl shadow-md transition-all active:scale-95">
            Mengerti & Tutup
        </button>
    </div>
</div>
@endif
