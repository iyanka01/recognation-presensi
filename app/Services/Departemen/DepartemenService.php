<?php

namespace App\Services\Departemen;

use App\Models\Departemen;
use App\Models\TemplateKartuId;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class DepartemenService
{
    public function store(array $validated, ?UploadedFile $logo = null): Departemen
    {
        if ($logo) {
            $validated['logo'] = $logo->store('departemen', 'public');
        }

        return Departemen::create($validated);
    }

    public function update(Departemen $departemen, array $validated, ?UploadedFile $logo = null): bool
    {
        if (!$logo) {
            unset($validated['logo']);
            return $departemen->update($validated);
        }

        $path = $logo->store('departemen', 'public');
        if (!$path) {
            throw \Illuminate\Validation\ValidationException::withMessages(['logo' => 'Logo gagal disimpan.']);
        }

        try {
            $previous = \Illuminate\Support\Facades\DB::transaction(function () use ($departemen, $validated, $path) {
                $unit = Departemen::lockForUpdate()->findOrFail($departemen->id);
                $previous = $unit->logo;
                $unit->update(array_merge($validated, ['logo' => $path]));
                return $previous;
            });
        } catch (\Throwable $exception) {
            Storage::disk('public')->delete($path);
            throw $exception;
        }
        if ($previous) {
            Storage::disk('public')->delete($previous);
        }

        return true;
    }

    public function delete(Departemen $departemen): array
    {
        if ($departemen->kelas()->count() > 0) {
            return [
                'success' => false,
                'message' => 'Departemen tidak dapat dihapus karena masih memiliki data kelas!',
            ];
        }

        if ($departemen->logo && Storage::disk('public')->exists($departemen->logo)) {
            Storage::disk('public')->delete($departemen->logo);
        }

        $gambarTemplate = TemplateKartuId::where('departemen_id', $departemen->id)->pluck('gambar')->all();
        $departemen->delete();
        Storage::disk('local')->delete($gambarTemplate);

        return [
            'success' => true,
            'message' => 'Departemen berhasil dihapus!',
        ];
    }
}
