<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Pengecekan otomatis presensi guru & kirim peringatan WhatsApp jika alpa melebihi ambang batas
Illuminate\Support\Facades\Schedule::command('guru:cek-peringatan-absen')->dailyAt('18:00');

Artisan::command('spp:terbitkan-bulanan', function (\App\Services\Keuangan\TerbitkanTagihanSpp $penerbit) {
    $bulan = today();
    $periode = $bulan->copy()->startOfMonth()->toDateString();
    $jatuhTempo = $bulan->copy()->endOfMonth()->toDateString();
    $jumlah = 0;

    \App\Models\Departemen::where('status', 'Aktif')->where('spp_jenis_terdaftar', true)
        ->whereIn('id', \App\Models\SppTarif::select('departemen_id'))
        ->eachById(function ($unit) use ($penerbit, $periode, $jatuhTempo, &$jumlah) {
            $jumlah += $penerbit->terbitkan($unit->id, $periode, $jatuhTempo);
        });

    $this->info($jumlah.' tagihan SPP diterbitkan.');
})->purpose('Terbitkan tagihan SPP bulan berjalan untuk instansi yang sudah mengatur SPP');

\Illuminate\Support\Facades\Schedule::command('spp:terbitkan-bulanan')->hourly()->withoutOverlapping();
