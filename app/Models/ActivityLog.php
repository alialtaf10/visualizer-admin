<?php
// app/Models/ActivityLog.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    use HasFactory;

    protected $table = 'activity_logs';
    
    protected $fillable = [
        'user_id',
        'user_name',
        'user_email',
        'user_role',
        'tenant_id',
        'tenant_name',
        'action',
        'event_type',
        'description',
        'entity_type',
        'entity_id',
        'entity_name',
        'old_values',
        'new_values',
        'changes',
        'ip_address',
        'user_agent',
        'request_method',
        'request_url',
        'metadata',
        'is_critical',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
        'changes' => 'array',
        'metadata' => 'array',
        'is_critical' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the user who performed the action
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the tenant context
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    /**
     * Scope for critical actions only
     */
    public function scopeCritical($query)
    {
        return $query->where('is_critical', true);
    }

    /**
     * Scope for specific event type
     */
    public function scopeEventType($query, $eventType)
    {
        return $query->where('event_type', $eventType);
    }

    /**
     * Scope for specific action
     */
    public function scopeAction($query, $action)
    {
        return $query->where('action', $action);
    }

    /**
     * Scope for specific tenant
     */
    public function scopeForTenant($query, $tenantId)
    {
        return $query->where('tenant_id', $tenantId);
    }

    /**
     * Scope for specific user
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope for date range
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }

    /**
     * Get formatted action with icon
     */
    public function getActionIconAttribute(): string
    {
        return match($this->action) {
            'create' => '➕',
            'update' => '✏️',
            'delete' => '🗑️',
            'login' => '🔐',
            'logout' => '🚪',
            'suspend' => '⛔',
            'activate' => '✅',
            'toggle' => '🔄',
            'import' => '📥',
            'export' => '📤',
            default => '📝',
        };
    }

    /**
     * Get formatted action color
     */
    public function getActionColorAttribute(): string
    {
        return match($this->action) {
            'create' => 'green',
            'update' => 'blue',
            'delete' => 'red',
            'login' => 'indigo',
            'logout' => 'gray',
            'suspend' => 'orange',
            'activate' => 'green',
            default => 'gray',
        };
    }
}