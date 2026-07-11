<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisualizerSession extends Model
{
    protected $fillable = ['token', 'tenant_id', 'user_id', 'product_id', 'expires_at'];
    protected $casts = ['expires_at' => 'datetime'];

    public function tenant() { return $this->belongsTo(Tenant::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function product() { return $this->belongsTo(Product::class); }
}
