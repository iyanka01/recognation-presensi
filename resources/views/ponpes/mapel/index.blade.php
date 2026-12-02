@extends('ponpes.layouts.app')
@section('title', 'Mapel & Kegiatan')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/ponpes/mapel.css') }}">
@endpush
@section('content')
    <div class="mapel-page">
        <header class="mapel-banner">
            <div>
                <h1>Mapel &amp; Kegiatan</h1>
                <p>Kelola mata pelajaran dan kegiatan untuk jadwal Ponpes.</p>
            </div>
            <dl><dt>Total entri</dt><dd>{{ $mapel->count() }}</dd></dl>
        </header>

        <div class="mapel-workspace">
            <section class="mapel-catalog" aria-labelledby="judul-daftar">
                <div class="mapel-toolbar">
                    <h2 id="judul-daftar">Daftar mapel &amp; kegiatan</h2>
                    <form method="GET" action="{{ route('ponpes.mapel.index') }}" role="search">
                        <input type="search" name="cari" value="{{ $cari }}" aria-label="Cari nama mapel atau kegiatan" placeholder="Cari nama…" maxlength="150">
                        <button class="secondary">Cari</button>
                        @if($cari !== '')
                            <a href="{{ route('ponpes.mapel.index') }}">Reset</a>
                        @endif
                    </form>
                </div>
                @if($cari !== '')
                    <p class="mapel-results">{{ $hasil->count() }} hasil untuk “{{ $cari }}”</p>
                @endif
                <ul class="mapel-list">
                    @forelse($hasil as $item)
                        <li>
                            <div class="mapel-name">
                                <span aria-hidden="true" class="mapel-icon"><i class="ti ti-book"></i></span>
                                <strong>{{ $item->nama }}</strong>
                            </div>
                            <details @if(old('form') === 'edit-'.$item->id) open @endif>
                                <summary>Ubah nama</summary>
                                <form method="POST" action="{{ route('ponpes.mapel.update', $item->id) }}" class="mapel-form">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="form" value="edit-{{ $item->id }}">
                                    <label>Nama mapel atau kegiatan
                                        <input name="nama" value="{{ old('form') === 'edit-'.$item->id ? old('nama') : $item->nama }}" maxlength="150" required>
                                    </label>
                                    <button>Simpan perubahan</button>
                                </form>
                            </details>
                        </li>
                    @empty
                        <li class="mapel-empty">{{ $cari === '' ? 'Belum ada mapel atau kegiatan yang terdaftar.' : 'Tidak ada nama yang cocok. Coba kata kunci lain.' }}</li>
                    @endforelse
                </ul>
            </section>
            <section class="mapel-add" id="tambah-mapel" aria-labelledby="judul-tambah">
                <h2 id="judul-tambah">Tambah mapel atau kegiatan</h2>
                <form method="POST" action="{{ route('ponpes.mapel.store') }}" class="mapel-form">
                    @csrf
                    <input type="hidden" name="form" value="tambah">
                    <label>Nama mapel atau kegiatan
                        <input name="nama" value="{{ old('form') === 'tambah' ? old('nama') : '' }}" placeholder="Contoh: Tahfiz" required maxlength="150">
                    </label>
                    <button>Tambahkan</button>
                </form>
            </section>
        </div>
    </div>
@endsection
