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
                    <p class="mt-1 text-xs text-slate-600">
                        {{ $libur->departemen?->nama_departemen ?? 'Semua Departemen' }}
                        @if(!$departemenId && $libur->perlu_ditinjau) · Perlu ditinjau @endif
                    </p>
                    @if(!$departemenId && $libur->perlu_ditinjau)
                        <form action="{{ route('hari-libur.review', $libur->id) }}" method="POST" class="mt-2 flex flex-wrap gap-2">
                            @csrf @method('PATCH')
                            <select name="departemen_id" aria-label="Cakupan {{ $libur->keterangan }}" class="rounded-lg border border-slate-300 px-2 py-1 text-xs">
                                <option value="">Semua Departemen</option>
                                @foreach($departemens as $departemen)
                                    <option value="{{ $departemen->id }}">{{ $departemen->nama_departemen }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="rounded-lg border border-blue-200 px-2 py-1 text-xs font-semibold text-blue-900">Simpan cakupan</button>
                        </form>
                    @endif
                </div>
                @if(!$departemenId || $libur->departemen_id === $departemenId)
                <form action="{{ route('hari-libur.destroy', $libur->id) }}" method="POST" onsubmit="return confirm('Hapus hari libur ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" title="Hapus" aria-label="Hapus {{ $libur->keterangan }}"
                        class="grid h-10 w-10 place-items-center rounded-lg border border-rose-200 text-rose-700 hover:bg-rose-50">
                        <i class="ti ti-trash" aria-hidden="true"></i>
                    </button>
                </form>
                @endif
            </li>
        @empty
            <li class="px-5 py-8 text-center text-sm text-slate-600">{{ $rutin ? 'Belum ada libur mingguan.' : 'Belum ada libur tanggal tertentu.' }}</li>
        @endforelse
    </ul>
</section>
