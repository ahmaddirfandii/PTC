<?php

namespace App\Policies;

use App\Models\InformasiLowongan;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class LowonganPolicy
{
    public function viewAny(User $user)
    {
        return $user->hasRole('user');
    }

    public function view(User $user, InformasiLowongan $lowongan)
    {
        return $user->id === $lowongan->user_id;
    }

    public function create(User $user)
    {
        return $user->hasRole('user');
    }

    public function update(User $user, InformasiLowongan $lowongan)
    {
        return $user->id === $lowongan->user_id;
    }

    public function delete(User $user, InformasiLowongan $lowongan)
    {
        return $user->id === $lowongan->user_id;
    }
}
