<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BuktiTransaksi extends Model
{
    protected $table = 'bukti_transaksi';

    protected $fillable = ['transaksi_id', 'nama_file', 'path_file', 'mime_type', 'ukuran_file', 'uploaded_by'];

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(Transaksi::class);
    }
}