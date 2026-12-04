<?php

namespace App\Http\Requests\Presensi;

use Illuminate\Foundation\Http\FormRequest;

class FilterPresensiSiswaRequest extends FormRequest
{
    protected $redirectRoute = 'siswa.presensi';

    protected function prepareForValidation(): void
    {
        $today = today();
        $this->merge([
            'dari' => $this->query('dari') ?? $today->copy()->startOfYear()->toDateString(),
            'sampai' => $this->query('sampai') ?? $today->toDateString(),
        ]);
    }

    public function rules(): array
    {
        return [
            'dari' => ['required', 'date_format:Y-m-d'],
            'sampai' => ['required', 'date_format:Y-m-d', 'after_or_equal:dari'],
        ];
    }

    public function messages(): array
    {
        return [
            'dari.date_format' => 'Tanggal mulai tidak valid.',
            'sampai.date_format' => 'Tanggal akhir tidak valid.',
            'sampai.after_or_equal' => 'Tanggal akhir harus sama dengan atau setelah tanggal mulai.',
        ];
    }

    public function rentangTanggal(): array
    {
        return [$this->validated('dari'), $this->validated('sampai')];
    }
}
