<?php

namespace Tests\Unit;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * ============================================================
 * UNIT TEST — Modul 1: User Model (AuthController)
 * FR-001: Registrasi Pelamar
 * FR-002: Login & Penguncian Akun
 * ============================================================
 */
class UserModelTest extends TestCase
{
    use RefreshDatabase;

    // ─────────────────────────────────────────────────────────
    // UNIT TEST 1: isLocked() — Akun belum pernah dikunci
    // ─────────────────────────────────────────────────────────

    /**
     * @test
     * Memastikan bahwa akun yang belum pernah dikunci
     * (locked_until = null) mengembalikan false.
     */
    public function test_user_not_locked_when_locked_until_is_null(): void
    {
        $user = User::factory()->create([
            'locked_until'   => null,
            'login_attempts' => 0,
        ]);

        $this->assertFalse(
            $user->isLocked(),
            'User tanpa locked_until seharusnya TIDAK terkunci.'
        );
    }

    // ─────────────────────────────────────────────────────────
    // UNIT TEST 2: isLocked() — Akun aktif terkunci
    // ─────────────────────────────────────────────────────────

    /**
     * @test
     * Memastikan bahwa akun dengan locked_until di masa depan
     * dikembalikan sebagai terkunci (true).
     */
    public function test_user_is_locked_when_locked_until_is_in_future(): void
    {
        $user = User::factory()->create([
            'locked_until'   => Carbon::now()->addMinutes(20),
            'login_attempts' => User::MAX_LOGIN_ATTEMPTS,
        ]);

        $this->assertTrue(
            $user->isLocked(),
            'User dengan locked_until di masa depan seharusnya terkunci.'
        );
    }

    // ─────────────────────────────────────────────────────────
    // UNIT TEST 3: isLocked() — Kunci sudah kadaluarsa → auto-reset
    // ─────────────────────────────────────────────────────────

    /**
     * @test
     * Memastikan bahwa akun yang waktu kuncinya sudah lewat
     * otomatis di-reset dan isLocked() mengembalikan false.
     */
    public function test_user_auto_unlocks_when_locked_until_is_past(): void
    {
        $user = User::factory()->create([
            'locked_until'   => Carbon::now()->subMinutes(5), // sudah lewat
            'login_attempts' => User::MAX_LOGIN_ATTEMPTS,
        ]);

        $this->assertFalse(
            $user->isLocked(),
            'User dengan locked_until yang sudah lewat seharusnya otomatis tidak terkunci.'
        );

        // Pastikan login_attempts juga di-reset ke 0
        $this->assertEquals(0, $user->fresh()->login_attempts);
    }

    // ─────────────────────────────────────────────────────────
    // UNIT TEST 4: incrementLoginAttempts() — Mengunci akun
    // ─────────────────────────────────────────────────────────

    /**
     * @test
     * Memastikan bahwa setelah mencapai MAX_LOGIN_ATTEMPTS,
     * akun otomatis dikunci (locked_until diisi).
     */
    public function test_account_gets_locked_after_max_login_attempts(): void
    {
        $user = User::factory()->create([
            'login_attempts' => User::MAX_LOGIN_ATTEMPTS - 1, // 1 step sebelum kunci
            'locked_until'   => null,
        ]);

        // Increment sekali lagi → seharusnya mengunci
        $user->incrementLoginAttempts();

        $user->refresh();

        $this->assertNotNull(
            $user->locked_until,
            'Akun harus dikunci setelah login_attempts mencapai MAX_LOGIN_ATTEMPTS.'
        );

        $this->assertTrue(
            $user->locked_until->isFuture(),
            'locked_until harus di masa depan.'
        );
    }

    // ─────────────────────────────────────────────────────────
    // UNIT TEST 5: resetLoginAttempts() — Reset setelah login berhasil
    // ─────────────────────────────────────────────────────────

    /**
     * @test
     * Memastikan bahwa resetLoginAttempts() mengosongkan
     * login_attempts dan locked_until.
     */
    public function test_reset_login_attempts_clears_lock_data(): void
    {
        $user = User::factory()->create([
            'login_attempts' => 3,
            'locked_until'   => Carbon::now()->addMinutes(25),
        ]);

        $user->resetLoginAttempts();
        $user->refresh();

        $this->assertEquals(
            0,
            $user->login_attempts,
            'login_attempts harus di-reset ke 0.'
        );

        $this->assertNull(
            $user->locked_until,
            'locked_until harus null setelah reset.'
        );
    }

    // ─────────────────────────────────────────────────────────
    // UNIT TEST 6: isHR() dan isPelamar() — Role helper
    // ─────────────────────────────────────────────────────────

    /**
     * @test
     * Memastikan method isHR() dan isPelamar() mengembalikan
     * nilai yang benar sesuai role user.
     */
    public function test_role_helper_methods_return_correct_values(): void
    {
        $hr = User::factory()->create(['role' => 'hr']);
        $pelamar = User::factory()->create(['role' => 'pelamar']);

        $this->assertTrue($hr->isHR(), 'isHR() harus true untuk role hr.');
        $this->assertFalse($hr->isPelamar(), 'isPelamar() harus false untuk role hr.');

        $this->assertTrue($pelamar->isPelamar(), 'isPelamar() harus true untuk role pelamar.');
        $this->assertFalse($pelamar->isHR(), 'isHR() harus false untuk role pelamar.');
    }
}
