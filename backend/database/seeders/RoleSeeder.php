<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            ['name' => 'Administrator', 'slug' => 'admin'],
            ['name' => 'Manager', 'slug' => 'manager'],
            ['name' => 'Customer', 'slug' => 'customer'],
            ['name' => 'Sales', 'slug' => 'sales'],
            ['name' => 'Editor', 'slug' => 'editor'],
            ['name' => 'Support', 'slug' => 'support'],
            ['name' => 'Guest', 'slug' => 'guest'],
        ];

        foreach ($roles as $role) {
            Role::factory()->predefined($role['name'], $role['slug'])->create();
        }
    }
}
