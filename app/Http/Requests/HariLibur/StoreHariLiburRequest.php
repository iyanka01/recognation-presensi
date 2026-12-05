<?php

namespace App\Http\Requests\HariLibur;

use Illuminate\Foundation\Http\FormRequest;
use App\Services\Security\DepartemenScopeService;
use Illuminate\Validation\Rule;

class StoreHariLiburRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (!$this->has('tipe')) {
            $this->merge(['tipe' => 'tanggal']);
        }
        if ($departemenId = DepartemenScopeService::currentDepartemenId()) {
            $this->merge(['departemen_id' => $departemenId]);
        }
    }

    public function rules(): array
    {
        return [
            'tipe'       => 'required|in:tanggal,hari',
            'departemen_id' => ['nullable', 'uuid', 'exists:departemen,id'],
            'tanggal' => ['exclude_unless:tipe,tanggal', 'required', 'date_format:Y-m-d',
                Rule::unique('hari_liburs', 'tanggal')->where('departemen_id', $this->input('departemen_id'))],
            'hari' => ['exclude_unless:tipe,hari', 'required', 'in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
                Rule::unique('hari_liburs', 'hari')->where('departemen_id', $this->input('departemen_id'))],
            'keterangan' => 'required|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'tanggal.unique' => 'Tanggal ini sudah diatur sebagai hari libur.',
            'hari.unique'    => 'Hari rutin ini sudah diatur sebagai hari libur.',
        ];
    }
}
