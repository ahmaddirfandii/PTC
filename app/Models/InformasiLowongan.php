<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InformasiLowongan extends Model
{
    use HasFactory;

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