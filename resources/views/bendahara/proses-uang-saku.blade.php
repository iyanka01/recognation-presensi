@extends('bendahara.layout')
@section('title', 'Proses Isi Saldo')
@section('width', 'ruang-pilihan')
@section('content')
<a href="{{ route('bendahara.uang-saku', ['departemen_id' => $pengajuan->rekening->departemen_id]) }}">← Uang Saku</a>
<h1>Pengajuan Isi Saldo</h1>
<div class="spp-grid">
    <section class="spp-kartu">
        <h2>{{ $pengajuan->rekening->siswa?->nama_lengkap ?? 'Siswa sudah dihapus' }}</h2>
        <p>{{ $pengajuan->rekening->departemen->nama_departemen }}</p>
        <p>Rp{{ number_format($pengajuan->nominal, 0, ',', '.') }} · {{ $pengajuan->tanggal_transfer->locale('id')->isoFormat('D MMM YYYY') }}</p>
        <p>{{ \App\Models\UangSakuPengajuan::STATUS[$pengajuan->status] }}</p>
        @if($pengajuan->catatan)<p>{{ $pengajuan->catatan }}</p>@endif
        @if($buktiTersedia)
            <a href="{{ route('bendahara.uang-saku.bukti', $pengajuan->id) }}">Unduh bukti transfer</a>
        @else
            <p>Bukti transfer tidak tersedia.</p>
            @if($pengajuan->status === 'menunggu')<p>Tolak pengajuan dengan alasan agar siswa bisa mengirim ulang.</p>@endif
        @endif
    </section>
    @if($pengajuan->status === 'menunggu')
        <form method="POST" action="{{ route('bendahara.uang-saku.putuskan', $pengajuan->id) }}" class="form-panel spp-kartu">
            @csrf @method('PATCH')
            <label for="aksi">Keputusan</label>
            <select id="aksi" name="aksi" required>
                <option value="">Pilih keputusan</option>
                <option value="setujui" @disabled(!$buktiTersedia) @selected($buktiTersedia && old('aksi') === 'setujui')>Setujui isi saldo</option>
                <option value="tolak" @selected(old('aksi') === 'tolak')>Tolak pengajuan</option>
            </select>
            <label class="spp-konfirmasi"><input name="mutasi_sesuai" type="checkbox" value="1" @checked(old('mutasi_sesuai'))> Transfer sudah cocok dengan mutasi rekening.</label>
            <label for="catatan">Alasan penolakan</label>
            <textarea id="catatan" name="catatan" maxlength="255" rows="2">{{ old('catatan') }}</textarea>
            <button type="submit">Simpan keputusan</button>
        </form>
    @endif
</div>
@endsection
