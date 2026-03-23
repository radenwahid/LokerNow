<?php

namespace Tests\Browser;

use Tests\DuskTestCase;
use Laravel\Dusk\Browser;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use App\Models\User;
use App\Models\Job;

class FailedSaveJobTest extends DuskTestCase
{
    use DatabaseMigrations;

    public function test_jobseeker_only_sees_remaining_saved_job_after_one_is_deleted()
    {
        // Buat user jobseeker
        $user = User::factory()->create([
            'name' => 'user2',
            'email' => 'jobseeker2@example.com',
            'password' => bcrypt('password'),
            'role' => 'jobseeker',
            'phone' => '08123456789',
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

                // SAVE kedua job
                ->waitFor('#save-btn-' . $webDevJob->id_job)
                ->click('#save-btn-' . $webDevJob->id_job)
                ->pause(1000)

                ->waitFor('#save-btn-' . $mlJob->id_job)
                ->click('#save-btn-' . $mlJob->id_job)
                ->pause(1000)

                // Verifikasi kedua job tersimpan
                ->assertScript('document.getElementById("save-btn-' . $webDevJob->id_job . '").classList.contains("text-[#B9FF66]")')
                ->assertScript('document.getElementById("save-btn-' . $mlJob->id_job . '").classList.contains("text-[#B9FF66]")');

            // Hapus salah satu job dari database menggunakan model langsung
            $mlJob->delete();

            // Refresh halaman
            $browser->refresh()
                ->pause(1000)

                // Verifikasi hanya job yang tidak dihapus yang masih ada
                ->assertSee($webDevJob->title)
                ->assertDontSee($mlJob->title)
                ->assertScript('document.getElementById("save-btn-' . $webDevJob->id_job . '").classList.contains("text-[#B9FF66]")')

                ->screenshot('dashboard-after-job-deletion');
        });
    }
}
