<?php

namespace App\Policies;

use App\Models\Kegiatan;
use App\Models\User;

class KegiatanPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('events.view') || $user->hasRole('Jemaat');
    }

    public function view(User $user, Kegiatan $kegiatan): bool
    {
        if ($user->can('events.view')) {
            return true;
        }

        // Jemaat hanya boleh melihat kegiatan yang dipublikasikan dan publik (FR-EVT-008).
        return $kegiatan->status === Kegiatan::STATUS_DIPUBLIKASIKAN && $kegiatan->visibilitas === 'publik';
    }

    public function manage(User $user): bool
    {
        return $user->can('events.manage');
    }

    public function uploadDokumentasi(User $user, Kegiatan $kegiatan): bool
    {
        return $user->can('events.manage')
            && in_array($kegiatan->status, [Kegiatan::STATUS_BERLANGSUNG, Kegiatan::STATUS_SELESAI], true);
    }
}