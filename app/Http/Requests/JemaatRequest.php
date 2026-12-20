<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class JemaatRequest extends FormRequest
{
    public function authorize(): bool
    {
        $id = $this->route('jemaat')?->id;

        return $this->user()->can($id ? 'members.update' : 'members.create');
    }

    public function rules(): array
    {
        $id = $this->route('jemaat')?->id;

        return [
            // Nomor anggota: format resmi menunggu pertanyaan terbuka PRD #6; sementara string unik bebas.
            'nomor_anggota' => ['required', 'string', 'max:50', Rule::unique('jemaat', 'nomor_anggota')->ignore($id)],
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'tempat_lahir' => ['nullable', 'string', 'max:255'],
            'tanggal_lahir' => ['nullable', 'date', 'before:today'],
            'alamat' => ['nullable', 'string', 'max:1000'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'tanggal_bergabung' => ['nullable', 'date', 'before_or_equal:today'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif', 'pindah', 'meninggal'])],
            'foto' => ['nullable', 'image', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'nomor_anggota.unique' => 'Nomor anggota ini sudah dipakai jemaat lain.',
        ];
    }
}