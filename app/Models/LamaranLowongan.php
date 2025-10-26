<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Request;

class LamaranLowongan extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'lamaran_lowongan';

    protected $fillable = [
        'user_id',
        'lowongan_id',
        'nik',
        'nama_lengkap',
        'email',
        'telepon',
        'alamat',
        'jenis_kelamin',
        'tanggal_lahir',
        'pendidikan_terakhir',
        'pengalaman_kerja',
        'cv_path',
        'keterangan',
        'status',
        'approval_status',
        'rejection_reason',
        'external_url',
        'applied_at',
        'viewed_at',
        'clicked_at',
        'approved_at',
        'rejected_at',
        'ip_address',
        'user_agent'
    ];

    protected $dates = [
        'applied_at',
        'viewed_at',
        'clicked_at',
        'approved_at',
        'rejected_at',
        'created_at',
        'updated_at'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function lowongan()
    {
        return $this->belongsTo(InformasiLowongan::class, 'lowongan_id');
    }

    /**
     * Track when the application is viewed
     */
    public function trackView()
    {
        if (!$this->viewed_at) {
            $this->update([
                'viewed_at' => now(),
                'ip_address' => Request::ip(),
                'user_agent' => Request::userAgent()
            ]);
        }
    }

    /**
     * Track when the external URL is clicked
     */
    public function trackClick()
    {
        if (!$this->clicked_at) {
            $this->update([
                'clicked_at' => now(),
                'status' => 'clicked',
                'ip_address' => Request::ip(),
                'user_agent' => Request::userAgent()
            ]);
        }
    }
}
