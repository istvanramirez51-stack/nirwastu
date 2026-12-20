<?php

namespace App\Http\Requests;

use App\Models\Setting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ArsipRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->route('arsip')
            ? $this->user()->can('archives.upload')
            : $this->user()->can('archives.upload');
    }

    public function rules(): array
    {
        $maxKb = (int) Setting::get('max_upload_kb', 5120);
        $isBaru = ! $this->route('arsip');

        return [
            'nama_dokumen' => ['required', 'string', 'max:255'],
            'kategori_id' => ['required', Rule::exists('kategori_arsip', 'id')->where('aktif', true)],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'tanggal_dokumen' => ['nullable', 'date', 'before_or_equal:today'],
            'tingkat_akses' => ['required', Rule::in(['umum', 'terbatas'])],
            'berkas' => [$isBaru ? 'required' : 'nullable', 'file', 'mimes:pdf,docx,xlsx,jpg,jpeg,png', "max:{$maxKb}"],
        ];
    }

    public function messages(): array
    {
        return [
            'berkas.max' => 'Ukuran berkas melebihi batas yang diizinkan administrator.',
            'berkas.mimes' => 'Format berkas harus PDF, DOCX, XLSX, JPG, JPEG, atau PNG.',
        ];
    }
}