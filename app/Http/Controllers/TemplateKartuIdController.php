<?php

namespace App\Http\Controllers;

use App\Models\Departemen;
use App\Models\TemplateKartuId;
use App\Services\Security\DepartemenScopeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class TemplateKartuIdController extends Controller
{
    public function store(Request $request)
    {
        $scope = $this->scope($request);
        $departemenId = $scope ?? $request->validate([
            'departemen_id' => ['required', 'uuid', 'exists:departemen,id'],
        ])['departemen_id'];
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100', Rule::unique('template_kartu_ids', 'nama')->where('departemen_id', $departemenId)],
            'gambar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:max_width=3000,max_height=4500'],
        ], [
            'nama.unique' => 'Nama template ini sudah dipakai di departemen tersebut.',
            'gambar.uploaded' => 'Unggahan gagal. Pastikan ukuran gambar tidak melebihi 2 MB.',
            'gambar.image' => 'Template harus berupa gambar JPG, PNG, atau WebP.',
            'gambar.mimes' => 'Gunakan format JPG, PNG, atau WebP.',
            'gambar.max' => 'Ukuran template maksimal 2 MB.',
            'gambar.dimensions' => 'Dimensi template maksimal 3.000 × 4.500 piksel.',
        ]);

        $path = $request->file('gambar')->store('template-kartu-id', 'local');
        if (!$path) {
            throw ValidationException::withMessages(['gambar' => 'Template gagal disimpan. Coba unggah kembali.']);
        }

        try {
            TemplateKartuId::create(['departemen_id' => $departemenId, 'nama' => $data['nama'], 'gambar' => $path]);
        } catch (\Throwable $exception) {
            Storage::disk('local')->delete($path);
            throw $exception;
        }

        return redirect()->route('cetak-kartu.index', $scope ? [] : ['departemen_id' => $departemenId])
            ->with('success', 'Template kartu berhasil disimpan.');
    }

    public function gambar(Request $request, int $id)
    {
        $template = $this->template($request, $id);
        $disk = Storage::disk('local');
        abort_unless($disk->exists($template->gambar), 404);

        return $disk->response($template->gambar, headers: ['Cache-Control' => 'private, no-store']);
    }

    public function preview(Request $request, int $id)
    {
        $template = $this->template($request, $id);
        $departemen = Departemen::findOrFail($template->departemen_id);
        $users = [(object) ['nama_lengkap' => 'Contoh Nama Siswa', 'nis' => '000123', 'foto_siswa' => null, 'kelas' => null]];
        $type = 'siswa';
        $preview = true;

        return response()->view('cetak-kartu.print', compact('users', 'type', 'departemen', 'template', 'preview'))
            ->header('Cache-Control', 'private, no-store');
    }

    private function template(Request $request, int $id): TemplateKartuId
    {
        return TemplateKartuId::query()->when($this->scope($request), fn ($query, $scope) => $query->where('departemen_id', $scope))
            ->findOrFail($id);
    }

    private function scope(Request $request): ?string
    {
        if ($request->user('web')->isPusat()) {
            return null;
        }

        $scope = DepartemenScopeService::currentDepartemenId();
        abort_unless($scope, 403);

        return $scope;
    }
}
