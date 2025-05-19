<?php

namespace App\Observers;

use App\Models\ActivityLog;
use App\Models\Pengaduan;
use Illuminate\Support\Facades\Auth;

class PengaduanObserver
{
    /**
     * Handle the Pengaduan "created" event.
     */
    public function created(Pengaduan $pengaduan): void
    {
        $this->logActivity($pengaduan, 'created');
    }

    /**
     * Handle the Pengaduan "updated" event.
     */
    public function updated(Pengaduan $pengaduan): void
    {
        $this->logActivity($pengaduan, 'updated');
    }

    /**
     * Handle the Pengaduan "deleted" event.
     */
    public function deleted(Pengaduan $pengaduan): void
    {
        $this->logActivity($pengaduan, 'deleted');
    }

    /**
     * Log activity for Pengaduan model.
     */
    private function logActivity(Pengaduan $pengaduan, string $event): void
    {
        $user = Auth::user();
        
        ActivityLog::create([
            'causer_id' => $user ? $user->id : null,
            'causer_role' => $user ? $user->role : 'system',
            'event' => $event,
            'subject_type' => 'pengaduan',
            'subject_id' => $pengaduan->id,
            'properties' => $this->getChangedData($pengaduan, $event),
        ]);
    }

    /**
     * Get the changed data for logging.
     */
    private function getChangedData(Pengaduan $pengaduan, string $event): array
    {
        $changes = [];
        
        if ($event === 'updated') {
            $changes = [
                'old' => array_intersect_key($pengaduan->getOriginal(), array_flip([
                    'judul', 'status', 'tanggapan', 'ditutup_pada'
                ])),
                'new' => $pengaduan->only(['judul', 'status', 'tanggapan', 'ditutup_pada'])
            ];
        } else {
            $changes = $pengaduan->toArray();
        }

        return $changes;
    }
}
