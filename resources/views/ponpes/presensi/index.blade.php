@extends('ponpes.layouts.app')
@section('title', 'Presensi & Jurnal Ponpes')
@section('content')
    <h1>Presensi &amp; Jurnal Ponpes</h1>
    @include('ponpes.laporan.filter')
    <section class="card table">
        <table>
            <thead><tr><th>Tanggal</th><th>Sesi</th><th>Pengajar</th><th>Jurnal</th></tr></thead>
            <tbody>
                @forelse ($sesiLaporan as $row)
                    <tr>
                        <td>{{ $row['tanggal'] }}</td><td>{{ $row['jadwal']->kelas }} · {{ $row['jadwal']->mapel }}</td>
                        <td>{{ $row['jadwal']->guru }}</td><td>{{ $row['jurnal'] ?? 'Belum diinput' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4">Belum ada sesi pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection
