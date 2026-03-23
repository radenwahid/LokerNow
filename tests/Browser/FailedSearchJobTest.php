<?php

namespace Tests\Browser;

use Tests\DuskTestCase;
use Laravel\Dusk\Browser;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use App\Models\User;
use App\Models\Job;

class FailedSearchJobTest extends DuskTestCase
{
    use DatabaseMigrations;

    /*************  ✨ Windsurf Command ⭐  *************/
    /**
     * Test user can search jobs after login.
     *
     * @test
     */
    public function test_jobseeker_can_login_and_search_jobs()
    {
        // Buat user jobseeker
        $user = User::factory()->create([
            'name' => 'user',
            'email' => 'jobseeker@example.com',
            'password' => bcrypt('password'),
            'role' => 'jobseeker',
            'phone' => '08123456789',
        ]);

        // Pekerjaan yang sesuai keyword
        $job1 = Job::factory()->create([
            'title' => 'Machine Learning Engineer',
            'description' => 'AI, ML, and Deep Learning',
            'location' => 'Jakarta',
            'job_type' => 'Hybrid',
        ]);

        // Pekerjaan yang tidak sesuai keyword
        $job2 = Job::factory()->create([
            'title' => 'Frontend Developer',
            'description' => 'Vue, React, Tailwind CSS',
            'location' => 'Bandung',
            'job_type' => 'Remote',
        ]);
        $this->browse(function (Browser $browser) use ($user, $job1, $job2) {
            $browser->visit('/login')
                ->type('email', $user->email)
                ->type('password', 'password')
                ->press('Sign In')
                ->assertPathIs('/dashboard')
                ->pause(1000)

                ->visit('/search-jobs')
                ->pause(1000)
                ->screenshot('search-before-fail') // Screenshot sebelum filter pencarian

                // Search typo keyword
                ->visit('/search-jobs?keyword=NasiGoreng')  
                ->pause(1500)
                ->screenshot('search-after-fail')

                // Pastikan muncul pesan no data yang sesuai
                ->assertSee('No job listings found');
        });
    }
}
