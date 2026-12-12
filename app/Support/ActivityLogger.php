<?php

namespace App\Support;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ActivityLogger
{
    /**
     * Record a system activity log entry for auditing.
     */
    public static function log(string $action, string $description, ?User $user = null): ActivityLog
    {
        $actor = $user ?? Auth::user();

        return ActivityLog::create([
            'user_id' => $actor?->id,
            'action' => $action,
            'description' => $description,
        ]);
    }
}
