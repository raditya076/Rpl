<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Illuminate\Support\Facades\Auth;

/**
 * INTEGRATION TEST 1
 * Menguji interaksi antara User Model + Application Model
 */
class RegistrasiDanLamaranTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @test
     * Skenario: User registrasi → login → bisa mengakses halaman aplikasi
     */
    public function test_user_dapat_registrasi_dan_login(): void
    {
        // Simulasi registrasi via model langsung
        $user = User::create([
            'name'     => 'Budi Santoso',
            'email'    => 'budi@example.com',
            'password' => bcrypt('Password123!'),
        ]);

        // Verifikasi user tersimpan di DB
        $this->assertDatabaseHas('users', [
            'email' => 'budi@example.com',
            'name'  => 'Budi Santoso',
        ]);

        // Simulasi login dengan credentials
        $this->assertTrue(
            Auth::attempt([
                'email'    => 'budi@example.com',
                'password' => 'Password123!',
            ])
        );

        // Verifikasi user terauthentikasi
        $this->assertAuthenticatedAs($user);
    }

    /**
     * @test
     * Skenario: User yang sudah login bisa membuat Application
     */
    public function test_user_login_dapat_membuat_application(): void
    {
        // Buat user
        $user = User::factory()->create([
            'email'    => 'pelamar@example.com',
            'password' => bcrypt('Password123!'),
        ]);

        // Login sebagai user tersebut
        $this->actingAs($user);

        // Buat application langsung via model (interaksi antar model)
        $application = Application::factory()->create([
            'user_id' => $user->id,
        ]);

        // Verifikasi tersimpan di DB dan relasi benar
        $this->assertDatabaseHas('applications', [
            'user_id' => $user->id,
            'id'      => $application->id,
        ]);

        // Verifikasi relasi dari sisi User
        $this->assertEquals(1, $user->applications()->count());
    }
}
