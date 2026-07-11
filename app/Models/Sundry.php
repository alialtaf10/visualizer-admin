<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\TenantScopeTrait;

class Sundry extends Model
{
    use TenantScopeTrait;
    protected $fillable = ['tenant_id', 'name', 'unit_type', 'unit_price', 'auto_trigger_rules'];
    protected $casts = ['auto_trigger_rules' => 'array'];
}
