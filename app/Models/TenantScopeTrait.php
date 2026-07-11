<?php
// app/Models/TenantScopeTrait.php
namespace App\Models;

use Illuminate\Database\Eloquent\Builder;

trait TenantScopeTrait
{
    protected static function bootTenantScopeTrait()
    {
        static::addGlobalScope('tenant', function (Builder $builder) {
            if (auth()->check() && !auth()->user()->isSuperAdmin()) {
                $builder->where(function (Builder $query) {
                    $query->where('tenant_id', auth()->user()->tenant_id)
                          ->orWhereNull('tenant_id');
                });
            }
        });

        static::creating(function ($model) {
            if (auth()->check() && !auth()->user()->isSuperAdmin()) {
                $model->tenant_id = auth()->user()->tenant_id;
            }
        });
    }
}