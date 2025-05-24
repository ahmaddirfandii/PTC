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

    protected $fillable = [
        'judul',
        'tanggal',
        'deskripsi',
        'admin_id',
        'user_id', // ID pengguna AKB yang membuat lowongan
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
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}