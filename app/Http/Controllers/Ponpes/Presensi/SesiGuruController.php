<?php

namespace App\Http\Controllers\Ponpes\Presensi;

use App\Http\Controllers\Controller;
use App\Http\Requests\AbsensiMapel\StoreAbsensiMapelRequest;
use App\Models\Siswa;
use App\Services\Ponpes\Jadwal\JadwalService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SesiGuruController extends Controller
{
    public function index(Request $request, JadwalService $service)
    {
        $filters = $request->validate([
            'tanggal' => 'nullable|date_format:Y-m-d',
            'tampilan' => 'nullable|in:agenda,kalender',
        ]);
        $tanggal = Carbon::parse($filters['tanggal'] ?? today()->toDateString());
        $akanDatang = $tanggal->isAfter(today());
        $libur = $service->libur($tanggal);
        $jadwal = $libur ? collect() : $service->aktifPada($service->query(), $tanggal)
            ->where('pengajar.guru_id', $request->user('guru')->id)->orderBy('mulai')->get();
        $sudahDiisi = DB::table('ponpes_sesi')->where('tanggal', $tanggal->toDateString())
            ->whereIn('jadwal_id', $jadwal->pluck('id'))->pluck('id', 'jadwal_id');
        $jumlahAbsen = DB::table('ponpes_presensi')->whereIn('sesi_id', $sudahDiisi->values())
            ->selectRaw('sesi_id, COUNT(*) as jumlah')->groupBy('sesi_id')->pluck('jumlah', 'sesi_id');
        $jumlahSantri = DB::table('ponpes_anggota_kelas')->whereIn('kelas_id', $jadwal->pluck('kelas_id'))
            ->selectRaw('kelas_id, COUNT(*) as jumlah')->groupBy('kelas_id')->pluck('jumlah', 'kelas_id');
        $hari = $tanggal->locale('id')->dayName;
        $jadwals = $jadwal->map(function ($item) use ($hari, $sudahDiisi, $jumlahAbsen, $jumlahSantri, $akanDatang) {
            $row = $this->formJadwal($item);
            $sesi = $sudahDiisi->get($item->id);
            $row->hari = $hari;
            $row->can_absen = !$akanDatang;
            $row->is_future = $akanDatang;
            $row->total_terisi = $jumlahAbsen->get($sesi, 0);
            $row->total_siswa = $sesi ? $row->total_terisi : $jumlahSantri->get($item->kelas_id, 0);

            return $row;
        });

        return view('absensi-mapel.index', [
            'jadwals' => $jadwals, 'tanggal' => $tanggal->toDateString(), 'hari' => $hari, 'liburPonpes' => $libur, 'modePonpes' => true,
            'tampilanPonpes' => $filters['tampilan'] ?? 'agenda',
        ]);
    }

    public function edit(Request $request, JadwalService $service, int $jadwal)
    {
        $tanggal = $this->tanggal($request);
        $jadwal = $this->jadwalGuru($request, $service, $jadwal, $tanggal);
        $sesi = DB::table('ponpes_sesi')->where(['jadwal_id' => $jadwal->id, 'tanggal' => $tanggal->toDateString()])->first();
        $anggota = $sesi ? DB::table('ponpes_presensi')->where('sesi_id', $sesi->id)
            : DB::table('ponpes_anggota_kelas')->where('kelas_id', $jadwal->kelas_id);
        $existing = $sesi ? $anggota->get()->keyBy('siswa_id') : collect();
        $siswa = Siswa::whereIn('id', $anggota->select('siswa_id'))->orderBy('nama_lengkap')->get();

        return view('absensi-mapel.form', [
            'jadwal' => $this->formJadwal($jadwal), 'tanggal' => $tanggal->toDateString(),
            'siswaList' => $siswa, 'existing' => $existing, 'statusList' => ['Hadir', 'Izin', 'Sakit', 'Alpa'],
            'canAbsen' => true, 'isWaliKelas' => false, 'hasAbsen' => $sesi !== null, 'modePonpes' => true,
            'jurnal' => (object) [
                'materi' => $sesi?->jurnal,
                'jumlah_jam' => $sesi?->jumlah_jam,
                'keterangan' => $sesi?->keterangan_pembelajaran,
                'materi_selanjutnya' => $sesi?->materi_selanjutnya,
            ],
        ]);
    }

    public function update(Request $request, JadwalService $service, int $jadwal)
    {
        $tanggal = $this->tanggal($request);
        $data = $request->validate(StoreAbsensiMapelRequest::pembelajaranRules() + [
            'absensi' => 'required|array|list',
            'absensi.*.siswa_id' => 'required|uuid|distinct',
            'absensi.*.status' => 'required|in:Hadir,Izin,Sakit,Alpa',
            'absensi.*.keterangan' => 'nullable|string|max:255',
        ], [
            'absensi.*.status.required' => 'Pilih status kehadiran untuk semua santri.',
        ]);
        $absensi = collect($data['absensi'])->keyBy('siswa_id');

        DB::transaction(function () use ($request, $service, $jadwal, $tanggal, $data, $absensi) {
            $jadwalRow = DB::table('ponpes_jadwal')->where('id', $jadwal)->first();
            abort_unless($jadwalRow, 404);
            DB::table('ponpes_kelas')->where('id', $jadwalRow->kelas_id)->lockForUpdate()->first();
            DB::table('ponpes_jadwal')->where('id', $jadwal)->lockForUpdate()->first();
            $assignment = $this->jadwalGuru($request, $service, $jadwal, $tanggal);
            abort_unless($jadwalRow->kelas_id === $assignment->kelas_id, 409);
            $key = ['jadwal_id' => $jadwal, 'tanggal' => $tanggal->toDateString()];
            $sesi = DB::table('ponpes_sesi')->where($key)->first();
            $anggota = $sesi ? DB::table('ponpes_presensi')->where('sesi_id', $sesi->id)
                : DB::table('ponpes_anggota_kelas')->where('kelas_id', $assignment->kelas_id);
            $ids = $anggota->whereNotNull('siswa_id')->pluck('siswa_id')->sort()->values()->all();
            $submitted = $absensi->keys()->sort()->values()->all();
            if ($ids === [] || $ids !== $submitted) {
                throw ValidationException::withMessages(['status' => 'Daftar santri berubah atau belum lengkap. Muat ulang sesi.']);
            }

            $values = [
                'jurnal' => $data['materi'],
                'jumlah_jam' => $data['jumlah_jam'],
                'keterangan_pembelajaran' => $data['keterangan_pembelajaran'],
                'materi_selanjutnya' => $data['materi_selanjutnya'] ?? null,
                'updated_at' => now(),
            ];
            if ($sesi) {
                DB::table('ponpes_sesi')->where('id', $sesi->id)->update($values);
                $sesiId = $sesi->id;
            } else {
                $sesiId = DB::table('ponpes_sesi')->insertGetId($key + $values + ['created_at' => now()]);
            }

            $names = Siswa::whereIn('id', $ids)->pluck('nama_lengkap', 'id');
            $rows = $absensi->map(fn ($row, $id) => [
                'sesi_id' => $sesiId, 'siswa_id' => $id, 'status' => $row['status'], 'nama' => $names[$id],
                'keterangan' => $row['keterangan'] ?? null,
            ])->values()->all();
            foreach (array_chunk($rows, 150) as $chunk) {
                DB::table('ponpes_presensi')->upsert($chunk, ['sesi_id', 'siswa_id'], ['status', 'keterangan']);
            }
        }, 3);

        return redirect()->route('guru.ponpes.edit', [$jadwal, 'tanggal' => $tanggal->toDateString()])
            ->with('success', 'Presensi dan jurnal disimpan.');
    }

    private function tanggal(Request $request): Carbon
    {
        $data = $request->validate(['tanggal' => 'nullable|date_format:Y-m-d|before_or_equal:today']);

        return Carbon::parse($data['tanggal'] ?? today()->toDateString());
    }

    private function formJadwal(object $jadwal): object
    {
        return (object) [
            'id' => $jadwal->id,
            'kelas' => (object) ['tingkat' => null, 'nama_rombel' => $jadwal->kelas],
            'mataPelajaran' => (object) ['nama_mapel' => $jadwal->mapel, 'kode_mapel' => null],
            'jam_mulai' => $jadwal->mulai,
            'jam_selesai' => $jadwal->selesai,
            'jam_range' => substr($jadwal->mulai, 0, 5).' – '.substr($jadwal->selesai, 0, 5),
        ];
    }

    private function jadwalGuru(Request $request, JadwalService $service, int $id, Carbon $tanggal): object
    {
        $jadwal = $service->aktifPada($service->query(), $tanggal)
            ->where('jadwal.id', $id)->where('pengajar.guru_id', $request->user('guru')->id)->first();
        abort_unless($jadwal, 404);
        abort_if($service->libur($tanggal), 403, 'Tanggal ini ditetapkan sebagai hari libur Ponpes.');

        return $jadwal;
    }
}
