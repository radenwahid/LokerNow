<?php

namespace Tests\Browser;

use Tests\DuskTestCase;
use Laravel\Dusk\Browser;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use App\Models\User;
use App\Models\Job;

class JobFilterTest extends DuskTestCase
{
    use DatabaseMigrations;

    /**
     * Test user can filter jobs by job_type = Hybrid.
     *
     * @test
     */
    public function test_jobseeker_can_filter_jobs_by_job_type_hybrid()
    {
        // Buat user jobseeker
        $user = User::factory()->create([
            'name' => 'user',
            'email' => 'jobseeker@example.com',
            'password' => bcrypt('password'),
            'role' => 'jobseeker',
            'phone' => '08123456789',
        ]);

        // Buat pekerjaan dengan job_type Hybrid
        $jobHybrid = Job::factory()->create([
            'title' => 'Backend Developer',
            'description' => 'Develop APIs and backend services',
            'location' => 'Jakarta',
            'job_type' => 'Hybrid', // Pastikan kolom job_type ada dan sesuai di DB
        ]);

        // Buat pekerjaan dengan job_type selain Hybrid
        $jobRemote = Job::factory()->create([
            'title' => 'Remote Data Analyst',
            'description' => 'Analyze data remotely',
            'location' => 'Bandung',
            'job_type' => 'Remote',
        ]);

        $jobOnSite = Job::factory()->create([
            'title' => 'On-site Designer',
            'description' => 'Work on-site for design projects',
            'location' => 'Surabaya',
            'job_type' => 'On-site',
        ]);

        $this->browse(function (Browser $browser) use ($user, $jobHybrid, $jobRemote, $jobOnSite) {
            $browser->visit('/login')
                ->type('email', $user->email)
                ->type('password', 'password')
                ->press('Sign In')
                ->assertPathIs('/dashboard')
                ->pause(1000)

                // Kunjungi halaman pencarian pekerjaan tanpa filter (before)
                ->visit('/search-jobs')
                ->pause(1000)
                ->screenshot('job-filter-before') // screenshot sebelum filter

                // Kunjungi halaman pencarian pekerjaan dengan filter job_type=Hybrid
                ->visit('/search-jobs?job_type[]=Hybrid')
                ->pause(1500)
                ->screenshot('job-filter-after') // screenshot sesudah filter

                // Verifikasi job dengan job_type Hybrid muncul
                ->assertSee($jobHybrid->title)

                // Verifikasi job dengan job_type selain Hybrid tidak muncul
                ->assertDontSee($jobRemote->title)
                ->assertDontSee($jobOnSite->title);
        });
    }
}
