<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class JobListingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'created_by'  => User::factory(),
            'title'       => $this->faker->jobTitle(),
            'description' => $this->faker->paragraph(),
            'status'      => 'published',
            'deadline'    => now()->addDays(30),
        ];
    }
}