<?php

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'course_id' => Course::inRandomOrder()->first()->id,

            'first_name' => fake()->firstName(),

            'middle_name' => fake()->lastName(),

            'last_name' => fake()->lastName(),

            'gender' => fake()->randomElement(['male', 'female']),

            'dob' => fake()->date(),

            'address' => fake()->address(),

            'contact_number' => fake()->phoneNumber(),

            'scholarship_accredited' => fake()->boolean(),

            'status' => fake()->randomElement(['active','inactive','suspended','expelled','graduated','onleave']),
        ];
    }
}