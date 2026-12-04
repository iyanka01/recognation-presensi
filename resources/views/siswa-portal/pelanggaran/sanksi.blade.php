<section aria-labelledby="judul-sanksi-siswa" class="rounded-3xl border border-emerald-100 bg-white p-4">
    <h2 id="judul-sanksi-siswa" class="mb-3 text-base font-extrabold text-emerald-950">Surat sanksi</h2>
    <ul class="space-y-2">
        @forelse($sanksi as $surat)
            <li class="flex flex-wrap items-center justify-between gap-2 rounded-2xl bg-emerald-50 p-3">
                <div>
                    <time datetime="{{ $surat->tanggal }}" class="block text-sm font-bold text-emerald-950">{{ \Carbon\Carbon::parse($surat->tanggal)->locale('id')->isoFormat('D MMM Y') }}</time>
                    <span class="text-xs text-emerald-900">{{ $surat->nama_kelas }}</span>
                </div>
                <a href="{{ route('siswa.pelanggaran.surat', $surat->id) }}"
                    class="inline-flex min-h-10 items-center rounded-xl border border-emerald-200 bg-white px-3 text-xs font-bold text-emerald-900 hover:bg-emerald-100">
                    Unduh PDF
                </a>
            </li>
        @empty
            <li class="rounded-2xl bg-emerald-50 p-3 text-sm text-emerald-900">Belum ada surat sanksi.</li>
        @endforelse
    </ul>
    @if($sanksi->hasPages())
        <div class="mt-3">{{ $sanksi->links() }}</div>
    @endif
</section>
