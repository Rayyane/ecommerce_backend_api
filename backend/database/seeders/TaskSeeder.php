<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::with('roles')->each(function ($user) {
            $roleSlug = $user->roles->pluck('slug')->first();

            $count = match($roleSlug) {
                'customer' => 0,
                'guest' => 0,
                default => rand(2,10)
            };

            Task::factory()
            ->count($count)
            ->for($user)
            ->create();
        });
    }
}
