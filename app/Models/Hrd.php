<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Hrd extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'hrd';

    protected $fillable = [
        'user_id',
        'nib',
        'nama_perusahaan',
        'no_kontak_hrd',
        'alamat_domisili',
        'bidang_usaha',
        'bentuk_badan_usaha',
    ];

    protected static function boot()
    {
        parent::boot();

        static::created(function ($model) {
            \App\Models\ActivityLog::create([
                'causer_id' => auth()->id(),
                'causer_role' => optional(auth()->user())->role,
                'event' => 'created',
                'subject_type' => 'Hrd',
                'subject_id' => $model->id,
                'properties' => json_encode($model->getAttributes()),
            ]);
        });

        static::updated(function ($model) {
            \App\Models\ActivityLog::create([
                'causer_id' => auth()->id(),
                'causer_role' => optional(auth()->user())->role,
                'event' => 'updated',
                'subject_type' => 'Hrd',
                'subject_id' => $model->id,
                'properties' => json_encode($model->getChanges()),
            ]);
        });

        static::deleted(function ($model) {
            \App\Models\ActivityLog::create([
                'causer_id' => auth()->id(),
                'causer_role' => optional(auth()->user())->role,
                'event' => 'deleted',
                'subject_type' => 'Hrd',
                'subject_id' => $model->id,
                'properties' => json_encode($model->getAttributes()),
            ]);
        });
    }

    /**
     * Get the user that owns the HRD profile
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get all lowongan created by this HRD
     */
    public function informasiLowongans()
    {
        return $this->hasMany(InformasiLowongan::class, 'hrd_id');
    }
}
