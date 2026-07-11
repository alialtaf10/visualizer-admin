<?php

namespace Database\Seeders;

use App\Models\Design;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;

class DesignSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tenant = Tenant::first();
        $user = User::where('tenant_id', $tenant->id)->first();

        if (!$tenant || !$user) return;

        $designs = [
            [
                'design_name' => 'Victorian Vertical Slider',
                'material' => 'uPVC (White Woodgrain)',
                'base_price' => 450.00,
                'total_price' => 525.00,
                'dimensions' => ['width' => 1200, 'height' => 2100, 'unit' => 'mm'],
                'design_data' => [
                    'type' => 'Vertical Slider',
                    'hardware' => ['finish' => 'Chrome', 'style' => 'Heritage'],
                    'glazing' => 'Double Glazed (A Rated)',
                    'horns' => 'Run-through',
                ],
                'status' => 'saved'
            ],
            [
                'design_name' => 'Edwardian Bay Window',
                'material' => 'uPVC (Anthracite Grey)',
                'base_price' => 850.00,
                'total_price' => 1100.00,
                'dimensions' => ['width' => 2400, 'height' => 1500, 'unit' => 'mm'],
                'design_data' => [
                    'type' => 'Bay Window',
                    'hardware' => ['finish' => 'Black', 'style' => 'Modern'],
                    'glazing' => 'Triple Glazed (Security Plus)',
                    'sash_count' => 3,
                ],
                'status' => 'ordered'
            ],
            [
                'design_name' => 'Modern French Doors',
                'material' => 'Aluminium (Matte Black)',
                'base_price' => 1200.00,
                'total_price' => 1550.00,
                'dimensions' => ['width' => 1800, 'height' => 2100, 'unit' => 'mm'],
                'design_data' => [
                    'type' => 'French Doors',
                    'hardware' => ['finish' => 'Brushed Brass', 'style' => 'Architectural'],
                    'glazing' => 'Toughened Laminate',
                    'locking' => 'Multi-point Hook Lock',
                ],
                'status' => 'saved'
            ]
        ];

        foreach ($designs as $design) {
            Design::create(array_merge($design, [
                'tenant_id' => $tenant->id,
                'user_id' => $user->id,
            ]));
        }
    }
}
