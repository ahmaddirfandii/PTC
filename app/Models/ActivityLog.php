<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $fillable = [
        'causer_id',
        'causer_role',
        'event',
        'subject_type',
        'subject_id',
        'properties',
    ];
    protected $casts = [
        'properties' => 'array',
    ];
    public function causer()
    {
        return $this->belongsTo(User::class, 'causer_id');
    }
}
