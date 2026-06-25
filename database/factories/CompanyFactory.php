<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CompanyFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'        => fake()->company(),
            'logo'        => null,
            'website'     => fake()->url(),
            'location'    => fake()->city() . ', ' . fake()->country(),
            'description' => fake()->paragraphs(2, true),
            'is_approved' => true,
        ];
    }
}
