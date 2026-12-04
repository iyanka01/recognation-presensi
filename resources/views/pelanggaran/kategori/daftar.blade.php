<section aria-labelledby="judul-daftar-kategori" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="flex flex-wrap items-end justify-between gap-4 p-5">
        <div>
            <h2 id="judul-daftar-kategori" class="font-bold text-slate-900">Daftar kategori</h2>
            <p class="mt-1 text-sm text-slate-600">{{ $rows->total() }} {{ filled(request('cari')) ? 'hasil pencarian' : 'kategori' }}</p>
        </div>
        <form method="GET" action="{{ $url }}" role="search" class="flex w-full flex-wrap items-end gap-2 sm:w-auto">
            <div class="min-w-0 flex-1">
                <label for="cari-kategori" class="sr-only">Cari kategori</label>
                <div class="relative">
                    <i class="ti ti-search pointer-events-none absolute left-3 top-3.5 text-slate-500" aria-hidden="true"></i>
                    <input id="cari-kategori" name="cari" type="search" maxlength="150" value="{{ request('cari') }}"
                        placeholder="Cari kategori"
                        class="min-h-11 w-full rounded-xl border border-slate-300 pl-9 pr-3 text-sm focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
                </div>
            </div>
            <button class="min-h-11 rounded-xl border border-emerald-200 px-4 text-sm font-bold text-emerald-900 hover:bg-emerald-50">Cari</button>
            @if(filled(request('cari')))
                <a href="{{ $url }}" class="inline-flex min-h-11 items-center px-2 text-sm font-semibold text-emerald-800">Reset</a>
            @endif
        </form>
    </div>

    @if($rows->isEmpty())
        <div class="border-t border-slate-100 px-5 py-12 text-center">
            <i aria-hidden="true" class="ti {{ filled(request('cari')) ? 'ti-search-off' : 'ti-category' }} text-3xl text-emerald-700"></i>
            <p class="mt-2 font-bold text-slate-900">{{ filled(request('cari')) ? 'Kategori tidak ditemukan' : 'Belum ada kategori' }}</p>
            @if(filled(request('cari')))
                <p class="mt-1 text-sm text-slate-600">Coba gunakan kata kunci lain.</p>
            @elseif($kelola)
                <a href="{{ route('pelanggaran.master', ['modul' => 'kategori', 'tambah' => 1]) }}#form-kategori" class="mt-2 inline-block text-sm font-semibold text-emerald-800">Tambah kategori pertama</a>
            @endif
        </div>
    @else
        <div class="overflow-x-auto border-t border-slate-100">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-700">
                    <tr>
                        <th scope="col" class="px-3 py-3 sm:px-5">No.</th>
                        <th scope="col" class="px-3 py-3">Nama kategori</th>
                        <th scope="col" class="px-3 py-3">Bentuk</th>
                        @if($kelola) <th scope="col" class="px-3 py-3 sm:pr-5">Aksi</th> @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($rows as $item)
                        <tr class="hover:bg-emerald-50/50">
                            <td class="px-3 py-3 tabular-nums text-slate-600 sm:px-5">{{ $rows->firstItem() + $loop->index }}</td>
                            <th scope="row" class="break-words px-3 py-3 font-bold text-slate-900">{{ $item->nama }}</th>
                            <td class="px-3 py-3">
                                <a href="{{ route('pelanggaran.master', ['modul' => 'bentuk', 'kategori_id' => $item->id]) }}"
                                    aria-label="{{ $item->jumlah_bentuk }} bentuk untuk kategori {{ $item->nama }}"
                                    class="inline-flex min-h-10 items-center rounded-lg bg-emerald-50 px-2.5 font-bold text-emerald-900 hover:bg-emerald-100">{{ $item->jumlah_bentuk }}</a>
                            </td>
                            @if($kelola)
                                <td class="px-3 py-3 sm:pr-5">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <a href="{{ route('pelanggaran.master', ['modul' => 'kategori', 'edit' => $item->id]) }}#form-kategori"
                                            aria-label="Edit kategori {{ $item->nama }}" title="Edit"
                                            class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-emerald-200 text-emerald-800 hover:bg-emerald-50">
                                            <i class="ti ti-pencil text-lg" aria-hidden="true"></i>
                                        </a>

                                        <form method="POST" action="{{ route('pelanggaran.master.destroy', ['kategori', $item->id]) }}" onsubmit="return confirm('Hapus kategori ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" aria-label="Hapus kategori {{ $item->nama }}" title="Hapus"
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
