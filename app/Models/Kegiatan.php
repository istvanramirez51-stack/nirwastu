<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kegiatan extends Model
{
    protected $table = 'kegiatan';

    public const STATUS_DIRENCANAKAN = 'direncanakan';
    public const STATUS_DIPUBLIKASIKAN = 'dipublikasikan';
    public const STATUS_BERLANGSUNG = 'berlangsung';
    public const STATUS_SELESAI = 'selesai';
    public const STATUS_DIBATALKAN = 'dibatalkan';

    protected $fillable = [
        'kode', 'nama', 'kategori_id', 'deskripsi', 'tanggal_mulai', 'tanggal_selesai',
        'waktu_mulai', 'waktu_selesai', 'lokasi', 'penanggung_jawab_id', 'status', 'visibilitas',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
        ];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriKegiatan::class, 'kategori_id');
    }

    public function penanggungJawab(): BelongsTo
    {
        return $this->belongsTo(User::class, 'penanggung_jawab_id');
    }

    public function petugas(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'kegiatan_petugas')->withPivot('peran')->withTimestamps();
    }

    public function dokumentasi(): HasMany
    {
        return $this->hasMany(KegiatanDokumentasi::class);
    }

    /** FR-EVT-008: hanya Dipublikasikan + publik yang boleh tampil ke Jemaat. */
    public function scopeTampilUntukJemaat(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_DIPUBLIKASIKAN)->where('visibilitas', 'publik');
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        return $query->where(fn ($q) => $q->where('nama', 'like', "%{$term}%")->orWhere('kode', 'like', "%{$term}%"));
    }

    public static function generateKode(): string
    {
        $tanggal = now()->format('Ymd');
        $terakhir = static::where('kode', 'like', "KGT-{$tanggal}-%")->lockForUpdate()->orderByDesc('id')->value('kode');
        $urutan = $terakhir ? ((int) substr($terakhir, -4)) + 1 : 1;

        return sprintf('KGT-%s-%04d', $tanggal, $urutan);
    }
}