@extends('ponpes.layouts.app')
@section('title', 'Pengaturan Ponpes')
@section('content')
    <h1>Pengaturan Ponpes</h1>
    <div class="grid">
        <section class="card">
            <h2>Profil Ponpes</h2>
            <form class="stack" method="POST" action="{{ route('ponpes.pengaturan.update') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <label>Nama Ponpes <input name="nama" required maxlength="150" value="{{ old('nama', $pengaturan?->nama) }}"></label>
                <label>Alamat <textarea name="alamat" maxlength="2000">{{ old('alamat', $pengaturan?->alamat) }}</textarea></label>
                @if ($pengaturan?->logo)
                    <img src="{{ asset('storage/'.$pengaturan->logo) }}" alt="Logo Ponpes" width="72">
                @endif
                <label>Logo (PNG, JPEG, atau WebP, maksimal 2 MB) <input type="file" name="logo" accept="image/png,image/jpeg,image/webp"></label>
                <div><button>Simpan profil</button></div>
            </form>
        </section>
        <section class="card">
            <h2>Hari libur Ponpes</h2>
            @php($hari = \App\Services\Ponpes\Jadwal\JadwalService::HARI)
            <form class="stack" method="POST" action="{{ route('ponpes.libur.store') }}">
                @csrf
                <label>Tipe
                    <select name="tipe">
                        <option value="tanggal">Tanggal tertentu</option>
                        <option value="hari" @selected(old('tipe') === 'hari')>Hari rutin mingguan</option>
                    </select>
                </label>
                <label>Tanggal tertentu <input type="date" name="tanggal" value="{{ old('tanggal') }}"></label>
                <label>Hari rutin
                    <select name="hari">
                        <option value="">Pilih hari</option>
                        @foreach ($hari as $key => $nama)
                            <option value="{{ $key }}" @selected(old('hari') == $key)>{{ $nama }}</option>
                        @endforeach
                    </select>
                </label>
                <label>Keterangan <input name="keterangan" value="{{ old('keterangan') }}" required maxlength="255"></label>
                <div><button>Tambah libur</button></div>
            </form>
            <ul class="rows">
                @forelse ($libur as $item)
                    <li>
                        <form method="POST" action="{{ route('ponpes.libur.destroy', $item->id) }}" class="actions">
                            @csrf
                            @method('DELETE')
                            <span>{{ $item->tanggal ?? 'Setiap '.$hari[$item->hari] }} · {{ $item->keterangan }}</span>
                            <button class="module-remove">Hapus</button>
                        </form>
                    </li>
                @empty
                    <li>Belum ada hari libur Ponpes.</li>
                @endforelse
            </ul>
        </section>
    </div>
    @include('ponpes.pengaturan.tampilan-login')
    @include('ponpes.pengaturan.kop')
@endsection
