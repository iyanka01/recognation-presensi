<section aria-labelledby="judul-daftar-bentuk" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="flex flex-wrap items-end justify-between gap-4 p-5">
        <div>
            <h2 id="judul-daftar-bentuk" class="font-bold text-slate-900">Daftar bentuk pelanggaran</h2>
            <p class="mt-1 text-sm text-slate-600">{{ $rows->total() }} hasil</p>
        </div>
        <form method="GET" action="{{ $url }}" role="search" class="flex w-full flex-wrap items-end gap-2 xl:w-auto">
            <label class="relative min-w-0 flex-1">
                <span class="sr-only">Cari bentuk pelanggaran</span>
                <i class="ti ti-search pointer-events-none absolute left-3 top-3.5 text-slate-500" aria-hidden="true"></i>
                <input name="cari" type="search" maxlength="150" value="{{ request('cari') }}" placeholder="Cari bentuk pelanggaran"
                    class="min-h-11 w-full min-w-44 rounded-xl border border-slate-300 pl-9 pr-3 text-sm">
            </label>
            <label class="min-w-0 flex-1">
                <span class="sr-only">Filter kategori pelanggaran</span>
                <select name="kategori_id" class="min-h-11 w-full min-w-36 rounded-xl border border-slate-300 px-3 text-sm">
                    <option value="">Semua kategori</option>
                    @foreach($kategori as $item)
                        <option value="{{ $item->id }}" @selected((string) $item->id === request('kategori_id'))>{{ $item->nama }}</option>
                    @endforeach
                </select>
            </label>
            <button class="min-h-11 rounded-xl border border-emerald-200 px-4 text-sm font-bold text-emerald-900 hover:bg-emerald-50">Tampilkan</button>
            @if(filled(request('cari')) || filled(request('kategori_id')))
                <a href="{{ $url }}" class="inline-flex min-h-11 items-center px-2 text-sm font-semibold text-emerald-800">Reset</a>
            @endif
        </form>
    </div>

    @if($rows->isEmpty())
        <div class="border-t border-slate-100 px-5 py-12 text-center">
            <i class="ti ti-list-details text-3xl text-emerald-700" aria-hidden="true"></i>
            @if(filled(request('cari')) || filled(request('kategori_id')))
                <p class="mt-2 font-bold text-slate-900">Bentuk pelanggaran tidak ditemukan</p>
                <p class="mt-1 text-sm text-slate-600">Ubah kata kunci atau pilih kategori lain.</p>
            @else
                <p class="mt-2 font-bold text-slate-900">Belum ada bentuk pelanggaran</p>
                @if($kelola && $kategori->isEmpty())
                    <a href="{{ route('pelanggaran.master', ['modul' => 'kategori', 'tambah' => 1]) }}#form-kategori"
                        class="mt-2 inline-block text-sm font-semibold text-emerald-800">Tambahkan kategori terlebih dahulu</a>
                @endif
            @endif
        </div>
    @else
        <div class="overflow-x-auto border-t border-slate-100">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-700">
                    <tr>
                        <th scope="col" class="px-3 py-3 sm:px-5">No.</th>
                        <th scope="col" class="px-3 py-3">Bentuk pelanggaran</th>
                        <th scope="col" class="px-3 py-3">Kategori</th>
                        <th scope="col" class="px-3 py-3">Bobot</th>
                        @if($kelola) <th scope="col" class="px-3 py-3 sm:pr-5">Aksi</th> @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($rows as $item)
                        <tr class="hover:bg-emerald-50/50">
                            <td class="px-3 py-3 tabular-nums text-slate-600 sm:px-5">{{ $rows->firstItem() + $loop->index }}</td>
                            <th scope="row" class="break-words px-3 py-3 font-bold text-slate-900">{{ $item->nama }}</th>
                            <td class="px-3 py-3">
                                <span class="inline-flex rounded-lg bg-slate-100 px-2.5 py-1.5 text-xs font-semibold text-slate-700">{{ $item->nama_kategori }}</span>
                            </td>
                            <td class="whitespace-nowrap px-3 py-3">
                                <span class="inline-flex rounded-lg bg-emerald-50 px-2.5 py-1.5 text-xs font-bold tabular-nums text-emerald-900">{{ number_format($item->bobot, 0, ',', '.') }} poin</span>
                            </td>
                            @if($kelola)
                                <td class="px-3 py-3">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('pelanggaran.master', ['modul' => 'bentuk', 'edit' => $item->id, 'kategori_id' => request('kategori_id')]) }}#form-bentuk"
                                            aria-label="Edit {{ $item->nama }}" title="Edit"
                                            class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-emerald-200 text-emerald-800 hover:bg-emerald-50">
                                            <i class="ti ti-pencil text-lg" aria-hidden="true"></i>
                                        </a>
                                        <form method="POST" action="{{ route('pelanggaran.master.destroy', ['bentuk', $item->id]) }}" onsubmit="return confirm('Hapus bentuk pelanggaran ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button aria-label="Hapus {{ $item->nama }}" title="Hapus"
                                                class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-rose-200 text-rose-700 hover:bg-rose-50">
                                                <i class="ti ti-trash text-lg" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($rows->hasPages()) <div class="border-t border-slate-100 p-4">{{ $rows->links() }}</div> @endif
    @endif
</section>
