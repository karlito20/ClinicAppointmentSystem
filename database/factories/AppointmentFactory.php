<?php

namespace Database\Factories;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Appointment>
 */
class AppointmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'patient_id' => Patient::inRandomOrder()->value('id'),
            'doctor_id' => Doctor::inRandomOrder()->value('id'),
            'service_id' => Service::inRandomOrder()->value('id'),

            'appointment_date' => fake()->dateTimeBetween('+0 days', '+30 days')->format('Y-m-d'),
            'appointment_start_time' => fake()->time('H:i:s'),

            'status' => fake()->randomElement([
                'pending'
            ]),
        ];
    }
}
