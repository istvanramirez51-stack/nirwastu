<?php

namespace App\Policies;

use App\Models\Jemaat;
use App\Models\User;

class JemaatPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('members.view');
    }

    public function view(User $user, Jemaat $jemaat): bool
    {
        return $user->can('members.view') || $user->jemaat?->is($jemaat);
    }

    public function create(User $user): bool
    {
        return $user->can('members.create');
    }

    public function update(User $user, Jemaat $jemaat): bool
    {
        return $user->can('members.update');
    }

    public function delete(User $user, Jemaat $jemaat): bool
    {
        return $user->can('members.delete');
    }

    public function export(User $user): bool
    {
        return $user->can('members.export');
    }
}