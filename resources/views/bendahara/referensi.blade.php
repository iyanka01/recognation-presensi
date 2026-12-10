@extends('bendahara.layout')
@section('title', $judul)
@section('width', 'ruang-pilihan ruang-keuangan')
@section('content')
<header class="keuangan-kepala">
    <div><h1>{{ $judul }}</h1>
        <p>{{ $jenis === 'kode-rekening' ? 'Daftar pos untuk mencatat pemasukan dan pengeluaran sekolah.' : 'Kelola referensi untuk setiap instansi.' }}</p>
    </div>
    @if($unit)
        @include('bendahara.dialog-buka', ['dialog' => 'referensi-input', 'judul' => $jenis === 'kode-rekening' ? 'Tambah Pos' : 'Tambah '.$judul, 'kelasPemicu' => 'keuangan-tombol-utama', 'ikonPemicu' => 'plus', 'kolom' => 'referensi_form', 'nilaiLama' => 'baru'])
        @include('bendahara.referensi-form', ['item' => null])
        </dialog>
    @endif
</header>
@include('bendahara.pilih-instansi', ['rute' => 'bendahara.referensi', 'parameterRute' => [$jenis]])
@if($unit)
    <section class="spp-kartu keuangan-kartu">

        <div class="spp-tabel">
            <table>
                <thead><tr><th>No.</th><th>Kode</th><th>Nama</th>@if($jenis === 'kode-rekening')<th>Arus Kas</th>@endif
                    @if($jenis === 'tahun-buku')<th>Periode</th>@endif<th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($daftar as $item)
                        <tr><td>{{ $daftar->firstItem() + $loop->index }}</td><td><code class="keuangan-kode">{{ $item->kode }}</code></td><td>{{ $item->nama }}</td>
                            @if($jenis === 'kode-rekening')<td><span class="keuangan-label" data-arus="{{ $item->arus_kas }}">{{ $item->arus_kas ? ucfirst($item->arus_kas) : 'Belum ditetapkan' }}</span></td>@endif
                            @if($jenis === 'tahun-buku')<td>{{ $item->mulai }} – {{ $item->selesai }}</td>@endif
                            <td><div class="aksi-baris">
                                @include('bendahara.aksi-ikon', ['dialogEdit' => 'ref-edit-'.$item->id, 'labelEdit' => 'Edit '.$item->nama, 'urlHapus' => route('bendahara.referensi.destroy', [$jenis, $item->id]), 'labelHapus' => 'Hapus '.$item->nama])
                            </div></td></tr>
                    @empty
                        <tr><td colspan="{{ in_array($jenis, ['tahun-buku', 'kode-rekening'], true) ? 5 : 4 }}"><div class="keuangan-kosong">Belum ada {{ $jenis === 'kode-rekening' ? 'pos keuangan' : 'referensi' }}.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @foreach($daftar as $item)
            @include('bendahara.dialog-buka', ['dialog' => 'ref-edit-'.$item->id, 'judul' => 'Edit '.$judul, 'kolom' => 'referensi_form', 'nilaiLama' => (string) $item->id, 'tanpaPemicu' => true])
                @include('bendahara.referensi-form', ['item' => $item])
            </dialog>
        @endforeach
        @include('bendahara.paginasi', ['halaman' => $daftar])
    </section>
@endif
@endsection
