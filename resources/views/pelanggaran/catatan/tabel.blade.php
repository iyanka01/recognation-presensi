<section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm" aria-labelledby="judul-riwayat-pelanggaran">
    <div class="border-b border-slate-100 px-5 py-4">
        <h2 id="judul-riwayat-pelanggaran" class="font-bold text-slate-900">{{ $pelanggaran ? 'Riwayat pelanggaran' : 'Riwayat sanksi' }}</h2>
        <p class="mt-1 text-sm text-slate-600">{{ $rows->total() }} catatan ditemukan</p>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-emerald-50 text-emerald-950">
                <tr>
                    <th class="p-3">No.</th><th class="p-3">Nama</th><th class="p-3">Kelas</th>
                    @if($modul === 'siswa')
                        <th class="p-3">Bentuk Pelanggaran</th><th class="p-3">Bobot</th>
                    @else
                        <th class="p-3">Surat</th>
                    @endif
                    <th class="p-3">Diinput Oleh</th><th class="p-3">Tanggal</th><th class="p-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($rows as $item)
                    <tr>
                        <td class="p-3">{{ $rows->firstItem() + $loop->index }}</td>
                        <td class="p-3 font-semibold">{{ $item->nama_siswa }}</td>
                        <td class="p-3">{{ $item->nama_kelas }}</td>
                        @if($modul === 'siswa')
                            <td class="p-3 font-medium">{{ $item->nama_bentuk }}</td>
                            <td class="whitespace-nowrap p-3">
                                <span class="rounded-lg bg-emerald-50 px-2.5 py-1.5 text-xs font-bold tabular-nums text-emerald-900">
                                    {{ number_format($item->bobot, 0, ',', '.') }} poin
                                </span>
                            </td>
                        @else
                            <td class="p-3">
                                <a href="{{ route('pelanggaran.surat', $item->id) }}"
                                    aria-label="Unduh surat sanksi PDF untuk {{ $item->nama_siswa }}"
                                    class="inline-flex min-h-10 items-center gap-1.5 whitespace-nowrap rounded-lg border border-emerald-200 px-3 text-sm font-semibold text-emerald-800 hover:bg-emerald-50">
                                    <i class="ti ti-download" aria-hidden="true"></i> Unduh PDF
                                </a>
                            </td>
                        @endif
                        <td class="p-3">{{ $item->diinput_oleh }}</td>
                        <td class="whitespace-nowrap p-3">{{ \Carbon\Carbon::parse($item->tanggal)->locale('id')->isoFormat('D MMM Y') }}</td>
                        <td class="p-3">@include('pelanggaran.aksi', ['kelompok' => 'catatan', 'ikon' => true])</td>
                    </tr>
                @empty
                    <tr><td colspan="{{ $pelanggaran ? 8 : 7 }}" class="p-6 text-center text-slate-600">{{ $pelanggaran ? 'Belum ada pelanggaran yang cocok.' : 'Belum ada sanksi yang cocok.' }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($rows->hasPages()) <div class="p-4">{{ $rows->links() }}</div> @endif
</section>
