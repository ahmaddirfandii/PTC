<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kuesioner extends Model
{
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
