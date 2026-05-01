<?php

namespace Database\Factories;

use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Patient>
 */
class PatientFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'first_name' => fake()->firstName(),
            'middle_name' => fake()->optional()->firstName(),
            'last_name' => fake()->lastName(),

            'gender' => fake()->randomElement(['M', 'F']),

            'birthdate' => fake()->dateTimeBetween('-80 years', '-1 year')
                ->format('Y-m-d'),

            'phone_number' => fake()->numerify('09#########'),
        ];
    }
}
