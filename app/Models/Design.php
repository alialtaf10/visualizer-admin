<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\TenantScopeTrait;

class Design extends Model
{
    use TenantScopeTrait;

    protected $fillable = [
        'tenant_id',
        'user_id',
        'design_name',
        'material',
        'base_price',
        'total_price',
        'dimensions',
        'design_data',
        'status'
    ];

    protected $casts = [
        'dimensions' => 'array',
        'design_data' => 'array',
        'base_price' => 'decimal:2',
        'total_price' => 'decimal:2',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
