<?php

namespace App\Http\Requests\HariLibur;

use Illuminate\Foundation\Http\FormRequest;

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
    }

    public function rules(): array
    {
        return [
            'tipe'       => 'required|in:tanggal,hari',
            'tanggal'    => 'required_if:tipe,tanggal|nullable|date|unique:hari_liburs,tanggal',
            'hari'       => 'required_if:tipe,hari|nullable|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu|unique:hari_liburs,hari',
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
