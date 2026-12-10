<section class="spp-kartu penerimaan-detail" aria-label="Detail pembayaran siswa">
@if($siswaTerpilih)
    @if(session('pesan_pembayaran_siswa'))<p class="pesan-panel" role="status">{{ session('pesan_pembayaran_siswa') }}</p>@endif
    <a class="penerimaan-kembali" href="{{ route('bendahara.pemasukan', \Illuminate\Support\Arr::except($filter, ['siswa_id', 'cari']) + ['departemen_id' => $unit->id]) }}">← Daftar Siswa</a>
    <header class="kepala-halaman penerimaan-identitas">
        <div>
            <h2>{{ $siswaTerpilih->nama_lengkap }}</h2>
            <p>NIS {{ $siswaTerpilih->nis }} · {{ $siswaTerpilih->kelas?->nama_rombel }} · {{ $unit->nama_departemen }}</p>
        </div>
        @if($pilihan->isNotEmpty())
            @include('bendahara.dialog-buka', ['dialog' => 'pembayaran-input', 'judul' => 'Terima Pembayaran', 'kolom' => 'tagihan_ids', 'ikonPemicu' => 'credit-card', 'kelasPemicu' => 'tombol-terima-bayar'])
                <p>{{ $siswaTerpilih->nama_lengkap }} · {{ $jenisPembayaran->get($jenis) }}</p>
                @include('bendahara.pemasukan.form-bayar', ['tagihan' => $pilihan->first(), 'pilihTagihanAwal' => []])
            </dialog>
        @endif
    </header>
    @if($jenisPembayaran->isEmpty())
        <p>Belum ada jenis pembayaran yang diatur untuk {{ $unit->nama_departemen }}.</p>
        <a href="{{ route('bendahara.besar-pembayaran', ['departemen_id' => $unit->id]) }}">Tambah Jenis Pembayaran</a>
    @else
        <form class="form-panel filter-panel penerimaan-jenis" method="GET" action="{{ route('bendahara.pemasukan') }}">
            <input type="hidden" name="departemen_id" value="{{ $unit->id }}">
            <input type="hidden" name="siswa_id" value="{{ $siswaTerpilih->id }}">
            @foreach(\Illuminate\Support\Arr::only($filter, ['cari', 'kelas_id']) as $key => $value)
                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
            @endforeach
            <div><label for="jenis-penerimaan">Jenis pembayaran</label>
                <select id="jenis-penerimaan" name="jenis">
                    @foreach($jenisPembayaran as $kode => $nama)
                        <option value="{{ $kode }}" @selected((string) $jenis === (string) $kode)>{{ $nama }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="sekunder">Tampilkan</button>
        </form>
        <dl class="penerimaan-ringkas">
            @foreach([
                'Total Tagihan' => $tagihanSiswa->sum(fn ($item) => $item->nominal + $item->potongan),
                'Potongan' => $tagihanSiswa->sum('potongan'),
                'Sudah Dibayar' => $tagihanSiswa->whereNotNull('spp_pembayaran_id')->sum('nominal'),
                'Sisa Tagihan' => $tagihanSiswa->whereNull('spp_pembayaran_id')->sum('nominal'),
            ] as $label => $nilai)
                <div><dt>{{ $label }}</dt><dd>Rp{{ number_format($nilai, 0, ',', '.') }}</dd></div>
            @endforeach
        </dl>
        @if($tagihanSiswa->isEmpty() && $jenis !== 'spp')
            <p><a href="{{ route('bendahara.tagihan-lain', ['departemen_id' => $unit->id, 'jenis_iuran_id' => $jenis, 'nis' => $siswaTerpilih->nis, 'kelas_id' => $siswaTerpilih->kelas_id]) }}#terbitkan-iuran">Siapkan Tagihan {{ $jenisPembayaran->get($jenis) }} untuk siswa ini</a></p>
        @endif
        @include('bendahara.pemasukan.riwayat-siswa')
    @endif
@else
    <div class="penerimaan-kosong">
        <h2>Pilih siswa</h2>
        <p>Pilih dari daftar atau masukkan NIS untuk melihat tagihan dan riwayat pembayaran.</p>
    </div>
@endif
</section>
