@extends('bendahara.layout')
@section('title', 'Katalog Biaya')
@section('width', 'ruang-pilihan ruang-keuangan')
@section('content')
<header class="keuangan-kepala">
    <div><h1>Katalog Biaya</h1><p>Daftar tarif yang dipakai saat membuat tagihan siswa.</p></div>
    @if($unit)
    <div class="aksi-panel">
        <a class="keuangan-detail" href="{{ route('bendahara.buku-tagihan', ['departemen_id' => $unit->id]) }}#generate-tagihan">Generate Tagihan Siswa</a>
        @include('bendahara.dialog-buka', ['dialog' => 'tambah-biaya', 'tautan' => 'pengaturan-jenis', 'judul' => 'Tambah Biaya', 'kelasPemicu' => 'keuangan-tombol-utama', 'ikonPemicu' => 'plus', 'kolom' => 'katalog_baru'])
            @include('bendahara.katalog-tambah-form')
        </dialog>
    </div>
    @endif
</header>
@if($unit)
    @include('bendahara.pilih-instansi', ['rute' => 'bendahara.besar-pembayaran'])
    <div class="katalog-konteks">
        <span>Tahun buku <strong>{{ $tahunBuku ?? 'Belum ditetapkan' }}</strong></span>
        <a href="{{ route('bendahara.referensi', ['tahun-buku', 'departemen_id' => $unit->id]) }}">Atur Tahun Buku</a>
    </div>
    <section class="spp-kartu spp-tabel keuangan-kartu">
        <table aria-label="Daftar biaya sekolah">
            <thead><tr><th>No.</th><th>Nama Biaya</th><th>Jenis Tagihan</th><th>Pos Keuangan</th><th>Sumber Dana</th><th>Nominal per Siswa</th><th>Aksi</th></tr></thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td><strong>SPP</strong>
                        @if($tarif?->mulai_tagihan)
                            <br><small>{{ $tarif->mulai_tagihan->locale('id')->isoFormat('MMMM Y') }} · {{ $tarif->jumlah_cicilan }} bulan</small>
                        @endif
                    </td>
                    <td><span class="keuangan-label">Bulanan</span></td>
                    <td>{{ $unit->spp_kode_rekening ?? '—' }}</td>
                    <td>{{ $unit->spp_kode_sumber_dana ?? '—' }}</td>
                    <td class="keuangan-angka">{{ $tarif ? 'Rp'.number_format($tarif->nominal, 0, ',', '.') : 'Belum diatur' }}
                        @if($tarif)<br><small>per bulan</small>@endif
                    </td>
                    <td><div class="aksi-baris">
                        @if($unit->spp_jenis_terdaftar)
                            @if($tarif)
                                <a href="{{ route('bendahara.buku-tagihan', ['departemen_id' => $unit->id, 'biaya_awal' => 'spp']) }}" class="aksi-ikon" aria-label="Generate Tagihan SPP" title="Generate Tagihan SPP">
                                    <img src="{{ asset('admin-assets/fonts/feather-icons/icons/file-plus.svg') }}" alt="">
                                </a>
                            @endif
                            <button type="button" class="aksi-ikon" id="pengaturan-tarif" data-dialog-buka="tarif-spp" aria-label="Edit SPP" title="Edit SPP">
                                <img src="{{ asset('admin-assets/fonts/feather-icons/icons/edit-2.svg') }}" alt="">
                            </button>
                            @include('bendahara.aksi-ikon', ['urlHapus' => route('bendahara.tagihan-lain.jenis-spp-hapus'), 'labelHapus' => 'Hapus jenis SPP'])
                        @else
                            <button type="button" class="sekunder" id="pengaturan-tarif" data-dialog-buka="tarif-spp" aria-haspopup="dialog">Mulai SPP</button>
                        @endif
                    </div></td>
                </tr>
                @foreach($jenis as $item)
                    <tr><td>{{ $loop->iteration + 1 }}</td>
                        <td><strong>{{ $item->nama }}</strong></td><td><span class="keuangan-label katalog-sekali">Sekali Bayar</span></td>
                        <td>{{ $item->kode_rekening ?? '—' }}</td><td>{{ $item->kode_sumber_dana ?? '—' }}</td>
                        <td class="keuangan-angka">{{ $item->nominal === null ? 'Belum diatur' : 'Rp'.number_format($item->nominal, 0, ',', '.') }}</td>
                        <td><div class="aksi-baris">
                            @if($item->nominal !== null)
                                <a href="{{ route('bendahara.buku-tagihan', ['departemen_id' => $unit->id, 'biaya_awal' => $item->id]) }}" class="aksi-ikon" aria-label="Buat tagihan {{ $item->nama }}" title="Buat tagihan {{ $item->nama }}">
                                    <img src="{{ asset('admin-assets/fonts/feather-icons/icons/file-plus.svg') }}" alt="">
                                </a>
                            @endif
                            @include('bendahara.aksi-ikon', ['dialogEdit' => 'edit-iuran-'.$item->id, 'labelEdit' => 'Edit '.$item->nama, 'urlHapus' => route('bendahara.tagihan-lain.jenis-hapus', $item->id), 'labelHapus' => 'Hapus '.$item->nama])
                        </div></td></tr>
                @endforeach
            </tbody>
        </table>
    </section>
    @include('bendahara.dialog-buka', ['dialog' => 'tarif-spp', 'judul' => 'Pengaturan SPP Bulanan', 'kolom' => 'jenis_form', 'nilaiLama' => 'spp', 'tanpaPemicu' => true])
        @include('bendahara.tarif-spp-form', ['diPengaturan' => true])
    </dialog>
    @foreach($jenis as $item)
        @include('bendahara.dialog-buka', ['dialog' => 'edit-iuran-'.$item->id, 'judul' => 'Edit '.$item->nama, 'kolom' => 'jenis_form', 'nilaiLama' => (string) $item->id, 'tanpaPemicu' => true])
            @include('bendahara.iuran-pengaturan-form', ['item' => $item])
        </dialog>
    @endforeach
@else
    <p>Belum ada instansi aktif dalam cakupan akun ini.</p>
@endif
<script src="{{ asset('assets/bendahara/katalog.js') }}" defer></script>
@endsection
