<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Arr;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Driver>
 */
class DriverFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
         'user_id' => null,
        'name' => $this->faker->name(),
        'email' => $this->faker->unique()->safeEmail(),
        'phone' => $this->faker->phoneNumber(),
        'address' => $this->faker->address(),
        'driving_licence' => $this->faker->imageUrl(640, 480, 'transport', true, 'Driving Licence'),
        'profile_picture' => $this->faker->optional()->imageUrl(300, 300, 'people'),
        'experience' => $this->faker->numberBetween(1, 10) . ' years',
        'age' => $this->faker->numberBetween(21, 60),
        'rating' => $this->faker->randomFloat(1, 3, 5),
        'language' => json_encode($this->faker->randomElements(['English', 'Nepali', 'Hindi'], rand(1, 3))),
        'status' => Arr::random(['active', 'inactive', 'suspended']),
        'due' => $this->faker->boolean(0),
        ];
    }
}
