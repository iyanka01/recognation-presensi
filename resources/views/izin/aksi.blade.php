<div class="flex flex-wrap items-center gap-2">
    @if($approval !== 'approved')
        <form action="{{ route('izin.approve', ['id' => $izin->id] + $parameterTipe) }}" method="POST" onsubmit="return confirm('Setujui pengajuan izin ini?')">
            @csrf
            <button class="min-h-10 rounded-lg bg-blue-800 px-3 text-xs font-bold text-white hover:bg-blue-900">Setujui</button>
        </form>
    @endif
    @if($approval !== 'rejected')
        <form action="{{ route('izin.reject', ['id' => $izin->id] + $parameterTipe) }}" method="POST" onsubmit="return confirm('Tolak pengajuan izin ini?')">
            @csrf
            <button class="min-h-10 rounded-lg border border-rose-200 px-3 text-xs font-bold text-rose-700 hover:bg-rose-50">Tolak</button>
        </form>
    @endif
    <form action="{{ route('izin.destroy', ['id' => $izin->id] + $parameterTipe) }}" method="POST" onsubmit="return confirm('Hapus catatan perizinan ini secara permanen?')">
        @csrf
        @method('DELETE')
        <button title="Hapus" aria-label="Hapus izin {{ $user?->nama_lengkap ?? '' }}"
            class="grid h-10 w-10 place-items-center rounded-lg border border-slate-200 text-rose-700 hover:bg-rose-50">
            <i class="ti ti-trash" aria-hidden="true"></i>
        </button>
    </form>
</div>
