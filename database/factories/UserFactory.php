<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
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
     * Sensitive attributes (role, is_banned, email_verified_at) are not
     * mass-assignable on the model, so they are applied via forceFill in
     * configure(). State overrides that include these keys are handled the
     * same way.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'role' => 'customer',
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Apply non-mass-assignable attributes with forceFill so factories and
     * tests can keep passing role/is_banned/email_verified_at inline.
     */
    protected function makeInstance(?Model $parent): User
    {
        $user = parent::makeInstance($parent);

        // role/is_banned/email_verified_at are not mass-assignable on the
        // model, so push them through forceFill explicitly.
        $user->forceFill(Arr::only($this->getRawAttributes($parent), [
            'role',
            'is_banned',
            'email_verified_at',
        ]));

        return $user;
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

    /**
     * Configure the factory to make users with the given role.
     */
    public function role(string $role): static
    {
        return $this->state(['role' => $role]);
    }
}
