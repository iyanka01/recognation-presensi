<?php

namespace App\Services\Keuangan;

use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class BuktiTransferTerverifikasi
{
    public function catat(string $path): void
    {
        $disk = Storage::disk('local');
        $stream = $disk->readStream($path);
        if (!is_resource($stream)) {
            throw ValidationException::withMessages(['aksi' => 'Bukti transfer tidak bisa dibaca. Minta siswa mengirim bukti kembali.']);
        }

        try {
            $konteks = hash_init('sha256');
            hash_update_stream($konteks, $stream);
            $sidikBukti = hash_final($konteks);
        } finally {
            fclose($stream);
        }

        try {
            DB::table('keuangan_bukti_terverifikasis')->insert([
                'sidik_bukti' => $sidikBukti,
                'diverifikasi_at' => now(),
            ]);
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages([
                'aksi' => 'File bukti ini sudah dipakai pada transaksi lain. Cocokkan kembali dengan mutasi rekening.',
            ]);
        }
    }
}
