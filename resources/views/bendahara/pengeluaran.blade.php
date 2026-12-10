@extends('bendahara.layout')
@section('title', 'Pengeluaran')
@section('width', 'ruang-pilihan')
@section('content')
<header class="kepala-halaman"><div><h1>Pengeluaran</h1><p>Catat pengeluaran dari kas atau rekening instansi.</p></div></header>
<p><a href="{{ route('bendahara.kas', ['departemen_id' => $unit?->id]) }}">Kas dan Rekening</a></p>
@include('bendahara.pilih-instansi', ['rute' => 'bendahara.pengeluaran'])
@if($unit)
    <div class="spp-grid">
        <section class="spp-kartu">
            <h2>Catat pengeluaran</h2>
            @include('bendahara.dialog-buka', ['dialog' => 'pengeluaran-input', 'judul' => 'Tambah pengeluaran', 'kolom' => 'request_id'])
<form method="POST" enctype="multipart/form-data" action="{{ route('bendahara.pengeluaran.store') }}" class="form-panel" data-form-pengeluaran>
                @csrf
                <input type="hidden" name="departemen_id" value="{{ $unit->id }}">
                <input type="hidden" name="request_id" value="{{ old('request_id', $requestId) }}">
                @foreach(['kode-rekening' => ['kode_rekening', 'Kode rekening'], 'sumber-dana' => ['kode_sumber_dana', 'Sumber dana']] as $jenis => [$kolom, $label])
                    @if(isset($referensi[$jenis]))
                        <label for="{{ $kolom }}">{{ $label }}</label>
                        <select id="{{ $kolom }}" name="{{ $kolom }}">
                            <option value="">Pilih {{ strtolower($label) }}</option>
                            @foreach($referensi[$jenis] as $ref)
                                <option value="{{ $ref->kode }}" @selected(old($kolom) === $ref->kode)>{{ $ref->kode }} · {{ $ref->nama }}</option>
                            @endforeach
                        </select>
                    @endif
                @endforeach
                <label for="sumber">Dibayar dari kas atau bank</label>
                <select id="sumber" name="sumber" required>
                    @foreach($ringkasan as $sumber => $data)
                        <option value="{{ $sumber }}" @selected(old('sumber') === $sumber)>{{ $data['label'] }} · Rp{{ number_format($data['saldo'], 0, ',', '.') }}</option>
                    @endforeach
                </select>
                <label for="tanggal">Tanggal</label><input id="tanggal" name="tanggal" type="date" value="{{ old('tanggal', today()->toDateString()) }}" max="{{ today()->toDateString() }}" required>
                <label for="kategori">Kategori</label><input id="kategori" name="kategori" maxlength="80" value="{{ old('kategori') }}" required>
                <label for="keterangan">Keterangan</label><textarea id="keterangan" name="keterangan" maxlength="255" rows="2" required>{{ old('keterangan') }}</textarea>
                <label for="nama_penerima">Nama penerima manual</label>
                <input id="nama_penerima" name="nama_penerima" maxlength="120" value="{{ old('nama_penerima') }}">
                @if($guru->isNotEmpty())
                    <fieldset class="pengeluaran-penerima"><legend>Atau centang guru/staf</legend>
                        @foreach($guru as $orang)
                            <label><input type="checkbox" name="guru_ids[]" value="{{ $orang->id }}" @checked(in_array($orang->id, old('guru_ids', [])))> {{ $orang->nama_lengkap }}</label>
                        @endforeach
                    </fieldset>
                @endif
                <label for="nominal">Nominal per penerima (Rp)</label><input id="nominal" name="nominal" type="number" min="1" max="1000000000000" step="1" value="{{ old('nominal') }}" required>
                <p>Total pengeluaran <strong data-total-pengeluaran aria-live="polite">Rp0</strong></p>
                <label for="bukti">Bukti (opsional)</label><input id="bukti" name="bukti" type="file" accept="image/jpeg,image/png,application/pdf">
                <small>JPG, PNG, atau PDF. Maksimal 5 MB.</small>
                <button type="submit">Simpan pengeluaran</button>
            </form>
</dialog>
        </section>
        <section class="spp-kartu spp-tabel">
            <h2>Riwayat Pengeluaran</h2>
            <table>
                <thead><tr><th scope="col">No.</th><th>Tanggal</th><th>Keterangan</th><th>Sumber</th><th>Nominal</th></tr></thead>
                <tbody>
                    @forelse($daftar as $item)
                        <tr><td>{{ ($daftar instanceof \Illuminate\Contracts\Pagination\Paginator ? $daftar->firstItem() : 1) + $loop->index }}</td><td>{{ $item->tanggal->locale('id')->isoFormat('D MMM Y') }}</td><td><strong>{{ $item->kategori }}</strong><br>{{ $item->keterangan }}
                            @foreach($item->penerima ?? [] as $orang)
                                <br>{{ $orang['nama'] }} · Rp{{ number_format($orang['nominal'], 0, ',', '.') }}
                                <a href="{{ route('bendahara.pengeluaran.kuitansi', [$item->id, 'penerima' => $loop->iteration]) }}">Kuitansi penerima</a>
                            @endforeach
                            <br><a href="{{ route('bendahara.pengeluaran.kuitansi', $item->id) }}">{{ $item->nomor_kuitansi ?? 'Cetak bukti pengeluaran' }}</a>
                            @if($item->bukti)<br><a href="{{ route('bendahara.pengeluaran.bukti', $item->id) }}">Unduh bukti</a>@endif
                        </td><td>{{ $ringkasan[$item->sumber]['label'] }}</td><td>Rp{{ number_format($item->nominal, 0, ',', '.') }}</td></tr>
                    @empty
                        <tr><td colspan="5">Belum ada pengeluaran.</td></tr>
                    @endforelse
                </tbody>
            </table>
            @include('bendahara.paginasi', ['halaman' => $daftar])
        </section>
    </div>
@else
    <p>Belum ada instansi aktif dalam cakupan akun ini.</p>
@endif
<script src="{{ asset('assets/bendahara/pengeluaran.js') }}" defer></script>
@endsection
