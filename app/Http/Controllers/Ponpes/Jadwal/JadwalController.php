<?php

namespace App\Http\Controllers\Ponpes\Jadwal;

use App\Http\Controllers\Controller;
use App\Services\Ponpes\Jadwal\JadwalService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class JadwalController extends Controller
{
    public function index(Request $request, JadwalService $service)
    {
        $pilihan = $request->validate([
            'edit' => 'nullable|integer',
            'kelas' => 'nullable|integer|exists:ponpes_kelas,id',
            'tanggal' => 'nullable|date_format:Y-m-d',
            'hari' => 'nullable|integer|between:1,7',
            'tampilan' => 'nullable|in:tabel,matriks',
        ]);
        $kelasFilter = $pilihan['kelas'] ?? null;
        $tanggal = isset($pilihan['tanggal']) ? Carbon::parse($pilihan['tanggal']) : null;
        $hariFilter = $pilihan['hari'] ?? null;
        $tampilan = $pilihan['tampilan'] ?? 'tabel';
        $query = $service->query()->when($kelasFilter, fn ($q) => $q->where('jadwal.kelas_id', $kelasFilter));
        $jadwal = $query->orderBy('hari')->orderBy('mulai')->orderByDesc('berlaku_mulai')->get();
        $edit = isset($pilihan['edit']) ? $service->query()->where('jadwal.id', $pilihan['edit'])->first() : null;
        $jadwalPerHari = $jadwal->groupBy('hari');
        $tanggalLibur = $tanggal && $service->libur($tanggal);
        if ($tanggal) {
            $jadwal = $tanggalLibur ? collect() : $service->aktifPada($query, $tanggal)->get();
        } elseif ($hariFilter) {
            $jadwal = $jadwalPerHari->get($hariFilter, collect());
        }
        $terakhir = $edit ? DB::table('ponpes_sesi')->where('jadwal_id', $edit->id)->max('tanggal') : null;
        $mulaiBerlaku = $terakhir ? today()->max(Carbon::parse($terakhir)->addDay())->toDateString()
            : ($edit?->berlaku_mulai ?? today()->toDateString());
        $kelas = DB::table('ponpes_kelas')->orderBy('nama')->get();
        $mapel = DB::table('ponpes_mapel')->orderBy('nama')->get();
        $pengajar = DB::table('ponpes_pengajar')->join('guru', 'guru.id', '=', 'ponpes_pengajar.guru_id')
            ->orderBy('guru.nama_lengkap')->get(['ponpes_pengajar.id', 'guru.nama_lengkap as nama']);

        return view('ponpes.jadwal.index', compact(
            'jadwal', 'kelas', 'mapel', 'pengajar', 'edit', 'mulaiBerlaku',
            'kelasFilter', 'tanggal', 'tanggalLibur', 'hariFilter', 'tampilan', 'jadwalPerHari'
        ));
    }

    public function store(Request $request)
    {
        $this->save($request);

        return redirect()->route('ponpes.jadwal.index')->with('success', 'Jadwal disimpan.');
    }

    public function update(Request $request, int $jadwal)
    {
        $this->save($request, $jadwal);

        return redirect()->route('ponpes.jadwal.index')->with('success', 'Jadwal diperbarui.');
    }

    private function save(Request $request, ?int $id = null): void
    {
        $data = $request->validate([
            'kelas_id' => 'required|integer|exists:ponpes_kelas,id',
            'mapel_id' => 'required|integer|exists:ponpes_mapel,id',
            'pengajar_id' => 'required|integer|exists:ponpes_pengajar,id',
            'hari' => 'required|integer|between:1,7',
            'mulai' => 'required|date_format:H:i',
            'selesai' => 'required|date_format:H:i|after:mulai',
            'berlaku_mulai' => 'sometimes|required|date_format:Y-m-d',
        ]);
        $data['berlaku_mulai'] ??= today()->toDateString();

        DB::transaction(function () use ($id, $data) {
            DB::table('ponpes_kelas')->where('id', $data['kelas_id'])->lockForUpdate()->first();
            DB::table('ponpes_pengajar')->where('id', $data['pengajar_id'])->lockForUpdate()->first();
            $jadwal = DB::table('ponpes_jadwal');
            $versiLama = null;
            if ($id !== null) {
                $versiLama = (clone $jadwal)->where('id', $id)->lockForUpdate()->first();
                abort_unless($versiLama, 404);
                if ($versiLama->berlaku_sampai !== null) {
                    throw ValidationException::withMessages(['jadwal' => 'Jadwal yang sudah berakhir tidak dapat diubah.']);
                }
                $terakhir = DB::table('ponpes_sesi')->where('jadwal_id', $id)->max('tanggal');
                if ($terakhir && $data['berlaku_mulai'] <= $terakhir) {
                    throw ValidationException::withMessages(['berlaku_mulai' => 'Jadwal baru harus berlaku setelah sesi terakhir yang sudah diisi.']);
                }
            }

            $bentrok = (clone $jadwal)->where('hari', $data['hari'])
                ->where('mulai', '<', $data['selesai'].':00')->where('selesai', '>', $data['mulai'].':00')
                ->where(fn ($query) => $query->where('kelas_id', $data['kelas_id'])->orWhere('pengajar_id', $data['pengajar_id']))
                ->where(fn ($query) => $query->whereNull('berlaku_sampai')->orWhere('berlaku_sampai', '>=', $data['berlaku_mulai']))
                ->when($id !== null, fn ($query) => $query->where('id', '!=', $id))
                ->exists();

            if ($bentrok) {
                throw ValidationException::withMessages(['mulai' => 'Jadwal bentrok dengan kelas atau pengajar.']);
            }

            $data['mulai'] .= ':00';
            $data['selesai'] .= ':00';
            if ($versiLama && $terakhir) {
                (clone $jadwal)->where('id', $id)->update([
                    'berlaku_sampai' => Carbon::parse($data['berlaku_mulai'])->subDay()->toDateString(),
                    'updated_at' => now(),
                ]);
                $id = null;
            }

            if ($id === null) {
                $jadwal->insert($data + ['created_at' => now(), 'updated_at' => now()]);
            } else {
                $jadwal->where('id', $id)->update($data + ['updated_at' => now()]);
            }
        }, 3);
    }

    public function destroy(int $jadwal)
    {
        return DB::transaction(function () use ($jadwal) {
            $query = DB::table('ponpes_jadwal')->where('id', $jadwal);
            $row = (clone $query)->lockForUpdate()->first();
            abort_unless($row, 404);
            if ($row->berlaku_sampai !== null) {
                return back()->withErrors(['jadwal' => 'Jadwal ini sudah berakhir.']);
            }

            $terakhir = DB::table('ponpes_sesi')->where('jadwal_id', $jadwal)->max('tanggal');
            if ($terakhir) {
                $query->update(['berlaku_sampai' => max($terakhir, today()->subDay()->toDateString()), 'updated_at' => now()]);
            } else {
                $query->delete();
            }

            return back()->with('success', 'Jadwal dihentikan.');
        });
    }
}
