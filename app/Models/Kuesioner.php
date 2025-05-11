<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kuesioner extends Model
{
    protected static function boot()
    {
        parent::boot();
        static::created(function ($kuesioner) {
            \App\Models\ActivityLog::create([
                'causer_id' => auth()->id(),
                'causer_role' => optional(auth()->user())->role,
                'event' => 'created',
                'subject_type' => 'Kuesioner',
                'subject_id' => $kuesioner->id,
                'properties' => json_encode($kuesioner->getAttributes()),
            ]);
        });
        static::updated(function ($kuesioner) {
            \App\Models\ActivityLog::create([
                'causer_id' => auth()->id(),
                'causer_role' => optional(auth()->user())->role,
                'event' => 'updated',
                'subject_type' => 'Kuesioner',
                'subject_id' => $kuesioner->id,
                'properties' => json_encode($kuesioner->getChanges()),
            ]);
        });
        static::deleted(function ($kuesioner) {
            \App\Models\ActivityLog::create([
                'causer_id' => auth()->id(),
                'causer_role' => optional(auth()->user())->role,
                'event' => 'deleted',
                'subject_type' => 'Kuesioner',
                'subject_id' => $kuesioner->id,
                'properties' => json_encode($kuesioner->getAttributes()),
            ]);
        });
    }
    protected $fillable = [
        'user_id',
        'kk',
        'latar_belakang_pendidikan',
        'pengalaman_kerja',
        'keterampilan_saat_ini',
        'keterampilan_diharapkan',
        'minat_luar_negeri',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
