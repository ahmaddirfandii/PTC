<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Pengaduan;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nik',
        'name',
        'email',
        'no_telepon',
        'tempat_lahir',
        'tanggal_lahir',
        'domisili_kecamatan',
        'domisili_kelurahan',
        'alamat',
        'profesi',
        'kategori_kerja',
        'status_profesi_lain',
        'profesi_lain',
        'password',
        'role',
        'bidang'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get all of the pengaduan for the User
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function pengaduan()
    {
        return $this->hasMany(Pengaduan::class);
    }
    
    
    /**
     * Get the user's profile.
     */
    public function profile()
    {
        return $this->hasOne(\App\Models\ProfilAngkatanKerja::class, 'user_id');
    }
    
    /**
     * Get the user's education history.
     */
    public function pendidikans()
    {
        return $this->hasMany(\App\Models\Pendidikan::class, 'user_id');
    }
    
    /**
     * Get all of the informasi lowongan for the User
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    /**
     * Get informasi lowongan for this user based on their role
     * For HRD users, returns lowongan based on hrd_id
     * For regular users, returns an empty collection as they don't have lowongan
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getLowongansAttribute()
    {
        if ($this->role === 'hrd' && $this->hrdData) {
            return InformasiLowongan::where('hrd_id', $this->hrdData->id)->get();
        }
        
        // Return empty collection for non-HRD users since they don't have lowongan
        return collect(new InformasiLowongan);
    }

    /**
     * Get the user's role with a default value.
     */
    public function getRoleAttribute($value)
    {
        if (empty($value)) {
            return 'user';
        }
        
        return $value;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected $casts = [
        'tanggal_lahir' => 'date',
        'password' => 'hashed',
        'status_profesi_lain' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::created(function ($user) {
            // Assign default 'user' role to new registrations (only if role is 'user')
            if ($user->role === 'user' && method_exists($user, 'assignRole')) {
                try {
                    $user->assignRole('user');
                } catch (\Exception $e) {
                    // Role might not exist yet, skip
                }
            }
            
            // Only log activity if there's an authenticated user (skip during registration)
            if (auth()->check()) {
                \App\Models\ActivityLog::create([
                    'causer_id' => auth()->id(),
                    'causer_role' => optional(auth()->user())->role,
                    'event' => 'created',
                    'subject_type' => 'User',
                    'subject_id' => $user->id,
                    'properties' => json_encode($user->getAttributes()),
                ]);
            }
        });
        static::updated(function ($user) {
            // Only log activity if there's an authenticated user
            if (auth()->check()) {
                \App\Models\ActivityLog::create([
                    'causer_id' => auth()->id(),
                    'causer_role' => optional(auth()->user())->role,
                    'event' => 'updated',
                    'subject_type' => 'User',
                    'subject_id' => $user->id,
                    'properties' => json_encode($user->getChanges()),
                ]);
            }
        });
        static::deleted(function ($user) {
            // Only log activity if there's an authenticated user
            if (auth()->check()) {
                \App\Models\ActivityLog::create([
                    'causer_id' => auth()->id(),
                    'causer_role' => optional(auth()->user())->role,
                    'event' => 'deleted',
                    'subject_type' => 'User',
                    'subject_id' => $user->id,
                    'properties' => json_encode($user->getAttributes()),
                ]);
            }
        });

        static::saving(function ($user) {
            if (in_array($user->role, ['super_admin', 'admin']) && empty($user->email)) {
                throw new \Exception('Email is required for Super Admin and Admin roles.');
            }
        });
    }

    public function calculateAge()
    {
        return now()->diffInYears($this->tanggal_lahir);
    }

    public function isUsiaKerja()
    {
        $age = $this->calculateAge();
        return $age >= 15 && $age <= 64;
    }

    public function isAngkatanKerja()
    {
        return $this->isUsiaKerja() && 
               !in_array($this->profesi, ['IRT', 'Mahasiswa', 'Siswa']);
    }

    public function profilAngkatanKerja()
    {
        return $this->hasOne(ProfilAngkatanKerja::class);
    }

    public function superAdminData()
    {
        return $this->hasOne(SuperAdmin::class);
    }

    public function adminData()
    {
        return $this->hasOne(Admin::class);
    }

    public function hrdData()
    {
        return $this->hasOne(Hrd::class);
    }

    // Add relationships from SuperAdmin and Admin models
    public function admins()
    {
        return $this->hasMany(User::class, 'role', 'admin');
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function beritas()
    {
        return $this->hasMany(Berita::class);
    }

    public function informasiLowongan()
    {
        return $this->hasMany(InformasiLowongan::class);
    }

    public function kuesioner()
    {
        return $this->hasOne(Kuesioner::class);
    }

    // Scope untuk mendapatkan data berdasarkan kategori kerja
    public function scopeByKategoriKerja($query, $kategori)
    {
        return $query->where('kategori_kerja', $kategori);
    }

    // Scope untuk mendapatkan data dalam usia kerja (15-64 tahun)
    public function scopeUsiaKerja($query)
    {
        return $query->whereRaw('TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) >= 15')
                     ->whereRaw('TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) <= 64');
    }

    public static function getStatistikPerWilayah()
    {
        return app(UserStatisticsService::class)->getPerWilayah();
    }

    public static function getStatistikKeseluruhan()
    {
        return app(UserStatisticsService::class)->getKeseluruhan();
    }

    public function logout()
    {
        auth()->logout();
        return redirect('/');
    }
}
