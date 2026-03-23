<?php

namespace Database\Factories;

use App\Models\Job;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class JobFactory extends Factory
{
    protected $model = Job::class;

    public function definition()
    {
        return [
            'title' => 'Web Developer',
            'company' => 'PT. Laravel',
            'location' => 'Jakarta',
            'position_type' => 'Internship',
            'job_type' => 'Remote',
            'salary' => 2000.00,
            'description' => 'Test',
            'category' => 'Technology',
            'status' => 'active',
            'posting_date' => now(),
            'id_admin' => User::factory()->create(['role' => 'admin'])->id,
        ];
    }
}
