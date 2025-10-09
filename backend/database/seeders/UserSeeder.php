<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->count(20)->create();
        
        User::factory()->count(1)->admin()->create();
        User::factory()->count(3)->manager()->create();
        User::factory()->count(5)->sales()->create();
        User::factory()->count(3)->editor()->create();
        User::factory()->count(10)->support()->create();
        User::factory()->count(3)->guest()->create();
    }
}
