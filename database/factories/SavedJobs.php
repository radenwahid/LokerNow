<?php

namespace Database\Factories;


use App\Models\User;
use App\Models\Job;
use Illuminate\Database\Eloquent\Factories\Factory;

class SavedJobs extends Factory
{
    protected $model = Job::class;

    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'job_id' => Job::factory(),
        ];
    }
}