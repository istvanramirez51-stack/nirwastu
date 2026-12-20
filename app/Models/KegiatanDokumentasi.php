<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KegiatanDokumentasi extends Model
{
    protected $table = 'kegiatan_dokumentasi';

    protected $fillable = ['kegiatan_id', 'nama_file', 'path_file', 'mime_type', 'ukuran_file', 'uploaded_by'];

    public function kegiatan(): BelongsTo
    {
        return $this->belongsTo(Kegiatan::class);
    }
}