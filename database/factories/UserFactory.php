<?php

namespace Database\Factories;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => '09'.fake()->numerify('########'),
            'address' => fake()->address(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('12345678'),
            'remember_token' => Str::random(10),
        ];
    }

    // role không nằm trong $fillable nên phải gán sau khi tạo đối tượng
    public function role(UserRole $role): static
    {
        return $this->afterMaking(fn (User $user) => $user->role = $role);
    }

    public function admin(): static
    {
        return $this->role(UserRole::Admin);
    }

    public function staff(): static
    {
        return $this->role(UserRole::Staff);
    }

    public function locked(): static
    {
        return $this->afterMaking(fn (User $user) => $user->is_active = false);
    }
}
