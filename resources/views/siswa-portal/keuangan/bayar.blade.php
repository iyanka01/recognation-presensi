@extends('layouts.siswa')
@section('title', 'Bayar Iuran Wajib')
@section('back_url', route('siswa.keuangan.iuran'))
@section('content')
<section class="rounded-2xl border border-emerald-200 bg-white p-4">
    <h1 class="font-bold text-slate-900">{{ $acuan->departemen->nama_departemen }}</h1>
    @if($acuan->departemen->spp_nomor_rekening)
        <p class="mt-2 text-slate-700">{{ $acuan->departemen->spp_bank }} · {{ $acuan->departemen->spp_nomor_rekening }}</p>
        <p class="text-slate-600">Atas nama {{ $acuan->departemen->spp_nama_pemilik }}</p>
        <form method="POST" enctype="multipart/form-data" action="{{ route('siswa.keuangan.bayar.store', $acuan->id) }}" class="mt-4 grid gap-3" data-form-pembayaran>
            @csrf
            <fieldset class="grid gap-2">
                <legend class="mb-2 font-bold">{{ $acuan->jenis_iuran_id ? 'Pilih tagihan yang dibayar' : 'Pilih bulan yang dibayar' }}</legend>
                @foreach($pilihan as $item)
                    <label class="flex flex-wrap items-center gap-2 rounded-xl border border-slate-200 p-3">
                        <input type="checkbox" name="tagihan_ids[]" value="{{ $item->id }}" data-nominal="{{ $item->nominal }}"
                               @checked(in_array((string) $item->id, array_map('strval', (array) old('tagihan_ids', [$acuan->id])), true))>
                        <span>{{ $item->nama_iuran ?? $item->periode->locale('id')->isoFormat('MMMM Y') }}</span>
                        <strong class="ml-auto">Rp{{ number_format($item->nominal, 0, ',', '.') }}</strong>
                    </label>
                @endforeach
            </fieldset>
            <p>Total yang ditransfer <strong data-total-pembayaran aria-live="polite">Rp{{ number_format($acuan->nominal, 0, ',', '.') }}</strong></p>
            @include('siswa-portal.keuangan.form-bukti')
        </form>
    @else
        <p class="mt-2 text-slate-600">Rekening pembayaran belum tersedia. Hubungi bendahara sekolah.</p>
    @endif
</section>
<script src="{{ asset('assets/bendahara/pembayaran.js') }}" defer></script>
@endsection
