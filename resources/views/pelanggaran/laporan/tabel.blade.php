<section aria-labelledby="judul-rekap-pelanggaran" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="border-b border-slate-100 px-5 py-4">
        <h2 id="judul-rekap-pelanggaran" class="font-bold text-slate-900">Rekap per siswa dan kelas</h2>
        <p class="mt-1 text-sm text-slate-600">Diurutkan dari total poin tertinggi.</p>
    </div>

    @if($rows->isEmpty())
        <div class="px-5 py-12 text-center">
            <i class="ti ti-chart-bar text-3xl text-emerald-700" aria-hidden="true"></i>
            <p class="mt-2 font-bold text-slate-900">Belum ada pelanggaran yang cocok</p>
            <p class="mt-1 text-sm text-slate-600">Sesuaikan filter atau rentang tanggal untuk melihat data lainnya.</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-700">
                    <tr>
                        <th scope="col" class="p-3 sm:pl-5">No.</th>
                        <th scope="col" class="p-3">Nama siswa</th>
                        <th scope="col" class="p-3">Kelas</th>
                        <th scope="col" class="p-3 text-right">Jumlah</th>
                        <th scope="col" class="whitespace-nowrap p-3 text-right sm:pr-5">Total Poin</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($rows as $item)
                        <tr class="hover:bg-emerald-50/50">
                            <td class="p-3 tabular-nums text-slate-600 sm:pl-5">{{ $rows->firstItem() + $loop->index }}</td>
                            <th scope="row" class="break-words p-3 font-bold text-slate-900">{{ $item->nama_siswa }}</th>
                            <td class="p-3">{{ $item->nama_kelas }}</td>
                            <td class="p-3 text-right tabular-nums">{{ number_format($item->jumlah, 0, ',', '.') }}</td>
                            <td class="p-3 text-right sm:pr-5">
                                <span class="inline-flex rounded-lg bg-emerald-50 px-2.5 py-1.5 text-xs font-bold tabular-nums text-emerald-900">{{ number_format($item->bobot, 0, ',', '.') }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($rows->hasPages()) <div class="border-t border-slate-100 p-4">{{ $rows->links() }}</div> @endif
    @endif
</section>
