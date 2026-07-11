<?php
// app/Models/Plan.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $fillable = ['name', 'monthly_price', 'features'];
    protected $casts = ['features' => 'array'];
    public function tenants() { return $this->hasMany(Tenant::class); }
    public function modules() { return $this->belongsToMany(Module::class, 'plan_module'); }
}