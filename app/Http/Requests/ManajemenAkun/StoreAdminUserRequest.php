<?php

namespace App\Http\Requests\ManajemenAkun;

use Illuminate\Foundation\Http\FormRequest;

class StoreAdminUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_lengkap'  => ['required', 'string', 'max:255'],
            'username'      => ['required', 'string', 'max:255', 'unique:admin_users,username'],
            'password'      => ['required', 'string', 'min:8', 'confirmed'],
            'role'          => ['required', 'in:pusat,departemen'],
            'departemen_id' => ['required_if:role,departemen', 'nullable', 'exists:departemen,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'departemen_id.required_if' => 'Departemen wajib dipilih untuk akun Admin Departemen.',
        ];
    }
}
