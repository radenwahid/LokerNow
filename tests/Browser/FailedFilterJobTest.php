<?php

namespace Tests\Browser;

use Tests\DuskTestCase;
use Laravel\Dusk\Browser;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use App\Models\User;
use App\Models\Job;

class FailedFilterJobTest extends DuskTestCase
{
    use DatabaseMigrations;

    /*************  ✨ Windsurf Command ⭐  *************/
    /**
     * Test user can search jobs after login.
     *
     * @test
     */
    public function test_jobseeker_sees_no_jobs_when_filter_hybrid_but_only_remote_jobs_exist()
    {
        // Buat user jobseeker
        $user = User::factory()->create([
            'name' => 'user',
            'email' => 'jobseeker@example.com',
            'password' => bcrypt('password'),
            'role' => 'jobseeker',
            'phone' => '08123456789',
        ]);

        // Buat 3 pekerjaan dengan job_type Remote (tidak ada yang Hybrid)
        Job::factory()->create([
            'title' => 'Remote Backend Developer',
            'description' => 'Develop APIs remotely',
            'location' => 'Jakarta',
            'job_type' => 'Remote',
        ]);
        Job::factory()->create([
            'title' => 'Remote Data Analyst',
            'description' => 'Analyze data remotely',
            'location' => 'Bandung',
            'job_type' => 'Remote',
        ]);
        Job::factory()->create([
            'title' => 'Remote Designer',
            'description' => 'Design projects remotely',
            'location' => 'Surabaya',
            'job_type' => 'Remote',
        ]);

        $this->browse(function (Browser $browser) use ($user) {
            $browser->visit('/login')
                ->type('email', $user->email)
                ->type('password', 'password')
                ->press('Sign In')
                ->assertPathIs('/dashboard')
                ->pause(1000)

                // Kunjungi halaman pencarian pekerjaan tanpa filter (before)
                ->visit('/search-jobs')
                ->pause(1000)
                ->screenshot('job-filter-before-fail') // screenshot sebelum filter diterapkan

                // Kunjungi halaman pencarian pekerjaan dengan filter job_type=Hybrid (after)
                ->visit('/search-jobs?job_type[]=Hybrid')
                ->pause(1500)
                ->screenshot('job-filter-after-fail') // screenshot setelah filter diterapkan

                // Verifikasi muncul teks "No job listings found"
                ->assertSee('No job listings found');
        });
    }
}
