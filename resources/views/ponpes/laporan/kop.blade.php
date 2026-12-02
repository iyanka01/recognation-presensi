@php
    $kopPonpes = (object) [
        'logo' => $pengaturan?->logo_yayasan ?? $pengaturan?->logo,
        'nama_yayasan' => $pengaturan?->nama_yayasan,
        'nama_lembaga' => $pengaturan?->nama_kop ?? $pengaturan?->nama ?? 'Pondok Pesantren',
        'alamat' => $pengaturan?->alamat_kop ?? $pengaturan?->alamat ?? '',
        'tempat' => $pengaturan?->tempat,
        'no_telp' => $pengaturan?->no_telp,
        'website' => $pengaturan?->website,
    ];
    $unitPonpes = (object) ['nama_departemen' => $kopPonpes->nama_lembaga, 'alamat' => $kopPonpes->alamat,
        'no_telp' => $kopPonpes->no_telp, 'logo' => $pengaturan?->logo];
@endphp
@include('components.kop-surat', ['pengaturan' => $kopPonpes, 'activeDepartemen' => $unitPonpes, 'tampilkanPlaceholderKop' => false])
