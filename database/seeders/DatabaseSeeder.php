<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Company;
use App\Models\JobCategory;
use App\Models\JobListing;
use App\Models\JobApplication;
use App\Models\CandidateProfile;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ─── 1. Admin ────────────────────────────────────────────────────────────
        User::factory()->admin()->create([
            'name'  => 'Admin User',
            'email' => 'admin@jobportal.com',
        ]);

        // ─── 2. Job Categories ───────────────────────────────────────────────────
        $categories = [
            ['name' => 'Information Technology', 'slug' => 'information-technology'],
            ['name' => 'Design & Creative',      'slug' => 'design-creative'],
            ['name' => 'Marketing',               'slug' => 'marketing'],
            ['name' => 'Finance & Accounting',    'slug' => 'finance-accounting'],
            ['name' => 'Human Resources',         'slug' => 'human-resources'],
            ['name' => 'Sales',                   'slug' => 'sales'],
            ['name' => 'Engineering',             'slug' => 'engineering'],
            ['name' => 'Healthcare',              'slug' => 'healthcare'],
            ['name' => 'Education',               'slug' => 'education'],
            ['name' => 'Customer Service',        'slug' => 'customer-service'],
        ];

        foreach ($categories as $cat) {
            JobCategory::create($cat);
        }

        $categoryIds = JobCategory::pluck('id')->toArray();

        // ─── 3. Employers + Companies + Job Listings ─────────────────────────────
        User::factory()->employer()->count(10)->create()->each(function (User $employer) use ($categoryIds) {
            // Each employer gets one company
            $company = Company::factory()->create(['user_id' => $employer->id]);

            // Each employer posts 3–6 jobs
            $jobCount = rand(3, 6);
            JobListing::factory()->count($jobCount)->create([
                'user_id'     => $employer->id,
                'company_id'  => $company->id,
                'category_id' => fake()->randomElement($categoryIds),
            ]);
        });

        // ─── 4. Candidates + Profiles ────────────────────────────────────────────
        $candidates = User::factory()->candidate()->count(20)->create()->each(function (User $candidate) {
            CandidateProfile::factory()->create(['user_id' => $candidate->id]);
        });

        // ─── 5. Job Applications ─────────────────────────────────────────────────
        $jobs = JobListing::all();

        foreach ($candidates as $candidate) {
            // Each candidate applies to 2–5 random jobs (no duplicates)
            $appliedJobs = $jobs->random(rand(2, 5));

            foreach ($appliedJobs as $job) {
                JobApplication::factory()->create([
                    'job_id'  => $job->id,
                    'user_id' => $candidate->id,
                ]);
            }
        }

        // ─── 6. Known test accounts (easy login) ─────────────────────────────────
        // Candidate
        $knownCandidate = User::factory()->candidate()->create([
            'name'  => 'John Candidate',
            'email' => 'candidate@jobportal.com',
        ]);
        CandidateProfile::factory()->create(['user_id' => $knownCandidate->id]);

        // Employer
        $knownEmployer = User::factory()->employer()->create([
            'name'  => 'Jane Employer',
            'email' => 'employer@jobportal.com',
        ]);
        $knownCompany = Company::factory()->create(['user_id' => $knownEmployer->id]);
        JobListing::factory()->count(5)->create([
            'user_id'     => $knownEmployer->id,
            'company_id'  => $knownCompany->id,
            'category_id' => fake()->randomElement($categoryIds),
        ]);
    }
}
