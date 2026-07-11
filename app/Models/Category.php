<?php
// app/Models/Category.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\TenantScopeTrait;

class Category extends Model
{
    use TenantScopeTrait;
    protected $fillable = ['tenant_id', 'name', 'type'];
    public function tenant() { return $this->belongsTo(Tenant::class); }
    public function products() { return $this->hasMany(Product::class); }
}