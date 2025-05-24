<?php

namespace App\Policies;

use App\Models\InformasiLowongan;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class LowonganPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // Only AKB users can access the lowongan management
        return $user->hasRole('user');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, InformasiLowongan $lowongan): bool
    {
        // AKB users can only view their own lowongan
        // Using user_id as that's the field used for AKB users
        return $user->id === $lowongan->user_id && $user->hasRole('user');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Only AKB users can create lowongan
        return $user->hasRole('user');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, InformasiLowongan $lowongan): bool
    {
        // AKB users can only update their own lowongan
        if ($user->hasRole('user')) {
            return $user->id === $lowongan->user_id;
        }
        
        // Admin/super_admin can update any lowongan
        // For AKB user submissions, they can only update status and keterangan fields
        // This is handled in the Filament EditInformasiLowongan page
        if ($user->hasRole('admin') || $user->hasRole('super_admin')) {
            // Admin can only edit their own lowongan (admin_id) or approve/reject AKB user lowongan (user_id)
            return $user->id === $lowongan->admin_id || !empty($lowongan->user_id);
        }
        
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, InformasiLowongan $lowongan): bool
    {
        // AKB users can only delete their own lowongan
        if ($user->hasRole('user')) {
            return $user->id === $lowongan->user_id;
        }
        
        // Admin/super_admin can delete any lowongan
        if ($user->hasRole('admin') || $user->hasRole('super_admin')) {
            // Admin can only delete their own lowongan (admin_id) or AKB user lowongan (user_id)
            return $user->id === $lowongan->admin_id || !empty($lowongan->user_id);
        }
        
        return false;
    }
}
