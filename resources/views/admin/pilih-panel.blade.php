@php
    $lembaga = $globalLembaga?->nama_yayasan ?: ($globalLembaga?->nama_lembaga ?: 'Mayantara Presensi');
    $panel = [
        [
            'nama' => 'Akademik',
            'deskripsi' => 'Akses admin sekolah dan yayasan untuk mengelola data, presensi, dan laporan.',
            'ikon' => 'clipboard',
            'warna' => 'sekolah',
            'url' => route('admin.login'),
        ],
        [
            'nama' => 'Admin Ponpes',
            'deskripsi' => 'Data santri, kelas, jadwal, dan kegiatan pesantren.',
            'ikon' => 'book-open',
            'warna' => 'ponpes',
            'url' => route('ponpes.login'),
        ],
        [
            'nama' => 'Bendahara',
            'deskripsi' => 'Tagihan siswa, penerimaan, pengeluaran, dan laporan keuangan.',
            'ikon' => 'credit-card',
            'warna' => 'bendahara',
            'url' => auth('bendahara')->check() ? route('bendahara.dashboard') : route('bendahara.login'),
        ],
    ];
@endphp
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pilih Panel Admin · {{ $lembaga }}</title>
    <link rel="stylesheet" href="{{ asset('assets/pilih-panel/index.css') }}?v=2">
</head>
<body>
    <header class="identitas">
        <div class="wadah identitas-isi">
            @if($globalLembaga?->logo)
                <img class="logo" src="{{ Storage::url($globalLembaga->logo) }}" width="42" height="42" alt="">
            @else
                <span class="logo logo-bawaan"><img src="{{ asset('admin-assets/fonts/feather-icons/icons/layers.svg') }}" width="21" height="21" alt=""></span>
            @endif
            <strong>{{ $lembaga }}</strong>
        </div>
    </header>
    <main class="wadah">
        <section class="sambutan" aria-labelledby="judul-panel">
            <h1 id="judul-panel">Pilih Panel Admin</h1>
            <p>Pilih panel sesuai tugas Anda.</p>
        </section>
        <nav class="daftar-panel" aria-label="Pilihan panel admin">
            @foreach($panel as $item)
                <a class="panel panel-{{ $item['warna'] }}" href="{{ $item['url'] }}">
                    <span class="panel-ikon">
                        <img src="{{ asset('admin-assets/fonts/feather-icons/icons/'.$item['ikon'].'.svg') }}" width="23" height="23" alt="">
                    </span>
                    <div class="panel-isi">
                        <h2>{{ $item['nama'] }}</h2>
                        <p>{{ $item['deskripsi'] }}</p>
                    </div>
                    <span class="panel-arah" aria-hidden="true">
                        <img src="{{ asset('admin-assets/fonts/feather-icons/icons/arrow-right.svg') }}" width="17" height="17" alt="">
                    </span>
                </a>
            @endforeach
        </nav>
    </main>
</body>
</html>
