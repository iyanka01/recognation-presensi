<section aria-labelledby="judul-log-presensi" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"
    x-data="{ dipilih: [], semuaId: @js($presensi->pluck('id')->values()), get semuaDipilih() { return this.semuaId.length > 0 && this.dipilih.length === this.semuaId.length } }">
    <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4">
        <div>
            <h2 id="judul-log-presensi" class="font-bold text-slate-900">Riwayat presensi</h2>
            <p class="mt-1 text-sm text-slate-600">
                @if($isFilteringDate)
                    Tanggal dipilih: {{ $tanggal }}
                @else
                    Catatan hari ini dan presensi sebelumnya yang belum ditutup.
                @endif
            </p>
        </div>
        <span class="rounded-full bg-blue-50 px-3 py-1.5 text-sm font-bold text-blue-900">{{ number_format($presensi->count(), 0, ',', '.') }} catatan</span>
    </div>

    @if($presensi->isEmpty())
        <div class="border-t border-slate-100 px-5 py-12 text-center">
            <i class="ti ti-calendar-off text-3xl text-blue-700" aria-hidden="true"></i>
            <p class="mt-2 font-bold text-slate-900">Belum ada data presensi</p>
            <p class="mt-1 text-sm text-slate-600">Coba pilih tanggal lain untuk melihat riwayat.</p>
        </div>
    @else
        @include('presensi.log.reset')
        <div class="overflow-x-auto border-t border-slate-100" role="region" aria-label="Tabel riwayat presensi" tabindex="0">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-700">
                    <tr>
                        <th scope="col" class="w-12 px-4 py-3">
                            <input type="checkbox" aria-label="Pilih semua catatan" :checked="semuaDipilih"
                                x-effect="$el.indeterminate = dipilih.length > 0 && !semuaDipilih"
                                @change="dipilih = $event.target.checked ? [...semuaId] : []" class="h-4 w-4 cursor-pointer accent-blue-700">
                        </th>
                        <th scope="col" class="py-3 pr-3">No.</th>
                        <th scope="col" class="p-3">Nama dan tipe</th>
                        <th scope="col" class="p-3">Tanggal</th>
                        <th scope="col" class="whitespace-nowrap p-3">Jam masuk</th>
                        <th scope="col" class="whitespace-nowrap p-3">Jam pulang</th>
                        <th scope="col" class="p-3">Status</th>
                        <th scope="col" class="p-3">Lokasi GPS</th>
                        <th scope="col" class="p-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($presensi as $p)
                        @include('presensi.log.baris')
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
