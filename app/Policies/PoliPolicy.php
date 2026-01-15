<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Poli;

class PoliPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, Poli $poli): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Poli $poli): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Poli $poli): bool
    {
        return $user->isAdmin();
    }
}
