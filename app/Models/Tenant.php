<?php
// app/Models/Tenant.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsActivity;

class Tenant extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = ['name', 'type', 'plan_id', 'status', 'settings'];
    protected $casts = ['settings' => 'array'];

    public function plan() { return $this->belongsTo(Plan::class); }
    public function users() { return $this->hasMany(User::class); }
    public function categories() { return $this->hasMany(Category::class); }
    public function products() { return $this->hasMany(Product::class); }
    public function drafts() { return $this->hasMany(Draft::class); }
    public function modules() { return $this->belongsToMany(Module::class, 'tenant_module'); }
    public function activityLogs() { return $this->hasMany(ActivityLog::class); }
}