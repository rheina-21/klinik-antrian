<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Antrian;

class AntrianPolicy
{
    public function viewAny(User $user): bool
    {
        return true; // User dan admin bisa lihat antrian
    }

    public function view(User $user, Antrian $antrian): bool
    {
        // User hanya bisa lihat antrian miliknya sendiri, admin bisa lihat semua
        return $user->isAdmin() || $antrian->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->role === 'user';
    }

    public function update(User $user, Antrian $antrian): bool
    {
        // Admin bisa update status, user hanya bisa cancel antrian miliknya yang masih WAITING
        if ($user->isAdmin()) {
            return true;
        }
        
        return $antrian->user_id === $user->id && 
               $antrian->status === 'WAITING';
    }

    public function delete(User $user, Antrian $antrian): bool
    {
        return $user->isAdmin();
    }

    public function cancel(User $user, Antrian $antrian): bool
    {
        return $antrian->user_id === $user->id && 
               $antrian->status === 'WAITING';
    }
}
