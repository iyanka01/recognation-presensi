<?php

namespace App\Http\Controllers\Pelanggaran;

use App\Http\Controllers\Controller;
use App\Models\Departemen;
use App\Models\Kelas;
use App\Services\Presensi\PresensiAdminService;
use App\Services\Pelanggaran\CatatPelanggaran;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CatatanController extends Controller
{
    public function __construct(private PresensiAdminService $presensi) {}

    public function index(Request $request, string $modul)
    {
        $filter = $this->filter($request);
        $query = $this->filtered($modul, $request, $filter);

        return view('pelanggaran.catatan.index', $this->pilihan($request, $filter) + [
            'modul' => $modul,
            'filter' => $filter,
            'rows' => $query->orderByDesc('tanggal')->orderByDesc('id')->paginate(20)->withQueryString(),
            'edit' => isset($filter['edit']) ? $this->find($modul, $request, $filter['edit']) : null,
            'bentuk' => $modul === 'siswa' ? DB::table('bentuk_pelanggaran')->orderBy('nama')->get() : collect(),
        ]);
    }

    public function laporan(Request $request)
    {
        $filter = $this->filter($request);
        $query = $this->filtered('siswa', $request, $filter);
        $ringkasan = (clone $query)->selectRaw('COUNT(*) as jumlah, COALESCE(SUM(bobot), 0) as bobot')->first();
        $rows = $query->select('siswa_id', 'kelas_id', 'departemen_id', 'nama_siswa', 'nama_kelas')
            ->selectRaw('COUNT(*) as jumlah, SUM(bobot) as bobot')
            ->groupBy('siswa_id', 'kelas_id', 'departemen_id', 'nama_siswa', 'nama_kelas')
            ->orderByDesc('bobot')->orderBy('nama_siswa')->orderBy('siswa_id')->orderBy('kelas_id')
            ->paginate(20)->withQueryString();

        return view('pelanggaran.laporan.index', $this->pilihan($request, $filter) + compact('filter', 'rows', 'ringkasan'));
    }

    public function store(Request $request, string $modul, CatatPelanggaran $pelanggaran)
    {
        $data = $this->validateCatatan($request, $modul);
        $siswa = $this->presensi->siswa($this->departemen($request))
            ->with('kelas')->whereHas('kelas')->findOrFail($data['siswa_id']);

        $admin = $request->user();
        $pencatat = $admin->name ?? $admin->nama_lengkap ?? $admin->username;
        if ($modul === 'siswa') {
            $pelanggaran->simpan($siswa, $data['bentuk_id'], $data['tanggal'], $pencatat);

            return $this->kembali($modul)->with('success', 'Catatan berhasil disimpan.');
        }

        $values = $this->nilai($request, $modul, $data);
        try {
            $this->scoped($modul, $request)->insert($values + [
                'siswa_id' => $siswa->id,
                'kelas_id' => $siswa->kelas_id,
                'departemen_id' => $siswa->kelas->departemen_id,
                'nama_siswa' => $siswa->nama_lengkap,
                'nama_kelas' => $siswa->kelas->nama_rombel,
                'diinput_oleh' => $pencatat,
                'created_at' => now(),
            ]);
        } catch (\Throwable $exception) {
            $this->hapusSurat($values['surat'] ?? null);
            throw $exception;
        }

        return $this->kembali($modul)->with('success', 'Catatan berhasil disimpan.');
    }

    public function update(Request $request, string $modul, int $id)
    {
        $data = $this->validateCatatan($request, $modul, true);
        $values = [];
        try {
            $suratLama = DB::transaction(function () use ($request, $modul, $id, $data, &$values) {
                $query = $this->scoped($modul, $request)->where('id', $id);
                $row = (clone $query)->lockForUpdate()->first();
                abort_unless($row, 404);
                $values = $this->nilai($request, $modul, $data, $row);
                $query->update($values);

                return isset($values['surat']) ? $row->surat : null;
            });
        } catch (\Throwable $exception) {
            $this->hapusSurat($values['surat'] ?? null);
            throw $exception;
        }
        $this->hapusSurat($suratLama);

        return $this->kembali($modul)->with('success', 'Catatan berhasil diperbarui.');
    }

    public function destroy(Request $request, string $modul, int $id)
    {
        $surat = DB::transaction(function () use ($request, $modul, $id) {
            $query = $this->scoped($modul, $request)->where('id', $id);
            $row = (clone $query)->lockForUpdate()->first();
            abort_unless($row, 404);
            $query->delete();

            return $row->surat ?? null;
        });
        $this->hapusSurat($surat);

        return $this->kembali($modul)->with('success', 'Catatan berhasil dihapus.');
    }

    public function surat(Request $request, int $id)
    {
        $row = $this->find('sanksi', $request, $id);
        abort_unless(Storage::disk('local')->exists($row->surat), 404);

        return Storage::disk('local')->download($row->surat, 'surat-sanksi-'.$id.'.pdf');
    }

    private function nilai(Request $request, string $modul, array $data, ?object $row = null): array
    {
        $values = ['tanggal' => $data['tanggal'], 'updated_at' => now()];

        if ($modul === 'siswa' && (int) $data['bentuk_id'] !== (int) ($row->bentuk_id ?? 0)) {
            $bentuk = DB::table('bentuk_pelanggaran')->find($data['bentuk_id']);
            abort_unless($bentuk, 404);
            $values += ['bentuk_id' => $bentuk->id, 'nama_bentuk' => $bentuk->nama, 'bobot' => $bentuk->bobot];
        }

        if ($request->hasFile('surat')) {
            $path = $request->file('surat')->store('surat-sanksi', 'local');
            abort_unless($path, 500, 'Surat gagal disimpan.');
            $values['surat'] = $path;
        }

        return $values;
    }

    private function validateCatatan(Request $request, string $modul, bool $edit = false): array
    {
        $rules = ['tanggal' => ['required', 'date_format:Y-m-d']];
        if (!$edit) {
            $rules['siswa_id'] = ['required', 'uuid'];
        }
        if ($modul === 'siswa') {
            $rules['bentuk_id'] = ['required', 'integer', 'exists:bentuk_pelanggaran,id'];
        } else {
            $rules['surat'] = [$edit ? 'nullable' : 'required', 'file', 'mimes:pdf', 'max:5120'];
        }

        return $request->validate($rules);
    }

    private function filter(Request $request): array
    {
        return $request->validate([
            'departemen_id' => ['nullable', 'uuid'],
            'kelas_id' => ['nullable', 'uuid'],
            'siswa_id' => ['nullable', 'uuid'],
            'dari' => ['nullable', 'date_format:Y-m-d'],
            'sampai' => ['nullable', 'date_format:Y-m-d', ...($request->filled('dari') ? ['after_or_equal:dari'] : [])],
            'edit' => ['nullable', 'integer'],
        ]);
    }

    private function pilihan(Request $request, array $filter): array
    {
        $scope = $this->departemen($request);
        $departemen = $scope ?? ($filter['departemen_id'] ?? null);
        $kelas = Kelas::query()->when($scope, fn ($q, $id) => $q->where('departemen_id', $id))
            ->orderBy('nama_rombel')->get(['id', 'nama_rombel', 'departemen_id']);
        $siswa = $this->presensi->siswa($scope)->whereHas('kelas')
            ->orderBy('nama_lengkap')->get(['id', 'nama_lengkap', 'nis', 'kelas_id']);

        return [
            'kelas' => $kelas,
            'siswa' => $siswa,
            'departemenAktif' => $departemen,
            'departemenOptions' => $scope ? collect() : Departemen::orderBy('nama_departemen')->get(['id', 'nama_departemen']),
        ];
    }

    private function filtered(string $modul, Request $request, array $filter): Builder
    {
        return $this->scoped($modul, $request)
            ->when($request->user()->isPusat() && !empty($filter['departemen_id']), fn ($q) => $q->where('departemen_id', $filter['departemen_id']))
            ->when($filter['kelas_id'] ?? null, fn ($q, $id) => $q->where('kelas_id', $id))
            ->when($filter['siswa_id'] ?? null, fn ($q, $id) => $q->where('siswa_id', $id))
            ->when($filter['dari'] ?? null, fn ($q, $tanggal) => $q->where('tanggal', '>=', $tanggal))
            ->when($filter['sampai'] ?? null, fn ($q, $tanggal) => $q->where('tanggal', '<=', $tanggal));
    }

    private function scoped(string $modul, Request $request): Builder
    {
        return DB::table($modul === 'siswa' ? 'pelanggaran_siswa' : 'sanksi_pelanggaran')
            ->when($this->departemen($request), fn ($q, $id) => $q->where('departemen_id', $id));
    }

    private function departemen(Request $request): ?string
    {
        $admin = $request->user();
        if ($admin->isPusat()) {
            return null;
        }

        abort_unless($admin->scopedDepartemenId(), 403);

        return $admin->scopedDepartemenId();
    }

    private function find(string $modul, Request $request, int $id): object
    {
        $row = $this->scoped($modul, $request)->find($id);
        abort_unless($row, 404);

        return $row;
    }

    private function kembali(string $modul)
    {
        return redirect()->route('pelanggaran.catatan', $modul);
    }

    private function hapusSurat(?string $path): void
    {
        if ($path) {
            Storage::disk('local')->delete($path);
        }
    }
}
