@php
    $contoh = $preview ?? false;
    $foto = $type === 'siswa' ? $user->foto_siswa : $user->foto_guru;
    $unit = ($departemen ?? null) ?? ($type === 'siswa' ? $user->kelas?->departemen : $user->departemen);
    $namaSekolah = $unit?->nama_departemen
        ?? (($globalLembaga->nama_yayasan ?? null) ?: ($globalLembaga->nama_lembaga ?? 'Mayantara Presensi'));
    $logoSekolah = $unit?->logo ?: ($globalLembaga->logo ?? null);
    $peran = $type === 'siswa'
        ? ('Siswa'.($user->kelas ? ' · '.$user->kelas->nama_rombel : ''))
        : ($user->jabatan ?: 'Guru');
    $nomor = $type === 'siswa' ? $user->nis : $user->nip;
@endphp
<article class="id-card" data-nama-kartu="{{ $user->nama_lengkap }}">
    @isset($template)
        <img class="tema-kartu" src="{{ route('cetak-kartu.template.gambar', $template->id) }}" alt="">
    @endisset
    <div class="id-content">
        <header class="kepala-kartu {{ $logoSekolah ? 'kepala-kartu-berlogo' : '' }}">
            @if($logoSekolah)
                <img class="logo-sekolah" src="{{ Storage::url($logoSekolah) }}" alt="">
            @endif
            <p class="nama-lembaga {{ mb_strlen($namaSekolah) > 42 ? 'nama-lembaga-panjang' : '' }}">{{ $namaSekolah }}</p>
        </header>

        <div class="bingkai-foto">
            @if($foto)
                <img class="foto-kartu" src="{{ asset('storage/'.$foto) }}" alt="Foto {{ $user->nama_lengkap }}">
            @else
                <span aria-hidden="true">{{ mb_strtoupper(mb_substr($user->nama_lengkap, 0, 1)) }}</span>
            @endif
        </div>

        <div class="identitas-kartu">
            <h2 class="nama-pemilik {{ mb_strlen($user->nama_lengkap) > 30 ? 'nama-pemilik-panjang' : '' }}">{{ $user->nama_lengkap }}</h2>
            <p class="peran-pemilik">{{ $peran }}</p>
            <p class="nomor-pemilik"><span>{{ $type === 'siswa' ? 'NIS' : 'NRY/NIP' }}</span> {{ $nomor ?? '—' }}</p>
        </div>

        <div class="blok-qr">
            @if($contoh)
                <div class="qr-kartu contoh-qr" aria-hidden="true">Posisi QR</div>
            @else
                <div class="qr-kartu" data-kode-qr="{{ $user->id }}" aria-label="Kode QR presensi"></div>
            @endif
            <span class="label-qr">QR Presensi</span>
        </div>
    </div>
</article>
