<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class InformasiLowongan extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $table = 'informasi_lowongan';

    protected $fillable = [
        'judul',
        'tanggal',
        'deskripsi',
        'admin_id',
        'jenis_lowongan', // 'dalam_negeri' atau 'luar_negeri'
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }
}