<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Arsip extends Model
{
    use SoftDeletes;

    protected $table = 'arsip';

    protected $fillable = [
        'nomor_arsip', 'nama_dokumen', 'kategori_id', 'deskripsi', 'tanggal_dokumen',
        'nama_file', 'path_file', 'mime_type', 'ukuran_file', 'tingkat_akses', 'uploaded_by',
    ];

    protected function casts(): array
    {
        return ['tanggal_dokumen' => 'date'];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriArsip::class, 'kategori_id');
    }

    public function pengunggah(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        return $query->where(fn ($q) => $q->where('nama_dokumen', 'like', "%{$term}%")
            ->orWhere('nomor_arsip', 'like', "%{$term}%"));
    }

    public function isPreviewable(): bool
    {
        return $this->mime_type === 'application/pdf' || str_starts_with($this->mime_type, 'image/');
    }

    public static function generateNomor(): string
    {
        $tanggal = now()->format('Ymd');
        $terakhir = static::withTrashed()->where('nomor_arsip', 'like', "ARS-{$tanggal}-%")
            ->lockForUpdate()->orderByDesc('id')->value('nomor_arsip');
        $urutan = $terakhir ? ((int) substr($terakhir, -4)) + 1 : 1;

        return sprintf('ARS-%s-%04d', $tanggal, $urutan);
    }
}