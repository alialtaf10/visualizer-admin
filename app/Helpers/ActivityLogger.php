<?php
// app/Helpers/ActivityLogger.php
namespace App\Helpers;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Request;

class ActivityLogger
{
    /**
     * Log a custom activity
     */
    public static function log(
        string $action,
        string $eventType,
        ?string $description = null,
        ?string $entityType = null,
        ?int $entityId = null,
        ?string $entityName = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?array $metadata = null,
        bool $isCritical = false
    ): ActivityLog {
        $user = auth()->user();
        
        return ActivityLog::create([
            'user_id' => $user?->id,
            'user_name' => $user?->name,
            'user_email' => $user?->email,
            'user_role' => $user?->role?->name,
            'tenant_id' => $user?->tenant_id,
            'tenant_name' => $user?->tenant?->name,
            'action' => $action,
            'event_type' => $eventType,
            'description' => $description,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'entity_name' => $entityName,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'changes' => $newValues ? array_diff_assoc($newValues, $oldValues ?? []) : null,
            'metadata' => $metadata,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
            'request_method' => Request::method(),
            'request_url' => Request::fullUrl(),
            'is_critical' => $isCritical,
        ]);
    }

    /**
     * Log authentication events
     */
    public static function auth(string $action, ?string $email = null, bool $success = true)
    {
        return self::log(
            action: $action,
            eventType: 'auth',
            description: $success 
                ? "User {$action} successfully: {$email}" 
                : "Failed {$action} attempt for: {$email}",
            metadata: ['success' => $success, 'email' => $email],
            isCritical: $action === 'login' && !$success
        );
    }

    /**
     * Log tenant management events
     */
    public static function tenant(string $action, $tenant, ?array $changes = null)
    {
        return self::log(
            action: $action,
            eventType: 'tenant',
            description: ucfirst($action) . " tenant: {$tenant->name}",
            entityType: get_class($tenant),
            entityId: $tenant->id,
            entityName: $tenant->name,
            oldValues: $changes['old'] ?? null,
            newValues: $changes['new'] ?? null,
            isCritical: in_array($action, ['suspend', 'delete'])
        );
    }

    /**
     * Log module toggle events
     */
    public static function moduleToggle($tenant, $module, bool $enabled)
    {
        return self::log(
            action: 'toggle',
            eventType: 'module',
            description: ($enabled ? "Enabled" : "Disabled") . " module: {$module->name} for tenant: {$tenant->name}",
            entityType: get_class($module),
            entityId: $module->id,
            entityName: $module->name,
            metadata: ['tenant_id' => $tenant->id, 'tenant_name' => $tenant->name, 'enabled' => $enabled],
            isCritical: false
        );
    }

    /**
     * Log user management events
     */
    public static function user(string $action, $user, ?array $changes = null)
    {
        return self::log(
            action: $action,
            eventType: 'user',
            description: ucfirst($action) . " user: {$user->name} ({$user->email})",
            entityType: get_class($user),
            entityId: $user->id,
            entityName: $user->name,
            oldValues: $changes['old'] ?? null,
            newValues: $changes['new'] ?? null,
            isCritical: $action === 'delete'
        );
    }

    /**
     * Log plan changes
     */
    public static function planChange($tenant, $oldPlan, $newPlan)
    {
        return self::log(
            action: 'change_plan',
            eventType: 'subscription',
            description: "Changed plan from {$oldPlan->name} to {$newPlan->name} for tenant: {$tenant->name}",
            entityType: get_class($tenant),
            entityId: $tenant->id,
            entityName: $tenant->name,
            oldValues: ['plan_id' => $oldPlan->id, 'plan_name' => $oldPlan->name],
            newValues: ['plan_id' => $newPlan->id, 'plan_name' => $newPlan->name],
            metadata: ['old_plan' => $oldPlan->name, 'new_plan' => $newPlan->name],
            isCritical: true
        );
    }

    /**
     * Log draft events
     */
    public static function draft(string $action, $draft)
    {
        return self::log(
            action: $action,
            eventType: 'draft',
            description: ucfirst($action) . " draft for customer: {$draft->customer_name}",
            entityType: get_class($draft),
            entityId: $draft->id,
            entityName: $draft->customer_name,
            metadata: ['project_ref' => $draft->project_ref, 'is_ordered' => $draft->is_ordered]
        );
    }

    /**
     * Log bulk operations
     */
    public static function bulkOperation(string $operation, string $entityType, int $count, array $ids = [])
    {
        $user = auth()->user();
        
        return self::log(
            action: 'bulk_' . $operation,
            eventType: $entityType,
            description: "Performed bulk {$operation} on {$count} {$entityType}(s)",
            metadata: ['operation' => $operation, 'count' => $count, 'ids' => $ids],
            isCritical: in_array($operation, ['delete', 'suspend'])
        );
    }

    /**
     * Log system events
     */
    public static function system(string $action, string $description, ?array $metadata = null, bool $isCritical = false)
    {
        return self::log(
            action: $action,
            eventType: 'system',
            description: $description,
            metadata: $metadata,
            isCritical: $isCritical
        );
    }
}