<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfilAngkatanKerja extends Model
{
    protected static function boot()
    {
        parent::boot();
        static::created(function ($model) {
            \App\Models\ActivityLog::create([
                'causer_id' => auth()->id(),
                'causer_role' => optional(auth()->user())->role,
                'event' => 'created',
                'subject_type' => 'ProfilAngkatanKerja',
                'subject_id' => $model->id,
                'properties' => json_encode($model->getAttributes()),
            ]);
        });
        static::updated(function ($model) {
            \App\Models\ActivityLog::create([
                'causer_id' => auth()->id(),
                'causer_role' => optional(auth()->user())->role,
                'event' => 'updated',
                'subject_type' => 'ProfilAngkatanKerja',
                'subject_id' => $model->id,
                'properties' => json_encode($model->getChanges()),
            ]);
        });
        static::deleted(function ($model) {
            \App\Models\ActivityLog::create([
                'causer_id' => auth()->id(),
                'causer_role' => optional(auth()->user())->role,
                'event' => 'deleted',
                'subject_type' => 'ProfilAngkatanKerja',
                'subject_id' => $model->id,
                'properties' => json_encode($model->getAttributes()),
            ]);
        });
    }
    use HasFactory;

    protected $table = 'profil_angkatan_kerja';

    protected $fillable = [
        'user_id',
        'status_pekerjaan',
        'profesi_lain',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
} 