<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class JobApplicationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'cover_letter' => fake()->paragraph(4),
            'resume'       => null,
            'status'       => fake()->randomElement(['pending', 'shortlisted', 'rejected', 'hired']),
        ];
    }
}
