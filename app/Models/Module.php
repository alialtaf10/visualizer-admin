<?php
// app/Models/Module.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    protected $fillable = ['name', 'slug', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];

    public function tenants() { return $this->belongsToMany(Tenant::class, 'tenant_module'); }
    public function plans() { return $this->belongsToMany(Plan::class, 'plan_module'); }
}