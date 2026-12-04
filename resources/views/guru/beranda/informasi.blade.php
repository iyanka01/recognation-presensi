<section class="guru-beranda-berita" aria-labelledby="guru-beranda-pengumuman">
    <img src="{{ asset('admin-assets/fonts/feather-icons/icons/volume-2.svg') }}" alt="" width="23" height="23">
    <div>
        <h2 id="guru-beranda-pengumuman">Pengumuman &amp; Informasi</h2>
        @if($pengumumanTerbaru ?? null)
            <p>{{ $pengumumanTerbaru->judul }}</p>
            <a href="{{ route('guru.informasi.show', $pengumumanTerbaru->id) }}">Lihat detail <span aria-hidden="true">→</span></a>
        @else
            <p>Belum ada pengumuman baru.</p>
            <a href="{{ route('guru.informasi.index') }}">Buka papan informasi <span aria-hidden="true">→</span></a>
        @endif
    </div>
</section>
