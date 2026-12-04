<div class="flex flex-wrap items-center gap-2">
    <a href="{{ route('kegiatan-khusus.scan', $k->id) }}" target="_blank" rel="noopener"
        aria-label="Buka scanner {{ $k->nama_kegiatan }} di tab baru"
        class="inline-flex min-h-10 items-center gap-1.5 rounded-lg bg-blue-800 px-3 text-xs font-bold text-white hover:bg-blue-900">
        <i class="ti ti-qrcode" aria-hidden="true"></i> Scanner
    </a>
    <a href="{{ route('kegiatan-khusus.peserta', $k->id) }}" title="Peserta" aria-label="Peserta {{ $k->nama_kegiatan }}"
        class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-blue-200 text-blue-800 hover:bg-blue-50">
        <i class="ti ti-users" aria-hidden="true"></i>
    </a>
    <button type="button" onclick="openEditModal(@js($k))" title="Edit" aria-label="Edit {{ $k->nama_kegiatan }}"
        class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-blue-200 text-blue-800 hover:bg-blue-50">
        <i class="ti ti-pencil" aria-hidden="true"></i>
    </button>
    <form action="{{ route('kegiatan-khusus.destroy', $k->id) }}" method="POST" onsubmit="return confirm('Hapus kegiatan ini beserta seluruh data absensinya?')">
        @csrf @method('DELETE')
        <button type="submit" title="Hapus" aria-label="Hapus {{ $k->nama_kegiatan }}"
            class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-rose-200 text-rose-700 hover:bg-rose-50">
            <i class="ti ti-trash" aria-hidden="true"></i>
        </button>
    </form>
</div>
