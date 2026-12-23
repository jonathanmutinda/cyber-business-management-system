<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    // Audit records are immutable; there is no updated_at column.
    public const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'role',
        'action',
        'description',
        'subject_type',
        'subject_id',
        'reference',
        'properties',
        'ip_address',
        'user_agent',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'properties' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Display the role using the application's actual role names.
     */
    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            'admin' => 'Admin',
            'customer_representative' => 'Customer Representative',
            default => 'System',
        };
    }
}
