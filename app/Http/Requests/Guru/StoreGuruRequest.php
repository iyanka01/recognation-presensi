<?php

namespace App\Http\Requests\Guru;

use Illuminate\Foundation\Http\FormRequest;

class StoreGuruRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nip' => 'nullable|string|unique:guru,nip|unique:guru,username',
            'nama_lengkap' => 'required|string',
            'jenis_kelamin' => 'required|in:L,P',
            'agama' => 'required|string',
            'tempat_lahir' => 'required|string',
            'tanggal_lahir' => 'required|date',
            'jabatan' => 'required|string',
            'departemen_id' => 'nullable|exists:departemen,id',
            'departemen_ids' => 'nullable|array',
            'departemen_ids.*' => 'exists:departemen,id',
            'no_hp' => 'nullable|string',
            'telegram_chat_id' => 'nullable|string',
            'foto_guru' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'password' => 'nullable|string|min:6',
        ];
    }

    public function messages(): array
    {
        return [
            'nip.unique' => 'NRY/NIP ini sudah digunakan. Jika guru yang sama mengajar di cabang lain, minta Admin Pusat menambahkan cabangnya dari Data Guru.',
        ];
    }
}
