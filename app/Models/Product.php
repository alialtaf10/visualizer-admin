<?php
// app/Models/Product.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\TenantScopeTrait;

class Product extends Model
{
    use TenantScopeTrait;
    protected $fillable = ['tenant_id', 'category_id', 'name', 'type', 'base_price', 'material', 'status', 'config_options', 'images'];
    protected $casts = [
        'config_options' => 'array',
        'images' => 'array'
    ];

    public function tenant() { return $this->belongsTo(Tenant::class); }
    public function category() { return $this->belongsTo(Category::class); }
}