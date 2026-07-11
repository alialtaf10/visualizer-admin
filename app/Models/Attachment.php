<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\TenantScopeTrait;

class Attachment extends Model
{
    use TenantScopeTrait;

    protected $fillable = [
        'tenant_id',
        'name',
        'type',
        'image',
        'config'
    ];

    protected $casts = [
        'config' => 'array'
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}
