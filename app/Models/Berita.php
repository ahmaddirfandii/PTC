<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Berita extends Model
{
    protected static function boot()
    {
        parent::boot();
        static::created(function ($berita) {
            \App\Models\ActivityLog::create([
                'causer_id' => auth()->id(),
                'causer_role' => optional(auth()->user())->role,
                'event' => 'created',
                'subject_type' => 'Berita',
                'subject_id' => $berita->id,
                'properties' => json_encode($berita->getAttributes()),
            ]);
        });
        static::updated(function ($berita) {
            \App\Models\ActivityLog::create([
                'causer_id' => auth()->id(),
                'causer_role' => optional(auth()->user())->role,
                'event' => 'updated',
                'subject_type' => 'Berita',
                'subject_id' => $berita->id,
                'properties' => json_encode($berita->getChanges()),
            ]);
        });
        static::deleted(function ($berita) {
            \App\Models\ActivityLog::create([
                'causer_id' => auth()->id(),
                'causer_role' => optional(auth()->user())->role,
                'event' => 'deleted',
                'subject_type' => 'Berita',
                'subject_id' => $berita->id,
                'properties' => json_encode($berita->getAttributes()),
            ]);
        });
    }
    use HasFactory;

    protected $fillable = [
        'judul',
        'deskripsi',
        'tanggal',
        'penulis',
        'admin_id',
        'gambar',
        'gambar_path',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    public function getCleanDescriptionAttribute()
    {
        // Hapus semua tag HTML kecuali yang diperbolehkan
        $allowedTags = '<b><i><u><strong><em><br><p><a><img><ul><ol><li>';
        $clean = strip_tags($this->deskripsi, $allowedTags);
        
        // Hapus spasi berlebih
        $clean = preg_replace('/\s+/', ' ', $clean);
        
        // Hapus karakter aneh
        $clean = preg_replace('/[^\x{0020}-\x{007E}\x{00A0}-\x{00FF}]/u', '', $clean);
        
        // Hapus tag kosong
        $clean = preg_replace('/<([a-z][a-z0-9]*)\s*[^>]*?\/>/i', '', $clean);
        
        return $clean;
    }


} 