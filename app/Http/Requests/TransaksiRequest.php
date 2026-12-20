<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TransaksiRequest extends FormRequest
{
    public function authorize(): bool
    {
        $transaksi = $this->route('transaksi');

        if ($transaksi) {
            return $this->user()->can('finance.update') && $transaksi->isEditable();
        }

        return $this->user()->can('finance.create');
    }

    public function rules(): array
    {
        return [
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'tipe' => ['required', Rule::in(['pemasukan', 'pengeluaran'])],
            'kategori_id' => [
                'required',
                Rule::exists('kategori_transaksi', 'id')->where('tipe', $this->tipe)->where('aktif', true),
            ],
            'deskripsi' => ['required', 'string', 'max:255'],
            'nominal' => ['required', 'integer', 'min:1'],
            'metode_pembayaran' => ['required', 'string', 'max:50'],
            'bukti' => ['nullable', 'array'],
            'bukti.*' => ['file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
        ];
    }
}