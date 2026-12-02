@extends('ponpes.layouts.app')
@section('title', 'Jadwal Ponpes')
@section('content')
    <header class="school-heading">
        <h1>Jadwal Pelajaran Ponpes</h1>
        <p>Kelola jadwal berdasarkan kelas, mata pelajaran, pengajar, dan jam belajar.</p>
    </header>
    @php
        $hari = \App\Services\Ponpes\Jadwal\JadwalService::HARI;
        $jadwalFilter = request()->only('kelas', 'tanggal', 'hari', 'tampilan');
    @endphp
    <details class="card academic-editor" @if($edit || $errors->any()) open @endif>
        <summary>{{ $edit ? 'Edit jadwal' : 'Tambah jadwal' }}</summary>
        @include('ponpes.jadwal.form')
    </details>

    <section class="card module-panel">
        <header class="module-panel-heading">
            <h2>{{ $tanggal ? $tanggal->locale('id')->isoFormat('dddd, D MMMM YYYY') : 'Jadwal mingguan' }}</h2>
            <span class="module-count">{{ $jadwal->count() }} jadwal</span>
        </header>
        <form method="GET" action="{{ route('ponpes.jadwal.index') }}" class="fields module-filters">
            <label>Kelas
                <select name="kelas">
                    <option value="">Semua kelas</option>
                    @foreach ($kelas as $item)
                        <option value="{{ $item->id }}" @selected($kelasFilter == $item->id)>{{ $item->nama }}</option>
                    @endforeach
                </select>
            </label>
            <label>Tanggal <input type="date" name="tanggal" value="{{ $tanggal?->toDateString() }}"></label>
            <input type="hidden" name="tampilan" value="{{ $tampilan }}">
            <button class="secondary">Tampilkan</button>
            @if ($tanggal || $kelasFilter)
                <a href="{{ route('ponpes.jadwal.index') }}">Reset</a>
            @endif
        </form>
        <nav class="school-tabs" aria-label="Filter hari dan tampilan jadwal">
            <a href="{{ route('ponpes.jadwal.index', ['kelas' => $kelasFilter, 'tampilan' => $tampilan]) }}" @if(!$hariFilter && !$tanggal) aria-current="page" @endif>Semua Hari</a>
            @foreach ($hari as $nomor => $nama)
                <a href="{{ route('ponpes.jadwal.index', ['kelas' => $kelasFilter, 'tampilan' => $tampilan, 'hari' => $nomor]) }}" @if(!$tanggal && $hariFilter == $nomor) aria-current="page" @endif>{{ $nama }} <small>{{ $jadwalPerHari->get($nomor, collect())->count() }}</small></a>
            @endforeach
            <span class="school-tab-switch">
                @foreach (['tabel' => 'Tabel List', 'matriks' => 'Matriks'] as $mode => $label)
                    <a href="{{ route('ponpes.jadwal.index', array_replace($jadwalFilter, ['tampilan' => $mode])) }}" @if($tampilan === $mode) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            </span>
        </nav>
        @if ($tampilan === 'matriks')
            @include('ponpes.jadwal.matriks')
        @else

        <div class="table">

        <table class="module-table academic-table school-table">
            <thead><tr><th>Hari</th><th>Jam</th><th>Kelas</th><th>Mapel</th><th>Pengajar</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse ($jadwal as $item)
                    <tr>
                        <td>{{ $hari[$item->hari] }}</td><td>{{ substr($item->mulai, 0, 5) }}–{{ substr($item->selesai, 0, 5) }}</td>
                        <td>{{ $item->kelas }}</td><td>{{ $item->mapel }}</td><td>{{ $item->guru }}
                            <small>{{ $item->berlaku_mulai }}{{ $item->berlaku_sampai ? ' s.d. '.$item->berlaku_sampai : '' }}</small>
                        </td>
                        <td class="actions">
                            @if ($item->berlaku_sampai === null)
                            <a href="{{ route('ponpes.jadwal.index', $jadwalFilter + ['edit' => $item->id]) }}">Edit</a>
                            <form method="POST" action="{{ route('ponpes.jadwal.destroy', $item->id) }}" onsubmit="return confirm('Hapus jadwal ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="module-remove">Hentikan</button>
                            </form>
                            @else
                                Berakhir
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">{{ $tanggalLibur ? 'Hari libur Ponpes.' : 'Belum ada jadwal untuk pilihan ini.' }}</td></tr>
                @endforelse
            </tbody>
        </table>
        </div>
        @endif
    </section>

@endsection
