<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ActivityLogService
{
    public static function log($event, Model $subject, array $properties = [])
    {
        $user = Auth::user();
        
        return ActivityLog::create([
            'causer_id' => $user ? $user->id : null,
            'causer_role' => $user ? $user->role : 'system',
            'event' => $event,
            'subject_type' => get_class($subject),
            'subject_id' => $subject->id,
            'properties' => $properties,
        ]);
    }
    
    public static function logCustom($event, $subjectType, $subjectId = null, array $properties = [])
    {
        $user = Auth::user();
        
        return ActivityLog::create([
            'causer_id' => $user ? $user->id : null,
            'causer_role' => $user ? $user->role : 'system',
            'event' => $event,
            'subject_type' => $subjectType,
            'subject_id' => $subjectId,
            'properties' => $properties,
        ]);
    }
}
