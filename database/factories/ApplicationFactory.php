<?php

namespace Database\Factories;

use App\Models\JobListing;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ApplicationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'job_listing_id'   => JobListing::factory(),
            'user_id'          => User::factory(),
            'cv_path'          => 'cvs/test_cv.pdf',
            'cv_original_name' => 'test_cv.pdf',
            'cover_letter'     => $this->faker->paragraph(),
            'expected_salary'  => $this->faker->numberBetween(3000000, 15000000),
            'status'           => 'submitted',
        ];
    }
}