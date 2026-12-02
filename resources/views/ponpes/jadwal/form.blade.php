    <form class="academic-editor-form" method="POST" action="{{ $edit ? route('ponpes.jadwal.update', $edit->id) : route('ponpes.jadwal.store') }}">
        @csrf
        @if ($edit)
            @method('PUT')
        @endif
        <div class="fields">
            @foreach (['kelas' => ['Kelas Ponpes', $kelas], 'mapel' => ['Mapel atau kegiatan', $mapel], 'pengajar' => ['Ustadz dan Ustadzah', $pengajar]] as $key => [$label, $items])
                <label>{{ $label }}
                    <select name="{{ $key }}_id" required>
                        <option value="">Pilih</option>
                        @foreach ($items as $item)
                            <option value="{{ $item->id }}" @selected(old($key.'_id', $edit?->{$key.'_id'}) == $item->id)>{{ $item->nama }}</option>
                        @endforeach
                    </select>
                </label>
            @endforeach
            <label>Hari
                <select name="hari" required>
                    @foreach ($hari as $key => $nama)
                        <option value="{{ $key }}" @selected(old('hari', $edit?->hari) == $key)>{{ $nama }}</option>
                    @endforeach
                </select>
            </label>
            <label>Mulai <input type="time" name="mulai" value="{{ old('mulai', substr($edit?->mulai ?? '', 0, 5)) }}" required></label>
            <label>Selesai <input type="time" name="selesai" value="{{ old('selesai', substr($edit?->selesai ?? '', 0, 5)) }}" required></label>
            <label>Berlaku mulai <input type="date" name="berlaku_mulai" value="{{ old('berlaku_mulai', $mulaiBerlaku) }}" required></label>
            <button>Simpan</button>
            @if ($edit)
                <a href="{{ route('ponpes.jadwal.index') }}">Batal</a>
            @endif
        </div>
    </form>
