<section id="informasi-section" class="siswa-pengumuman" aria-labelledby="siswa-pengumuman-judul">
    <h2 id="siswa-pengumuman-judul">Informasi &amp; Pengumuman</h2>
    @forelse($pengumuman as $item)
        <article>
            <h3>{{ $item->judul }}</h3>
            <time>{{ $item->created_at?->locale('id')->isoFormat('D MMM Y') }}</time>
            <p>{{ $item->isi }}</p>
        </article>
    @empty
        <p>Belum ada pengumuman baru dari sekolah.</p>
    @endforelse
</section>
