<?php

namespace Database\Factories;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    public function configure() {
        return $this->afterCreating(function (User $user) {
            $customerRole = Role::where('slug', 'customer')->first();

            if($customerRole) {
                $user->roles()->attach($customerRole->id);
            }
        });
    }

    public function withRole(String $slug) {
        return $this->afterCreating(function (User $user) use ($slug) {
            $role = Role::where('slug', $slug)->first();

            if($role) {
                $user->roles()->sync([$role->id]);
            }
        });
    }

    public function admin() {
        return $this->withRole('admin');
    }

    public function manager() {
        return $this->withRole('manager');
    }
    
    public function customer() {
        return $this->withRole('customer');
    }

    public function sales() {
        return $this->withRole('sales');
    }

    public function editor() {
        return $this->withRole('editor');
    }

    public function support() {
        return $this->withRole('support');
    }

    public function guest() {
        return $this->withRole('guest');
    }
}

