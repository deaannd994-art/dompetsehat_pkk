<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $pinHash = null;

    public function definition(): array
    {
        $suffix = fake()->unique()->numerify('########');

        return [
            'pkk_group_id' => null,
            'name' => 'Bu '.fake()->firstNameFemale(),
            'phone' => '62812'.$suffix,
            'phone_display' => '0812-'.substr($suffix, 0, 4).'-'.substr($suffix, 4, 4),
            'pin' => static::$pinHash ??= Hash::make('1234'),
            'role' => 'member',
            'weekly_target' => 100000,
            'agreed_at' => now(),
            'shared_wa_at' => null,
            'remember_token' => Str::random(10),
        ];
    }

    public function admin(): static
    {
        return $this->state(fn () => [
            'role' => 'admin',
        ]);
    }
}
