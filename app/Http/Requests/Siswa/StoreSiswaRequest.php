<?php

namespace App\Http\Requests\Siswa;

use App\Services\Security\DepartemenScopeService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user('web')?->isPusat() || DepartemenScopeService::currentDepartemenId() !== null;
    }

    public function rules(): array
    {
        $scope = DepartemenScopeService::currentDepartemenId();
        return [
            'nis' => 'required|string|unique:siswa,nis',
            'nisn' => 'nullable|string|unique:siswa,nisn',
            'nama_lengkap' => 'required|string',
            'jenis_kelamin' => 'required|in:L,P',
            'agama' => 'required|string',
            'tempat_lahir' => 'required|string',
            'tanggal_lahir' => 'required|date',
            'kelas_id' => ['required', Rule::exists('kelas', 'id')->when($scope, fn ($rule) => $rule->where('departemen_id', $scope))],
            'no_hp_wali' => 'nullable|string',
            'telegram_chat_id' => 'nullable|string',
            'foto_siswa' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'nis.unique' => 'NIS ini sudah digunakan.',
            'nisn.unique' => 'NISN ini sudah digunakan.',
            'kelas_id.exists' => 'Kelas yang dipilih tidak tersedia untuk akun ini.',
        ];
    }
}
