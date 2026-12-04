<?php

namespace App\Services\Pelanggaran;

use App\Models\Siswa;
use Illuminate\Support\Facades\DB;

class CatatPelanggaran
{
    public function simpan(Siswa $siswa, int $bentukId, string $tanggal, string $pencatat): void
    {
        $bentuk = DB::table('bentuk_pelanggaran')->find($bentukId);
        abort_unless($bentuk && $siswa->kelas, 404);

        DB::table('pelanggaran_siswa')->insert([
            'siswa_id' => $siswa->id,
            'kelas_id' => $siswa->kelas_id,
            'departemen_id' => $siswa->kelas->departemen_id,
            'nama_siswa' => $siswa->nama_lengkap,
            'nama_kelas' => $siswa->kelas->nama_rombel,
            'bentuk_id' => $bentuk->id,
            'nama_bentuk' => $bentuk->nama,
            'bobot' => $bentuk->bobot,
            'tanggal' => $tanggal,
            'diinput_oleh' => $pencatat,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
