<?php

namespace App\Policies;

use App\Models\Permintaan;
use App\Models\User;

class PermintaanPolicy
{
    public function view(User $user, Permintaan $permintaan): bool
    {
        return $user->isAdmin() || $permintaan->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isPemohon();
    }

    public function decide(User $user, Permintaan $permintaan): bool
    {
        return $user->isAdmin() && $permintaan->status === Permintaan::STATUS_MENUNGGU;
    }

    public function cancel(User $user, Permintaan $permintaan): bool
    {
        return $user->isPemohon()
            && $permintaan->user_id === $user->id
            && $permintaan->status === Permintaan::STATUS_MENUNGGU;
    }
}
