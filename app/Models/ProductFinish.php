<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\TenantScopeTrait;

class ProductFinish extends Model
{
    use TenantScopeTrait;
    protected $fillable = ['tenant_id', 'name', 'type', 'markup_flat', 'markup_percentage', 'image'];
}
