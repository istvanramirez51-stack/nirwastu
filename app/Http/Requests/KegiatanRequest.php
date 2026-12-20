<?php

namespace App\Http\Requests;

use App\Models\Kegiatan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KegiatanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('events.manage');
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'kategori_id' => ['required', Rule::exists('kategori_kegiatan', 'id')->where('aktif', true)],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'waktu_mulai' => ['nullable', 'date_format:H:i'],
            'waktu_selesai' => ['nullable', 'date_format:H:i', 'after:waktu_mulai'],
            'lokasi' => ['nullable', 'string', 'max:255'],
            'penanggung_jawab_id' => ['required', Rule::exists('users', 'id')],
            'visibilitas' => ['required', Rule::in(['publik', 'internal'])],
            'petugas' => ['nullable', 'array'],
            'petugas.*' => ['integer', Rule::exists('users', 'id')],
        ];
    }
}