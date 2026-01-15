<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Dokter;

class DokterPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, Dokter $dokter): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Dokter $dokter): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Dokter $dokter): bool
    {
        return $user->isAdmin();
    }
}
