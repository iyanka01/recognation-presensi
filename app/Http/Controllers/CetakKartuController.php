<?php

namespace App\Http\Controllers;

use App\Models\Departemen;
use App\Models\Kelas;
use App\Models\TemplateKartuId;
use App\Services\Presensi\PresensiAdminService;
use App\Services\Security\DepartemenScopeService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CetakKartuController extends Controller
{
    public function __construct(private PresensiAdminService $dataPresensi) {}

    public function index(Request $request)
    {
        $departemen = $this->departemen($request);
        $kelasList = $this->kelas($departemen?->id)->orderBy('tingkat')->orderBy('nama_rombel')->get();
        $guruList = $this->dataPresensi->guru($departemen?->id)->orderBy('nama_lengkap')->get(['id', 'nama_lengkap']);
        $departemenList = $request->user('web')->isPusat() ? Departemen::orderBy('nama_departemen')->get() : collect();
        $templates = $departemen
            ? TemplateKartuId::where('departemen_id', $departemen->id)->orderBy('nama')->get()
            : collect();

        return view('cetak-kartu.index', compact('kelasList', 'guruList', 'departemen', 'departemenList', 'templates'));
    }

    public function getSiswa(Request $request, string $kelas_id)
    {
        $departemen = $this->departemen($request);
        $this->kelas($departemen?->id)->findOrFail($kelas_id);
        $siswa = $this->dataPresensi->siswa($departemen?->id)->where('kelas_id', $kelas_id)
            ->orderBy('nama_lengkap')->get(['id', 'nama_lengkap']);

        return response()->json($siswa)->header('Cache-Control', 'private, no-store');
    }

    public function print(Request $request)
    {
        $departemen = $this->departemen($request);
        $isSiswa = $request->input('type') === 'siswa';
        $data = $request->validate([
            'type' => ['required', 'in:siswa,guru'],
            'filter' => ['required', Rule::in($isSiswa ? ['kelas', 'individu'] : ['semua', 'individu'])],
            'kelas_id' => [Rule::requiredIf($isSiswa && $request->input('filter') === 'kelas'), 'nullable', 'uuid'],
            'siswa_id' => [Rule::requiredIf($isSiswa && $request->input('filter') === 'individu'), 'nullable', 'uuid'],
            'guru_id' => [Rule::requiredIf(!$isSiswa && $request->input('filter') === 'individu'), 'nullable', 'uuid'],
            'template_id' => ['nullable', 'integer'],
        ]);
        $type = $data['type'];

        if ($isSiswa) {
            $kelasId = $data['kelas_id'] ?? null;
            if ($kelasId) {
                $this->kelas($departemen?->id)->findOrFail($kelasId);
            }

            $query = $this->dataPresensi->siswa($departemen?->id)
                ->when($kelasId, fn ($query, $id) => $query->where('kelas_id', $id))
                ->with('kelas.departemen');
            if ($data['filter'] === 'individu') {
                $query->whereKey($data['siswa_id']);
            }
        } else {
            $query = $this->dataPresensi->guru($departemen?->id)->with('departemen');
            if ($data['filter'] === 'individu') {
                $query->whereKey($data['guru_id']);
            }
        }

        $template = null;
        if (isset($data['template_id'])) {
            abort_unless($departemen, 404);
            $template = TemplateKartuId::where('departemen_id', $departemen->id)->findOrFail($data['template_id']);
        }

        $users = $query->orderBy('nama_lengkap')->get();
        if ($users->isEmpty()) {
            if ($data['filter'] === 'individu') {
                abort(404);
            }

            return back()->with('error', 'Tidak ada data dalam pilihan ini yang dapat dicetak.');
        }

        $unduhZip = $data['filter'] !== 'individu';

        return response()->view('cetak-kartu.print', compact('users', 'type', 'departemen', 'template', 'unduhZip'))
            ->header('Cache-Control', 'private, no-store');
    }

    private function kelas(?string $departemenId): Builder
    {
        return Kelas::query()->when($departemenId, fn ($query, $id) => $query->where('departemen_id', $id));
    }

    private function departemen(Request $request): ?Departemen
    {
        $scope = DepartemenScopeService::currentDepartemenId();
        if (!$request->user('web')->isPusat()) {
            abort_unless($scope, 403);

            return Departemen::findOrFail($scope);
        }

        $id = $request->validate(['departemen_id' => ['nullable', 'uuid']])['departemen_id'] ?? null;

        return $id ? Departemen::findOrFail($id) : null;
    }
}
