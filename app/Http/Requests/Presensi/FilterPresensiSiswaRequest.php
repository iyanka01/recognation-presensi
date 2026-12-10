<?php

namespace App\Http\Requests\Presensi;

use Illuminate\Foundation\Http\FormRequest;

class FilterPresensiSiswaRequest extends FormRequest
{
    protected $redirectRoute = 'siswa.presensi';

    protected function prepareForValidation(): void
    {
        $today = today();
        $bulan = $this->query('bulan');
        if (is_string($bulan) && preg_match('/\A\d{4}-(0[1-9]|1[0-2])\z/', $bulan)) {
            $awalBulan = \Carbon\Carbon::createFromFormat('!Y-m', $bulan);
            $this->merge([
                'dari' => $awalBulan->toDateString(),
                'sampai' => $awalBulan->copy()->endOfMonth()->toDateString(),
            ]);
            return;
        }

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
            'mapel_id' => ['nullable', 'uuid'],
            'bulan' => ['nullable', 'date_format:Y-m'],
        ];
    }

    public function messages(): array
    {
        return [
            'dari.date_format' => 'Tanggal mulai tidak valid.',
            'sampai.date_format' => 'Tanggal akhir tidak valid.',
            'sampai.after_or_equal' => 'Tanggal akhir harus sama dengan atau setelah tanggal mulai.',
            'mapel_id.uuid' => 'Pilihan mata pelajaran tidak valid.',
            'bulan.date_format' => 'Pilihan bulan tidak valid.',
        ];
    }

    public function rentangTanggal(): array
    {
        return [$this->validated('dari'), $this->validated('sampai')];
    }
}
