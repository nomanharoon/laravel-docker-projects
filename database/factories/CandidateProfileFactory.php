<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CandidateProfileFactory extends Factory
{
    private static array $skillSets = [
        'PHP, Laravel, MySQL, REST APIs, Git',
        'JavaScript, React, Node.js, MongoDB, Docker',
        'Python, Django, PostgreSQL, AWS, CI/CD',
        'Vue.js, Nuxt.js, Tailwind CSS, GraphQL',
        'Java, Spring Boot, Hibernate, Kafka, Kubernetes',
        'UI/UX Design, Figma, Adobe XD, Prototyping',
        'Digital Marketing, SEO, Google Ads, Analytics',
        'Data Analysis, Python, Pandas, Tableau, Power BI',
        'iOS, Swift, Xcode, SwiftUI, Firebase',
        'Android, Kotlin, Jetpack Compose, Room DB',
    ];

    public function definition(): array
    {
        return [
            'resume'     => null,
            'skills'     => fake()->randomElement(self::$skillSets),
            'experience' => fake()->numberBetween(0, 10) . ' years of experience in ' . fake()->jobTitle(),
            'education'  => fake()->randomElement([
                'BSc Computer Science – MIT',
                'BBA – Harvard University',
                'MSc Data Science – Stanford University',
                'BS Software Engineering – Carnegie Mellon',
                'MBA – Wharton School',
                'BSc Information Technology – University of Oxford',
                'BE Electronics – IIT Delhi',
                'MSc Artificial Intelligence – University of Toronto',
            ]),
            'bio'        => fake()->paragraph(3),
        ];
    }
}
