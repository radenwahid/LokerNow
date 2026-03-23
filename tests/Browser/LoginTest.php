<?php

namespace Tests\Browser;

use Tests\DuskTestCase;
use Laravel\Dusk\Browser;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use App\Models\User;

class LoginTest extends DuskTestCase
{
    use DatabaseMigrations;

    /**
     * Test halaman login menampilkan elemen penting
     */
    
    /**
     * Test login sebagai jobseeker dan masuk ke dashboard
     */
    public function test_jobseeker_can_login_and_see_dashboard()
    {
        // Buat user dengan role jobseeker
        $user = User::factory()->create([
            'name' => 'user',
            'email' => 'jobseeker@example.com',
            'password' => bcrypt('password'),
            'role' => 'jobseeker',
            'phone' => '08123456789',
            'company_profile_id' => null, // pastikan tidak trigger foreign key error
        ]);

        $this->browse(function (Browser $browser) use ($user) {
            $browser->visit('/login')
                    ->type('email', 'jobseeker@example.com')
                    ->type('password', 'password')
                    ->press('Sign In')
                    ->pause(2000)
                    ->assertPathIs('/dashboard')
                    ->waitForText('Welcome, ', 5) // Ganti ini sesuai isi dashboard
                    ->assertSee('Welcome,')
                    ->screenshot('jobseeker-dashboard-login'); // Tambahkan screenshot untuk melihat tampilan dashboard
        });
    }
}
