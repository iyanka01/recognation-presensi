<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Services\Pelanggaran\CatatPelanggaran;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PelanggaranController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->validate(['kelas_id' => ['nullable', 'uuid']]);
        $kelas = $this->kelasGuru($request->user('guru'))->orderBy('nama_rombel')->get(['id', 'nama_rombel']);
        $kelasDipilih = $filter['kelas_id'] ?? $kelas->first()?->id;
        abort_if($kelasDipilih && !$kelas->contains('id', $kelasDipilih), 404);

        $siswa = $kelasDipilih
            ? Siswa::where('kelas_id', $kelasDipilih)->orderBy('nama_lengkap')->get(['id', 'nis', 'nama_lengkap'])
            : collect();
        $bentuk = DB::table('bentuk_pelanggaran as bentuk')
            ->join('kategori_pelanggaran as kategori', 'kategori.id', '=', 'bentuk.kategori_id')
            ->orderBy('kategori.nama')->orderBy('bentuk.nama')
            ->get(['bentuk.id', 'bentuk.nama', 'bentuk.bobot', 'kategori.nama as kategori'])
            ->groupBy('kategori');

        return view('guru.pelanggaran.index', compact('kelas', 'kelasDipilih', 'siswa', 'bentuk'));
    }

    public function store(Request $request, CatatPelanggaran $pelanggaran)
    {
        $data = $request->validate([
            'siswa_id' => ['required', 'uuid'],
            'bentuk_id' => ['required', 'integer', 'exists:bentuk_pelanggaran,id'],
            'tanggal' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
        ], [
            'siswa_id.required' => 'Pilih siswa.',
            'bentuk_id.required' => 'Pilih bentuk pelanggaran.',
            'bentuk_id.exists' => 'Bentuk pelanggaran yang dipilih tidak tersedia.',
            'tanggal.required' => 'Isi tanggal kejadian.',
            'tanggal.date_format' => 'Tanggal kejadian tidak valid.',
            'tanggal.before_or_equal' => 'Tanggal kejadian tidak boleh melebihi hari ini.',
        ]);
        $guru = $request->user('guru');
        $siswa = Siswa::whereIn('kelas_id', $this->kelasGuru($guru)->select('id'))
            ->with('kelas')->findOrFail($data['siswa_id']);

        $pelanggaran->simpan($siswa, $data['bentuk_id'], $data['tanggal'], $guru->nama_lengkap);

        return redirect()->route('guru.pelanggaran.index', ['kelas_id' => $siswa->kelas_id])
            ->with('success', 'Pelanggaran siswa berhasil dicatat.');
    }

    private function kelasGuru(Guru $guru): Builder
    {
        return Kelas::query()->where(fn ($kelas) => $kelas
            ->where('wali_kelas_id', $guru->id)
            ->orWhereIn('id', $guru->jadwalPelajaran()->select('kelas_id')));
    }
}
