<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class RiwayatTransaksi extends Model
{
    public $timestamps = false;

    protected $table = 'riwayat_transaksi';

    protected $fillable = ['transaksi_id', 'user_id', 'tindakan', 'alasan', 'data_sebelumnya', 'data_sesudahnya'];

    protected function casts(): array
    {
        return [
            'data_sebelumnya' => 'array',
            'data_sesudahnya' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function catat(int $transaksiId, string $tindakan, ?string $alasan = null, ?array $before = null, ?array $after = null): void
    {
        static::create([
            'transaksi_id' => $transaksiId,
            'user_id' => Auth::id(),
            'tindakan' => $tindakan,
            'alasan' => $alasan,
            'data_sebelumnya' => $before,
            'data_sesudahnya' => $after,
            'created_at' => now(),
        ]);
    }
}