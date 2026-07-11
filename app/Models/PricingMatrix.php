<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\TenantScopeTrait;

class PricingMatrix extends Model
{
    use TenantScopeTrait;
    protected $fillable = ['tenant_id', 'product_id', 'width', 'height', 'cost'];
    public function product() { return $this->belongsTo(Product::class); }
}
