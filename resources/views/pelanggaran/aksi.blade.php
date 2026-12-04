@php($ikon = $ikon ?? false)
<div class="flex flex-wrap items-center gap-2">
    <a class="{{ $ikon ? 'inline-flex h-10 w-10 items-center justify-center rounded-lg border border-emerald-200 text-emerald-800 hover:bg-emerald-50' : 'font-semibold text-emerald-800' }}"
        href="{{ route('pelanggaran.'.$kelompok, ['modul' => $modul, 'edit' => $item->id]) }}{{ $ikon ? '#form-pelanggaran' : '' }}"
        @if($ikon) aria-label="Edit {{ $modul === 'sanksi' ? 'sanksi' : 'pelanggaran' }} {{ $item->nama_siswa }}" title="Edit" @endif>
        @if($ikon) <i class="ti ti-pencil text-lg" aria-hidden="true"></i> @else Edit @endif
    </a>
    <form method="POST" action="{{ route('pelanggaran.'.$kelompok.'.destroy', [$modul, $item->id]) }}"
        onsubmit="return confirm('Hapus data ini?')">
        @csrf
        @method('DELETE')
        <button class="{{ $ikon ? 'inline-flex h-10 w-10 items-center justify-center rounded-lg border border-rose-200 text-rose-700 hover:bg-rose-50' : 'font-semibold text-rose-700' }}"
            @if($ikon) aria-label="Hapus {{ $modul === 'sanksi' ? 'sanksi' : 'pelanggaran' }} {{ $item->nama_siswa }}" title="Hapus" @endif>
            @if($ikon) <i class="ti ti-trash text-lg" aria-hidden="true"></i> @else Hapus @endif
        </button>
    </form>
</div>
