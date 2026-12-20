<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaksi extends Model
{
    protected $table = 'transaksi';

    public const STATUS_DRAFT = 'draft';
    public const STATUS_MENUNGGU = 'menunggu_verifikasi';
    public const STATUS_DISETUJUI = 'disetujui';
    public const STATUS_DITOLAK = 'ditolak';
    public const STATUS_DIBATALKAN = 'dibatalkan';

    protected $fillable = [
        'nomor_transaksi', 'tanggal', 'tipe', 'kategori_id', 'deskripsi', 'nominal',
        'metode_pembayaran', 'status_verifikasi', 'alasan_penolakan',
        'created_by', 'verified_by', 'verified_at', 'koreksi_dari_id',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'nominal' => 'integer',
            'verified_at' => 'datetime',
        ];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriTransaksi::class, 'kategori_id');
    }

    public function pencatat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function bukti(): HasMany
    {
        return $this->hasMany(BuktiTransaksi::class);
    }

    public function riwayat(): HasMany
    {
        return $this->hasMany(RiwayatTransaksi::class)->latest('created_at');
    }

    public function koreksiDari(): BelongsTo
    {
        return $this->belongsTo(self::class, 'koreksi_dari_id');
    }

    /** Hanya Draft atau Ditolak yang boleh diubah pencatatnya (FR-FIN-007). */
    public function isEditable(): bool
    {
        return in_array($this->status_verifikasi, [self::STATUS_DRAFT, self::STATUS_DITOLAK], true);
    }

    public static function generateNomor(string $tipe): string
    {
        $prefix = $tipe === 'pemasukan' ? 'MSK' : 'KLR';
        $tanggal = now()->format('Ymd');

        $terakhir = static::where('nomor_transaksi', 'like', "{$prefix}-{$tanggal}-%")
            ->lockForUpdate()
            ->orderByDesc('id')
            ->value('nomor_transaksi');

        $urutan = $terakhir ? ((int) substr($terakhir, -4)) + 1 : 1;

        return sprintf('%s-%s-%04d', $prefix, $tanggal, $urutan);
    }
}