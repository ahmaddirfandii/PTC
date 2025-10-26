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
        // Only HRD can access the lowongan management
        return $user->hasRole('hrd');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, InformasiLowongan $lowongan): bool
    {
        // HRD users can only view their own lowongan (hrd_id)
        if ($user->hasRole('hrd')) {
            return $user->hrdData && $user->hrdData->id === $lowongan->hrd_id;
        }
        
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Only HRD can create lowongan
        return $user->hasRole('hrd');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, InformasiLowongan $lowongan): bool
    {
        // HRD users can only update their own lowongan
        if ($user->hasRole('hrd')) {
            return $user->hrdData && $user->hrdData->id === $lowongan->hrd_id;
        }
        
        // Admin/super_admin can update any lowongan
        // For HRD submissions, they can only update status and keterangan fields
        // This is handled in the Filament EditInformasiLowongan page
        if ($user->hasRole('admin') || $user->hasRole('super_admin')) {
            // Admin can only edit their own lowongan (admin_id) or approve/reject HRD lowongan (hrd_id)
            return $user->id === $lowongan->admin_id || !empty($lowongan->hrd_id);
        }
        
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, InformasiLowongan $lowongan): bool
    {
        // HRD users can only delete their own lowongan
        if ($user->hasRole('hrd')) {
            return $user->hrdData && $user->hrdData->id === $lowongan->hrd_id;
        }
        
        // Admin/super_admin can delete any lowongan
        if ($user->hasRole('admin') || $user->hasRole('super_admin')) {
            // Admin can only delete their own lowongan (admin_id) or HRD lowongan (hrd_id)
            return $user->id === $lowongan->admin_id || !empty($lowongan->hrd_id);
        }
        
        return false;
    }
}
