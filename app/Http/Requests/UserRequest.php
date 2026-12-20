<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Spatie\Permission\Models\Role;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('users.manage');
    }

    public function rules(): array
    {
        $id = $this->route('user')?->id;

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($id)],
            'role' => ['required', Rule::in(Role::pluck('name')->all())],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
            'permissions' => ['nullable', 'array'],
            // Pengurus tidak boleh mendapat izin administrasi (Matriks Bagian 4.3)
            'permissions.*' => [
                'string',
                Rule::exists('permissions', 'name'),
                Rule::notIn(['users.manage', 'roles.manage', 'audit.view']),
            ],
        ];

        if ($this->isMethod('post')) {
            $rules['password'] = ['required', Password::min(8)->letters()->numbers()];
        }

        return $rules;
    }
}