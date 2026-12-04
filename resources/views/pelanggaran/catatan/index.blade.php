@extends('layouts.app')

@php
    $pelanggaran = $modul === 'siswa';
    $judul = $pelanggaran ? 'Pelanggaran Siswa' : 'Sanksi Pelanggaran';
    $kelasById = $kelas->keyBy('id');
    $filterAktif = request()->only(['departemen_id', 'kelas_id', 'siswa_id', 'dari', 'sampai']);
@endphp
@section('title', $judul)

@section('content')
<div class="tema-pelanggaran mx-auto max-w-7xl space-y-5">
    @include('pelanggaran.header', [
        'ikonJudul' => $pelanggaran ? 'ti-clipboard-list' : 'ti-file-certificate',
        'deskripsi' => $pelanggaran
            ? 'Catat kejadian dan telusuri riwayat pelanggaran siswa.'
            : 'Catat sanksi siswa dan kelola surat sanksi dalam format PDF.',
        'tambahUrl' => $edit ? null : route('pelanggaran.catatan', ['modul' => $modul, 'tambah' => 1] + $filterAktif).'#form-pelanggaran',
        'labelTambah' => $pelanggaran ? 'Catat Pelanggaran' : 'Tambah Sanksi',
    ])

    @include('pelanggaran.pesan')
    @if($edit || request()->boolean('tambah') || $errors->hasAny(['siswa_id', 'bentuk_id', 'tanggal', 'surat']))
        @include('pelanggaran.catatan.form')
    @endif
    @include('pelanggaran.catatan.filter', ['filterUrl' => route('pelanggaran.catatan', $modul)])
    @include('pelanggaran.catatan.tabel')
</div>
@endsection
