<?php
// app/Traits/LogsActivity.php
namespace App\Traits;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Request;

trait LogsActivity
{
    protected static function bootLogsActivity()
    {
        static::created(function (Model $model) {
            static::logActivity('create', $model);
        });

        static::updated(function (Model $model) {
            if ($model->wasChanged()) {
                static::logActivity('update', $model);
            }
        });

        static::deleted(function (Model $model) {
            static::logActivity('delete', $model);
        });
    }

    protected static function logActivity(string $action, Model $model)
    {
        $user = auth()->user();
        
        ActivityLog::create([
            'user_id' => $user?->id,
            'user_name' => $user?->name,
            'user_email' => $user?->email,
            'user_role' => $user?->role?->name,
            'tenant_id' => $user?->tenant_id ?? $model->tenant_id ?? null,
            'tenant_name' => $user?->tenant?->name ?? null,
            'action' => $action,
            'event_type' => class_basename($model),
            'description' => static::getDescription($action, $model),
            'entity_type' => get_class($model),
            'entity_id' => $model->id,
            'entity_name' => $model->name ?? $model->title ?? $model->email ?? null,
            'old_values' => $action === 'update' ? $model->getOriginal() : null,
            'new_values' => $action === 'update' || $action === 'create' ? $model->getAttributes() : null,
            'changes' => $action === 'update' ? $model->getChanges() : null,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
            'request_method' => Request::method(),
            'request_url' => Request::fullUrl(),
            'is_critical' => static::isCriticalAction($action, $model),
        ]);
    }

    protected static function getDescription(string $action, Model $model): string
    {
        $entityName = class_basename($model);
        $modelIdentifier = $model->name ?? $model->title ?? $model->email ?? $model->id;
        
        return match($action) {
            'create' => "Created new {$entityName}: {$modelIdentifier}",
            'update' => "Updated {$entityName}: {$modelIdentifier}",
            'delete' => "Deleted {$entityName}: {$modelIdentifier}",
            default => "{$action} {$entityName}: {$modelIdentifier}",
        };
    }

    protected static function isCriticalAction(string $action, Model $model): bool
    {
        $criticalModels = ['User', 'Tenant', 'Role', 'Plan'];
        $criticalActions = ['delete', 'suspend'];
        
        return in_array(class_basename($model), $criticalModels) && in_array($action, $criticalActions);
    }
}