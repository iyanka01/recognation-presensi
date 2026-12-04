<section aria-labelledby="judul-riwayat-pelanggaran" class="rounded-3xl border border-emerald-100 bg-white p-4">
    <h2 id="judul-riwayat-pelanggaran" class="mb-3 text-base font-extrabold text-emerald-950">Riwayat pelanggaran</h2>
    <ul class="space-y-2">
        @forelse($pelanggaran as $catatan)
            <li class="flex flex-wrap items-start justify-between gap-2 rounded-2xl bg-emerald-50 p-3">
                <div class="min-w-0">
                    <h3 class="break-words text-sm font-bold text-emerald-950">{{ $catatan->nama_bentuk }}</h3>
                    <p class="mt-1 text-xs text-emerald-900">
                        <time datetime="{{ $catatan->tanggal }}">{{ \Carbon\Carbon::parse($catatan->tanggal)->locale('id')->isoFormat('D MMM Y') }}</time>
                        · {{ $catatan->nama_kelas }}
                    </p>
                </div>
                <span class="rounded-lg bg-white px-2 py-1 text-xs font-bold text-emerald-900">{{ number_format($catatan->bobot, 0, ',', '.') }} poin</span>
            </li>
        @empty
            <li class="rounded-2xl bg-emerald-50 p-3 text-sm text-emerald-900">Belum ada catatan pelanggaran.</li>
        @endforelse
    </ul>
    @if($pelanggaran->hasPages())
        <div class="mt-3">{{ $pelanggaran->links() }}</div>
    @endif
</section>
