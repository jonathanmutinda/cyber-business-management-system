<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AuditLogService
{
    public static function record(
        string $action,
        string $description,
        ?Model $subject = null,
        ?string $reference = null,
        array $properties = [],
        ?int $userId = null,
        ?string $role = null
    ): AuditLog {
        $user = Auth::user();

        $request = app()->runningInConsole()
            ? null
            : request();

        return AuditLog::create([
            'user_id' => $userId ?? $user?->id,
            'role' => $role ?? $user?->role ?? 'system',
            'action' => $action,
            'description' => $description,
            'subject_type' => $subject ? class_basename($subject) : null,
            'subject_id' => $subject?->getKey(),
            'reference' => $reference,
            'properties' => $properties ?: null,
            'ip_address' => $request?->ip(),
            'user_agent' => $request?->userAgent(),
            'created_at' => now(),
        ]);
    }
}
