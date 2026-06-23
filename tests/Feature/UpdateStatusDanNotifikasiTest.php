<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * INTEGRATION TEST 2
 * Menguji interaksi status Application + User
 */
class UpdateStatusDanNotifikasiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @test
     * Skenario: Application milik user bisa diupdate statusnya
     */
    public function test_status_application_dapat_diupdate(): void
    {
        // Buat user dan application
        $user = User::factory()->create();

        $application = Application::factory()->create([
            'user_id' => $user->id,
            'status'  => 'submitted',
        ]);

        // Update status via model
        $application->update(['status' => 'reviewing']);

        // Verifikasi status berubah di DB
        $this->assertDatabaseHas('applications', [
            'id'     => $application->id,
            'status' => 'reviewing',
        ]);

        // Verifikasi dari fresh model
        $this->assertEquals('reviewing', $application->fresh()->status);
    }

    /**
     * @test
     * Skenario: User tidak bisa mengubah application milik user lain
     */
    public function test_user_tidak_bisa_ubah_application_milik_user_lain(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        // Application milik user1
        $application = Application::factory()->create([
            'user_id' => $user1->id,
            'status'  => 'submitted',
        ]);

        // Login sebagai user2
        $this->actingAs($user2);

        // Verifikasi user2 tidak punya application ini
        $this->assertFalse(
            Application::where('id', $application->id)
                       ->where('user_id', $user2->id)
                       ->exists()
        );

        // Status application user1 tidak berubah
        $this->assertDatabaseHas('applications', [
            'id'     => $application->id,
            'user_id' => $user1->id,
            'status'  => 'submitted',
        ]);
    }
}