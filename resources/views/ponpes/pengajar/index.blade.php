@extends('ponpes.layouts.app')
@section('title', 'Data Ustadz dan Ustadzah')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/ponpes/pengajar.css') }}">
@endpush
@section('content')
<div class="pengajar-page">
    <header class="pengajar-banner">
        <div>
            <h1>Data Ustadz dan Ustadzah</h1>
            <p>Kelola daftar pengajar pesantren dan tambahkan guru dari departemen asal.</p>
        </div>
        <dl><dt>Pengajar terdaftar</dt><dd>{{ $pengajar->count() }}</dd></dl>
    </header>
    <div class="pengajar-columns">
        <section class="card module-panel pengajar-panel">
            <header class="module-panel-heading">
                <h2>Tarik data guru</h2>
                @if ($departemen)<span class="module-count">{{ $pilihan->count() }} tersedia</span>@endif
            </header>
            <form method="GET" action="{{ route('ponpes.pengajar.index') }}" class="fields module-filters">
                <label>Departemen
                    <select name="departemen" required>
                        <option value="">Pilih departemen</option>
                        @foreach ($departemens as $item)
                            <option value="{{ $item->id }}" @selected($departemen === $item->id)>{{ $item->nama_departemen }}</option>
                        @endforeach
                        <option value="tanpa-departemen" @selected($departemen === 'tanpa-departemen')>Belum terhubung ke departemen</option>
                    </select>
                </label>
                <button class="secondary">Tampilkan guru</button>
            </form>
            <ul class="module-list">
                @forelse ($pilihan as $item)
                    <li>
                        <form method="POST" action="{{ route('ponpes.pengajar.store') }}" class="module-list-row">
                            @csrf
                            <input type="hidden" name="guru_id" value="{{ $item->id }}">
                            <span class="pengajar-person">
                                <span class="pengajar-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(trim($item->nama_lengkap ?? ''), 0, 1)) }}</span>
                                <strong>{{ $item->nama_lengkap }}</strong>
                            </span>
                            <button class="secondary" aria-label="Tambahkan {{ $item->nama_lengkap }}">Tambahkan</button>
                        </form>
                    </li>
                @empty
                    <li class="module-empty">{{ $departemen ? 'Tidak ada guru yang bisa ditambahkan dari departemen ini.' : 'Pilih departemen untuk menampilkan guru.' }}</li>
                @endforelse
            </ul>
        </section>
        <section class="card module-panel pengajar-panel">
            <header class="module-panel-heading"><h2>Daftar pengajar Ponpes</h2></header>
            <ul class="module-list">
                @forelse ($pengajar as $item)
                    <li>
                        <form method="POST" action="{{ route('ponpes.pengajar.destroy', $item->id) }}" class="module-list-row">
                            @csrf
                            @method('DELETE')
                            <span class="pengajar-person">
                                <span class="pengajar-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(trim($item->nama_lengkap ?? ''), 0, 1)) }}</span>
                                <strong>{{ $item->nama_lengkap }}</strong>
                            </span>
                            <button class="module-remove" aria-label="Keluarkan {{ $item->nama_lengkap }}">Keluarkan</button>
                        </form>
                    </li>
                @empty
                    <li class="module-empty">Belum ada pengajar Ponpes yang ditambahkan.</li>
                @endforelse
            </ul>
        </section>
    </div>
</div>
@endsection
