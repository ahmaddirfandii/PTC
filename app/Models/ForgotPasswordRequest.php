<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ForgotPasswordRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'nik',
        'nama_lengkap',
        'nomor_telepon',
        'ktp_file',
        'status',
        'keterangan',
        'user_id',
        'password_terakhir',
        'reset_by',
        'reset_at'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'reset_at' => 'datetime'
    ];

    protected $attributes = [
        'status' => 'pending',
    ];

    protected $appends = ['ktp_url'];

    public function getKtpUrlAttribute()
    {
        if ($this->ktp_file) {
            return asset('storage/' . $this->ktp_file);
        }
        return null;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
