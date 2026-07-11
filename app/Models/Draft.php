<?php
// app/Models/Draft.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\TenantScopeTrait;

class Draft extends Model
{
    use TenantScopeTrait;
    protected $fillable = ['tenant_id', 'user_id', 'customer_name', 'project_ref', 'design_data', 'thumbnail_path', 'is_ordered'];
    protected $casts = ['design_data' => 'array', 'is_ordered' => 'boolean'];

    public function tenant() { return $this->belongsTo(Tenant::class); }
    public function user() { return $this->belongsTo(User::class); }
}