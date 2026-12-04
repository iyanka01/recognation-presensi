<section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
        <h2 class="flex items-center gap-2 font-bold text-slate-900"><i class="ti {{ $ikon }} text-blue-800" aria-hidden="true"></i>{{ $judul }}</h2>
        <span class="rounded-full bg-blue-50 px-2.5 py-1 text-xs font-bold text-blue-900">{{ $daftar->count() }}</span>
    </div>
    <ul class="divide-y divide-slate-100">
        @forelse($daftar as $libur)
            @php($tanggal = $rutin || !$libur->tanggal ? null : \Carbon\Carbon::parse($libur->tanggal)->locale('id'))
            <li class="flex items-start justify-between gap-3 px-5 py-3.5 hover:bg-slate-50">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2 text-sm font-bold text-slate-900">
                        @if($rutin)
                            <span>Setiap {{ $libur->hari }}</span>
                        @elseif($tanggal)
                            <time datetime="{{ $tanggal->toDateString() }}">{{ $tanggal->isoFormat('dddd, D MMMM Y') }}</time>
                            @if($tanggal->isToday())
                                <span class="rounded-md bg-blue-100 px-2 py-0.5 text-xs text-blue-900">Hari ini</span>
                            @elseif($tanggal->lt(today()))
                                <span class="rounded-md bg-slate-100 px-2 py-0.5 text-xs text-slate-700">Berlalu</span>
                            @endif
                        @else
                            <span>Tanggal belum tersedia</span>
                        @endif
                    </div>
                    <p class="mt-1 break-words text-sm text-slate-600">{{ $libur->keterangan }}</p>
                </div>
                <form action="{{ route('hari-libur.destroy', $libur->id) }}" method="POST" onsubmit="return confirm('Hapus hari libur ini dari kalender bersama?')">
                    @csrf @method('DELETE')
                    <button type="submit" title="Hapus" aria-label="Hapus {{ $libur->keterangan }}"
                        class="grid h-10 w-10 place-items-center rounded-lg border border-rose-200 text-rose-700 hover:bg-rose-50">
                        <i class="ti ti-trash" aria-hidden="true"></i>
                    </button>
                </form>
            </li>
        @empty
            <li class="px-5 py-8 text-center text-sm text-slate-600">{{ $rutin ? 'Belum ada libur mingguan.' : 'Belum ada libur tanggal tertentu.' }}</li>
        @endforelse
    </ul>
</section>
