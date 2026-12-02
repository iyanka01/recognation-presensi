@extends('ponpes.layouts.app')
@section('title', 'Data Kelas Ponpes')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/ponpes/kelas.css') }}">
@endpush
@section('content')
    <div class="kelas-directory">
        <header class="kelas-banner">
            <div>
                <h1>Data Kelas Ponpes</h1>
                <p>Kelola kelas dan keanggotaan santri pesantren.</p>
            </div>
            <dl class="kelas-totals">
                <div><dt>Total kelas</dt><dd>{{ $kelasPonpes->count() }}</dd></div>
                <div><dt>Berisi santri</dt><dd>{{ $kelasTerisi }}</dd></div>
                <div><dt>Kelas kosong</dt><dd>{{ $kelasPonpes->count() - $kelasTerisi }}</dd></div>
            </dl>
        </header>

        <section aria-labelledby="daftar-kelas">
            <div class="kelas-tools">
                <h2 id="daftar-kelas">Daftar kelas <span>{{ $hasil->count() }}</span></h2>
                <form method="GET" action="{{ route('ponpes.kelas.data') }}" role="search">
                    <input type="search" name="cari" aria-label="Cari nama kelas" value="{{ $cari }}" placeholder="Cari nama kelas…" maxlength="100">
                    <button class="secondary">Cari</button>
                    @if ($cari !== '')
                        <a href="{{ route('ponpes.kelas.data') }}">Reset</a>
                    @endif
                </form>
                <details class="kelas-create" @if(old('form') === 'tambah') open @endif>
                    <summary class="button">+ Tambah kelas</summary>
                    <form class="kelas-editor" method="POST" action="{{ route('ponpes.kelas.store') }}">
                        @csrf
                        <input type="hidden" name="form" value="tambah">
                        <label>Nama kelas baru
                            <input name="nama" value="{{ old('form') === 'tambah' ? old('nama') : '' }}" required maxlength="150">
                        </label>
                        <button>Simpan kelas</button>
                    </form>
                </details>
            </div>
            @if($hasil->isEmpty())
                <p class="kelas-empty">{{ $cari === '' ? 'Belum ada kelas Ponpes. Klik Tambah kelas untuk memulai.' : 'Tidak ada kelas yang cocok dengan pencarian.' }}</p>
            @else
                <ul class="kelas-list">
                    @foreach($hasil as $item)
                        <li class="kelas-tile">
                            <div class="kelas-info">
                                <span class="kelas-emblem" aria-hidden="true"><i class="ti ti-book"></i></span>
                                <div>
                                    <h3>{{ $item->nama }}</h3>
                                    <p>{{ $item->jumlah ? $item->jumlah.' santri' : 'Belum ada santri' }}</p>
                                </div>
                            </div>
                            <div class="kelas-actions">
                                <a class="button secondary" href="{{ route('ponpes.kelas.index', ['pondok' => $item->id]) }}">Kelola santri <span aria-hidden="true">→</span></a>
                                <details @if(old('form') === 'edit-'.$item->id) open @endif>
                                    <summary>Ubah nama</summary>
                                    <form class="kelas-editor" method="POST" action="{{ route('ponpes.kelas.update', $item->id) }}">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="form" value="edit-{{ $item->id }}">
                                        <label>Nama kelas
                                            <input name="nama" value="{{ old('form') === 'edit-'.$item->id ? old('nama') : $item->nama }}" required maxlength="150">
                                        </label>
                                        <button>Simpan</button>
                                    </form>
                                </details>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
@endsection
