<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\TenantScopeTrait;

class Integration extends Model
{
    use TenantScopeTrait;
    protected $fillable = ['tenant_id', 'service_name', 'api_key', 'webhook_url', 'field_mapping', 'active'];
    protected $casts = ['field_mapping' => 'array', 'active' => 'boolean'];
}
