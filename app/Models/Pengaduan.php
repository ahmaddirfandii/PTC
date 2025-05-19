<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'pengaduan';

    protected $fillable = [
        'user_id',
        'judul',
        'deskripsi',
        'nama_pelapor',
        'nik',
        'kecamatan',
        'kelurahan',
        'no_telepon',
        'lampiran_path',
        'status',
        'tanggapan',
        'ditutup_pada',
    ];

    protected $casts = [
        'ditutup_pada' => 'datetime',
    ];

    /**
     * Get the user that owns the pengaduan.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
