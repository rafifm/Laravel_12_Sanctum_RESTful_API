<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Menu;
use App\Models\Role;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $masterRole = Role::where('name', 'Master')->first();
        $adminRole = Role::where('name', 'Admin')->first();
        $userRole = Role::where('name', 'User')->first();

        // Define menu data based on your SQL insert
        $menuData = [
            [
                'id' => 1,
                'name' => 'Dashboard',
                'path' => 'dashboard',
                'icon_name' => 'fa-dashboard',
                'parent_id' => null,
                'order' => 0,
                'created_at' => '2025-06-07 05:22:02',
                'updated_at' => '2025-06-07 05:22:02',
                'roles' => [$masterRole->id, $adminRole->id, $userRole->id] // All roles
            ],
            [
                'id' => 6,
                'name' => 'Setting',
                'path' => 'menus',
                'icon_name' => null,
                'parent_id' => null,
                'order' => 10,
                'created_at' => null,
                'updated_at' => null,
                'roles' => [$masterRole->id] // Master only (parent menu)
            ],
            [
                'id' => 2,
                'name' => 'User Management',
                'path' => 'users.index',
                'icon_name' => 'fa-users',
                'parent_id' => 6,
                'order' => 20,
                'created_at' => '2025-06-07 05:22:02',
                'updated_at' => '2025-06-07 05:22:02',
                'roles' => [$masterRole->id] // Master only
            ],
            [
                'id' => 3,
                'name' => 'Role Management',
                'path' => 'roles.index',
                'icon_name' => 'fa-user-tag',
                'parent_id' => 6,
                'order' => 30,
                'created_at' => '2025-06-07 05:22:02',
                'updated_at' => '2025-06-07 05:22:02',
                'roles' => [$masterRole->id] // Master only
            ],
            [
                'id' => 4,
                'name' => 'Menu Management',
                'path' => 'menus.index',
                'icon_name' => 'fa-bars',
                'parent_id' => 6,
                'order' => 40,
                'created_at' => '2025-06-07 05:22:02',
                'updated_at' => '2025-06-07 05:22:02',
                'roles' => [$masterRole->id] // Master only
            ]
        ];

        // Create menus
        foreach ($menuData as $data) {
            $roles = $data['roles']; // Extract roles before creating menu
            unset($data['roles']); // Remove roles from menu data

            // Create or update menu with specific ID
            $menu = Menu::updateOrCreate(
                ['id' => $data['id']], // Find by ID
                $data // Update with this data
            );

            // Sync roles if they exist
            if (!empty($roles)) {
                $menu->roles()->sync($roles);
            }
        }

    }
}
