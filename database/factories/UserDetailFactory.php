<?php

namespace Database\Factories;

use App\Models\UserDetail;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\UserDetail>
 */
class UserDetailFactory extends Factory
{
    protected $model = UserDetail::class;

    public function definition(): array
    {
        return [
            'phone'   => $this->faker->phoneNumber(),
            'address' => $this->faker->address(),
            // user_id will be filled automatically when used with ->has(UserDetail::factory())
        ];
    }
}
