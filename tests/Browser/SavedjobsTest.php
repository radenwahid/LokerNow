<?php

namespace Tests\Browser;

use Tests\DuskTestCase;
use Laravel\Dusk\Browser;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use App\Models\User;
use App\Models\Job;

class SavedJobsTest extends DuskTestCase
{
    use DatabaseMigrations;

    public function test_jobseeker_can_save_two_jobs_but_unsave_one()
    {
        // Buat user jobseeker
        $user = User::factory()->create([
            'role' => 'jobseeker',
            'email' => 'jobseeker@example.com',
            'password' => bcrypt('password'),
        ]);

        // Buat dua job
        $webDevJob = Job::factory()->create([
            'title' => 'Web Developer',
            'company' => 'PT. Laravel',
            'status' => 'active',
        ]);

        $mlJob = Job::factory()->create([
            'title' => 'Machine Learning Engineer',
            'company' => 'PT. Laravel',
            'status' => 'active',
        ]);

        $this->browse(function (Browser $browser) use ($user, $webDevJob, $mlJob) {
            $browser->loginAs($user)
                ->visit('/dashboard')

                // SAVE Web Developer
                ->waitFor('#save-btn-' . $webDevJob->id_job)
                ->assertSee($webDevJob->title)
                ->click('#save-btn-' . $webDevJob->id_job)
                ->pause(1000)
                ->assertScript('document.getElementById("save-btn-' . $webDevJob->id_job . '").classList.contains("text-[#B9FF66]")')

                // SAVE Machine Learning
                ->waitFor('#save-btn-' . $mlJob->id_job)
                ->assertSee($mlJob->title)
                ->click('#save-btn-' . $mlJob->id_job)
                ->pause(1000)
                ->assertScript('document.getElementById("save-btn-' . $mlJob->id_job . '").classList.contains("text-[#B9FF66]")')

                // UNSAVE Machine Learning
                ->click('#save-btn-' . $mlJob->id_job)
                ->pause(1000)
                ->assertScript('document.getElementById("save-btn-' . $mlJob->id_job . '").classList.contains("text-gray-400")')

                ->screenshot('dashboard-saved-and-unsaved-jobs');
        });
    }
}
