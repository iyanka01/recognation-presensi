<div x-show="dipilih.length" style="display: none" class="flex flex-wrap items-center justify-between gap-3 border-t border-rose-100 bg-rose-50 px-5 py-3">
    <span aria-live="polite" class="text-sm font-semibold text-rose-900"><span x-text="dipilih.length"></span> catatan dipilih</span>
    <div class="flex flex-wrap items-center gap-3">
        <button type="button" @click="dipilih = []" class="min-h-10 px-2 text-sm font-semibold text-slate-700">Batalkan pilihan</button>
        <form action="{{ route('presensi.bulkDestroy') }}" method="POST" onsubmit="return confirm('Reset dan hapus catatan presensi yang dipilih?')">
            @csrf
            <template x-for="id in dipilih" :key="id">
                <input type="hidden" name="ids[]" :value="id">
            </template>
            <button type="submit" class="inline-flex min-h-10 items-center gap-2 rounded-lg bg-rose-700 px-3 text-sm font-semibold text-white hover:bg-rose-800">
                <i class="ti ti-trash" aria-hidden="true"></i> Reset Terpilih
            </button>
        </form>
    </div>
</div>
