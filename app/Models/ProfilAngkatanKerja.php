<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfilAngkatanKerja extends Model
{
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