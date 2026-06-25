<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class JobListingFactory extends Factory
{
    private static array $jobTitles = [
        'Software Engineer', 'Frontend Developer', 'Backend Developer',
        'Full Stack Developer', 'DevOps Engineer', 'Data Scientist',
        'UI/UX Designer', 'Product Manager', 'Project Manager',
        'Business Analyst', 'Digital Marketing Specialist', 'Content Writer',
        'Graphic Designer', 'HR Manager', 'Sales Executive',
        'Accountant', 'Customer Support Specialist', 'Network Engineer',
        'Cybersecurity Analyst', 'Mobile App Developer',
    ];

    private static array $experiences = [
        'Fresh / Entry Level', '1 year', '2 years', '3 years',
        '4 years', '5 years', '5+ years', '7+ years', '10+ years',
    ];

    public function definition(): array
    {
        $salaryMin = fake()->numberBetween(30, 120) * 1000;
        $salaryMax = $salaryMin + fake()->numberBetween(10, 40) * 1000;

        return [
            'title'        => fake()->randomElement(self::$jobTitles),
            'description'  => fake()->paragraphs(3, true),
            'requirements' => "• " . implode("\n• ", fake()->sentences(5)),
            'location'     => fake()->city() . ', ' . fake()->country(),
            'job_type'     => fake()->randomElement(['full-time', 'part-time', 'freelance', 'remote']),
            'salary_min'   => $salaryMin,
            'salary_max'   => $salaryMax,
            'experience'   => fake()->randomElement(self::$experiences),
            'vacancies'    => fake()->numberBetween(1, 10),
            'status'       => 'active',
            'is_approved'  => true,
            'deadline'     => fake()->dateTimeBetween('+1 month', '+6 months')->format('Y-m-d'),
        ];
    }
}
