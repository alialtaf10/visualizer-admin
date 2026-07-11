<?php
// database/seeders/DatabaseSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Plan;
use App\Models\Module;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Roles
        $superAdminRole = Role::create(['name' => 'super_admin']);
        $tenantAdminRole = Role::create(['name' => 'tenant_admin']);
        $salesRole = Role::create(['name' => 'sales']);
        
        // Plans
        $basicPlan = Plan::create(['name' => 'Basic', 'monthly_price' => 99, 'features' => ['max_users' => 5], 'is_active' => true]);
        $proPlan = Plan::create(['name' => 'Pro', 'monthly_price' => 299, 'features' => ['max_users' => 20], 'is_active' => true]);
        
        // Modules
        $visualizer = Module::create(['name' => '3D Visualizer', 'slug' => 'visualizer', 'is_active' => true]);
        $quoting = Module::create(['name' => 'Quoting', 'slug' => 'quoting', 'is_active' => true]);
        $manufacturing = Module::create(['name' => 'Manufacturing', 'slug' => 'manufacturing', 'is_active' => true]);
        $inventory = Module::create(['name' => 'Inventory', 'slug' => 'inventory', 'is_active' => true]);

        // Link Modules to Plans
        $basicPlan->modules()->attach([$visualizer->id, $quoting->id]);
        $proPlan->modules()->attach([$visualizer->id, $quoting->id, $manufacturing->id, $inventory->id]);
        
        // Super Admin (Global)
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'super@sash.com',
            'password' => Hash::make('password'),
            'role_id' => $superAdminRole->id,
            'status' => 'active'
        ]);

        // Global Categories & Products
        $globalCat = \App\Models\Category::create([
            'tenant_id' => null, // Global
            'name' => 'Standard Systems',
            'type' => 'Product Group'
        ]);

        \App\Models\Product::create([
            'tenant_id' => null,
            'category_id' => $globalCat->id,
            'name' => 'Global Aluminium Door',
            'type' => 'Door',
            'base_price' => 1200.00,
            'material' => 'Aluminium',
            'status' => 'active'
        ]);
        
        // Demo Tenant
        $tenant = Tenant::create([
            'name' => 'Demo Manufacturer',
            'type' => 'Manufacturer',
            'plan_id' => $proPlan->id,
            'status' => 'active',
            'settings' => ['theme' => 'dark']
        ]);
        
        $tenant->modules()->attach([$visualizer->id, $quoting->id, $manufacturing->id]);
        
        // Tenant Admin
        $tenantAdmin = User::create([
            'name' => 'Jane Admin',
            'email' => 'admin@demo.com',
            'password' => Hash::make('password'),
            'tenant_id' => $tenant->id,
            'role_id' => $tenantAdminRole->id,
            'status' => 'active'
        ]);
        
        // Sales User
        User::create([
            'name' => 'John Sales',
            'email' => 'sales@demo.com',
            'password' => Hash::make('password'),
            'tenant_id' => $tenant->id,
            'role_id' => $salesRole->id,
            'status' => 'active'
        ]);
        
        // Tenant specific Category & Product
        $category = \App\Models\Category::create([
            'tenant_id' => $tenant->id,
            'name' => 'Casement Windows',
            'type' => 'Product Group'
        ]);
        
        \App\Models\Product::create([
            'tenant_id' => $tenant->id,
            'category_id' => $category->id,
            'name' => 'Classic uPVC Casement',
            'type' => 'Window',
            'base_price' => 450.00,
            'material' => 'uPVC',
            'status' => 'active',
            'config_options' => ['sizes' => ['600x900', '900x1200'], 'colors' => ['White', 'Anthracite']]
        ]);
    }
}