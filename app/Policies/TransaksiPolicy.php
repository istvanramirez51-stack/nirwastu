<?php

namespace App\Policies;

use App\Models\Transaksi;
use App\Models\User;

class TransaksiPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('finance.view');
    }

    public function view(User $user, Transaksi $transaksi): bool
    {
        return $user->can('finance.view');
    }

    public function create(User $user): bool
    {
        return $user->can('finance.create');
    }

    public function update(User $user, Transaksi $transaksi): bool
    {
        return $user->can('finance.update') && $transaksi->isEditable();
    }

    public function verify(User $user, Transaksi $transaksi): bool
    {
        return $user->can('finance.verify') && $transaksi->status_verifikasi === Transaksi::STATUS_MENUNGGU;
    }

    public function cancel(User $user, Transaksi $transaksi): bool
    {
        return $user->can('finance.verify') && $transaksi->status_verifikasi === Transaksi::STATUS_DISETUJUI;
    }

    public function report(User $user): bool
    {
        return $user->can('finance.report');
    }
}