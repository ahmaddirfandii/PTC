<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InformasiLowongan extends Model
{
    protected static function boot()
    {
        parent::boot();
        static::created(function ($model) {
            \App\Models\ActivityLog::create([
                'causer_id' => auth()->id(),
                'causer_role' => optional(auth()->user())->role,
                'event' => 'created',
                'subject_type' => 'InformasiLowongan',
                'subject_id' => $model->id,
                'properties' => json_encode($model->getAttributes()),
            ]);
        });
        static::updated(function ($model) {
            \App\Models\ActivityLog::create([
                'causer_id' => auth()->id(),
                'causer_role' => optional(auth()->user())->role,
                'event' => 'updated',
                'subject_type' => 'InformasiLowongan',
                'subject_id' => $model->id,
                'properties' => json_encode($model->getChanges()),
            ]);
        });
        static::deleted(function ($model) {
            \App\Models\ActivityLog::create([
                'causer_id' => auth()->id(),
                'causer_role' => optional(auth()->user())->role,
                'event' => 'deleted',
                'subject_type' => 'InformasiLowongan',
                'subject_id' => $model->id,
                'properties' => json_encode($model->getAttributes()),
            ]);
        });
    }
    use HasFactory;

    protected $table = 'informasi_lowongan';
    
    /**
     * Get the lamaran for the lowongan.
     */
    public function lamaran()
    {
        return $this->hasMany(LamaranLowongan::class, 'lowongan_id');
    }
    
    /**
     * Check if the authenticated user has applied to this job
     */
    public function hasUserApplied($userId = null)
    {
        if (!$userId && auth()->check()) {
            $userId = auth()->id();
        }
        
        if (!$userId) return false;
        
        return $this->lamaran()->where('user_id', $userId)->exists();
    }

    protected $fillable = [
        'judul',
        'tanggal',
        'deskripsi',
        'admin_id',
        'hrd_id', // ID HRD yang membuat lowongan
        'jenis_lowongan', // 'dalam_negeri' atau 'luar_negeri'
        'perusahaan',
        'lokasi',
        'posisi',
        'gaji',
        'kualifikasi',
        'jenis_pekerjaan', // 'penuh_waktu', 'paruh_waktu', 'magang', 'kontrak', 'freelance'
        'batas_pendaftaran',
        'link_pendaftaran',
        'kontak',
        'poster',
        'status', // 'aktif' atau 'ditutup'
        'keterangan', // 'Diterima' atau 'Ditolak'
        'rejection_reason', // Alasan penolakan lowongan oleh admin
    ];

    protected $casts = [
        'tanggal' => 'date',
        'batas_pendaftaran' => 'date',
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }
    
    public function hrd()
    {
        return $this->belongsTo(Hrd::class);
    }
}