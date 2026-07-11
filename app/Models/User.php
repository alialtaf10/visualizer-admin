<?php
// app/Models/User.php (add these methods if not already present)
namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, LogsActivity;

    protected $fillable = ['name', 'email', 'password', 'tenant_id', 'role_id', 'status'];
    protected $hidden = ['password', 'remember_token'];

    public function tenant() { return $this->belongsTo(Tenant::class); }
    public function role() { return $this->belongsTo(Role::class); }
    public function drafts() { return $this->hasMany(Draft::class); }
    public function activityLogs() { return $this->hasMany(ActivityLog::class); }

    public function isSuperAdmin() { 
        return $this->role && $this->role->name === 'super_admin'; 
    }
    
    public function isTenantAdmin() { 
        return $this->role && $this->role->name === 'tenant_admin'; 
    }
    
    public function isSales() { 
        return $this->role && $this->role->name === 'sales'; 
    }
}