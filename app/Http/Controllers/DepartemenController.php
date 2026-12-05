<?php

namespace App\Http\Controllers;

use App\Http\Requests\Departemen\StoreDepartemenRequest;
use App\Http\Requests\Departemen\UpdateDepartemenRequest;
use App\Models\Departemen;
use App\Models\Guru;
use App\Services\Departemen\DepartemenService;
use Illuminate\Http\Request;

class DepartemenController extends Controller
{
    protected DepartemenService $departemenService;

    public function __construct(DepartemenService $departemenService)
    {
        $this->departemenService = $departemenService;
    }

    public function index()
    {
        $departemens = Departemen::with('kepalaSekolah')
            ->withCount('kelas')
            ->latest()
            ->paginate(15)
            ->appends(request()->only('pengaturan'));

        $gurus = Guru::where('status', 'Aktif')->orderBy('nama_lengkap', 'asc')->get();

        return view('departemen.index', compact('departemens', 'gurus'));
    }

    public function store(StoreDepartemenRequest $request)
    {
        $this->departemenService->store($request->validated(), $request->file('logo'));

        return redirect()->route('departemen.index')->with('success', 'Departemen baru berhasil ditambahkan!');
    }

    public function editPengaturan(Request $request)
    {
        $departemen = $this->ownDepartemen($request)->load('kepalaSekolah');
        $pengaturan = \App\Models\PengaturanLembaga::first();

        return view('departemen.pengaturan', compact('departemen', 'pengaturan'));
    }

    public function updatePengaturan(Request $request)
    {
        $departemen = $this->ownDepartemen($request);
        $data = $request->validate([
            'nama_kop' => 'nullable|string|max:255',
            'yayasan_kop' => 'nullable|string|max:255',
            'alamat' => 'nullable|string|max:2000',
            'no_telp' => 'nullable|string|max:50',
            'website_kop' => 'nullable|string|max:200',
            'tempat_tanda_tangan' => 'nullable|string|max:100',
            'logo' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
        ]);
        unset($data['logo']);
        $this->departemenService->update($departemen, $data, $request->file('logo'));

        return redirect()->route('pengaturan-departemen.edit')->with('success', 'Pengaturan departemen disimpan.');
    }

    public function editGps(Request $request)
    {
        $departemen = $this->ownDepartemen($request);

        return view('departemen.gps', compact('departemen'));
    }

    public function updateGps(Request $request)
    {
        $departemen = $this->ownDepartemen($request);
        $validated = $request->validate([
            'latitude' => ['present', 'required_with:longitude,radius_meter', 'nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['present', 'required_with:latitude,radius_meter', 'nullable', 'numeric', 'between:-180,180'],
            'radius_meter' => ['present', 'nullable', 'integer', 'between:10,10000'],
        ]);

        $departemen->update($validated);

        return redirect()->route('gps-cabang.edit')->with('success', 'Pengaturan GPS cabang berhasil disimpan.');
    }

    private function ownDepartemen(Request $request): Departemen
    {
        $admin = $request->user('web');
        abort_unless($admin?->isDepartemen(), 403);

        return $admin->departemen()->firstOrFail();
    }

    public function update(UpdateDepartemenRequest $request, $id)
    {
        $departemen = Departemen::findOrFail($id);
        $this->departemenService->update($departemen, $request->validated(), $request->file('logo'));

        return redirect()->route('departemen.index')->with('success', 'Data Departemen berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $departemen = Departemen::findOrFail($id);
        $result = $this->departemenService->delete($departemen);

        if (!$result['success']) {
            return redirect()->route('departemen.index')->with('error', $result['message']);
        }

        return redirect()->route('departemen.index')->with('success', $result['message']);
    }
}
