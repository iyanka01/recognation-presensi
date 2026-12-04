<section class="guru-izin-ringkasan" aria-labelledby="guru-izin-bulan">
    <div class="guru-izin-ringkasan-atas">
        <h2 id="guru-izin-bulan">Ringkasan bulan ini</h2>
        <button type="button" class="guru-izin-ajukan" onclick="openIzinModal()">+ Ajukan Izin / Cuti</button>
    </div>
    <dl>
        @foreach($kategoriList as $kategori)
            <div><dt>{{ $kategori }}</dt><dd>{{ $statBulanIni[$kategori] ?? 0 }}</dd></div>
        @endforeach
    </dl>
</section>
