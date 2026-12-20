<?php

namespace App\Policies;

use App\Models\Arsip;
use App\Models\User;

class ArsipPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('archives.view');
    }

    public function view(User $user, Arsip $arsip): bool
    {
        if (! $user->can('archives.view')) {
            return false;
        }

        if ($arsip->tingkat_akses === 'terbatas') {
            return $user->hasRole('Administrator') || $user->id === $arsip->uploaded_by;
        }

        return true;
    }

    public function upload(User $user): bool
    {
        return $user->can('archives.upload');
    }

    public function update(User $user, Arsip $arsip): bool
    {
        return $user->can('archives.upload') && ($user->hasRole('Administrator') || $user->id === $arsip->uploaded_by);
    }

    public function archive(User $user, Arsip $arsip): bool
    {
        return $user->can('archives.delete');
    }

    /** Hapus permanen: menunggu kebijakan retensi (Bagian 14 #8); sementara dibatasi Administrator. */
    public function forceDelete(User $user): bool
    {
        return $user->hasRole('Administrator');
    }
}