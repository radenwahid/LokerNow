<?php

namespace Tests\Browser;

use Tests\DuskTestCase;
use Laravel\Dusk\Browser;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use App\Models\User;
use App\Models\Job;

class JobSearchTest extends DuskTestCase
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

                // Kunjungi halaman awal pencarian untuk screenshot sebelum
                ->visit('/search-jobs')
                ->pause(1000)
                ->screenshot('search-before') // Screenshot sebelum filter pencarian

                // Masukkan keyword dan submit pencarian via query string
                ->visit('/search-jobs?keyword=Machine')
                ->pause(1500)
                ->screenshot('search-after') // Screenshot sesudah filter

                // Verifikasi hasil
                ->assertSee($job1->title)
                ->assertDontSee($job2->title);
        });
    }
}
