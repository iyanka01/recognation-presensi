<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SiswaPelanggaranController extends Controller
{
    public function index(Request $request)
    {
        $siswaId = $request->user('siswa')->id;
        $catatan = DB::table('pelanggaran_siswa')->where('siswa_id', $siswaId);
        $totalPoin = (clone $catatan)->sum('bobot');
        $pelanggaran = $catatan->orderByDesc('tanggal')->orderByDesc('id')
            ->paginate(10, ['nama_bentuk', 'nama_kelas', 'tanggal', 'bobot'], 'pelanggaran')->withQueryString();

        $sanksi = DB::table('sanksi_pelanggaran')->where('siswa_id', $siswaId)
            ->orderByDesc('tanggal')->orderByDesc('id')
            ->paginate(10, ['id', 'nama_kelas', 'tanggal'], 'sanksi')->withQueryString();

        return response()->view('siswa-portal.pelanggaran.index', compact('pelanggaran', 'totalPoin', 'sanksi'))
            ->header('Cache-Control', 'private, no-store');
    }

    public function surat(Request $request, int $id)
    {
        $sanksi = DB::table('sanksi_pelanggaran')
            ->where('siswa_id', $request->user('siswa')->id)
            ->find($id, ['surat']);

        abort_unless($sanksi && Storage::disk('local')->exists($sanksi->surat), 404);

        return Storage::disk('local')->download($sanksi->surat, "surat-sanksi-$id.pdf", [
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
