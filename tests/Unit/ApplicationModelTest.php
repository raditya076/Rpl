<?php

namespace Tests\Unit;

use App\Models\Application;
use App\Models\JobListing;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * ============================================================
 * UNIT TEST — Modul 2: Application & JobListing Model
 * FR-003: Kelola Lowongan Kerja
 * FR-005: Kirim Lamaran
 * ============================================================
 */
class ApplicationModelTest extends TestCase
{
    use RefreshDatabase;

    // ─────────────────────────────────────────────────────────
    // UNIT TEST 7: getStatusLabelAttribute() — Label status
    // ─────────────────────────────────────────────────────────

    /**
     * @test
     * Memastikan accessor status_label mengembalikan teks
     * Bahasa Indonesia yang benar untuk setiap status.
     */
    public function test_status_label_returns_correct_indonesian_text(): void
    {
        $cases = [
            'submitted'   => 'Dikirim',
            'reviewing'   => 'Sedang Ditinjau',
            'shortlisted' => 'Lolos Seleksi Berkas',
            'interview'   => 'Dipanggil Interview',
            'offered'     => 'Penawaran Diberikan',
            'hired'       => 'Diterima',
            'rejected'    => 'Ditolak',
            'withdrawn'   => 'Ditarik Pelamar',
        ];

        foreach ($cases as $status => $expectedLabel) {
            $application = new Application(['status' => $status]);

            $this->assertEquals(
                $expectedLabel,
                $application->status_label,
                "Status '{$status}' harus menghasilkan label '{$expectedLabel}'."
            );
        }
    }

    // ─────────────────────────────────────────────────────────
    // UNIT TEST 8: isEditable() — Status terminal tidak bisa diubah
    // ─────────────────────────────────────────────────────────

    /**
     * @test
     * Memastikan bahwa status terminal (hired, rejected, withdrawn)
     * tidak bisa diubah lagi oleh HR.
     */
    public function test_terminal_status_makes_application_not_editable(): void
    {
        $terminalStatuses = ['hired', 'rejected', 'withdrawn'];

        foreach ($terminalStatuses as $status) {
            $application = new Application(['status' => $status]);

            $this->assertFalse(
                $application->isEditable(),
                "Status '{$status}' adalah terminal — isEditable() harus false."
            );
        }

        // Status non-terminal harus bisa diedit
        $editableStatuses = ['submitted', 'reviewing', 'shortlisted', 'interview', 'offered'];

        foreach ($editableStatuses as $status) {
            $application = new Application(['status' => $status]);

            $this->assertTrue(
                $application->isEditable(),
                "Status '{$status}' bukan terminal — isEditable() harus true."
            );
        }
    }

    // ─────────────────────────────────────────────────────────
    // UNIT TEST 9: canTransitionTo() — Validasi transisi status
    // ─────────────────────────────────────────────────────────

    /**
     * @test
     * Memastikan canTransitionTo() memblokir perpindahan ke status
     * yang tidak diizinkan, termasuk 'withdrawn' (hanya pelamar).
     */
    public function test_cannot_transition_to_withdrawn_status(): void
    {
        $application = new Application(['status' => 'reviewing']);

        $this->assertFalse(
            $application->canTransitionTo('withdrawn'),
            'HR tidak boleh mengubah status ke "withdrawn".'
        );
    }

    /**
     * @test
     */
    public function test_cannot_transition_from_terminal_status(): void
    {
        $application = new Application(['status' => 'hired']);

        $this->assertFalse(
            $application->canTransitionTo('reviewing'),
            'Status "hired" (terminal) tidak bisa diubah ke status apapun.'
        );
    }

    /**
     * @test
     */
    public function test_can_transition_to_valid_hr_status(): void
    {
        $application = new Application(['status' => 'submitted']);

        $validTargets = ['reviewing', 'shortlisted', 'interview', 'offered', 'hired', 'rejected'];

        foreach ($validTargets as $target) {
            $this->assertTrue(
                $application->canTransitionTo($target),
                "Dari 'submitted', transisi ke '{$target}' harus diizinkan."
            );
        }
    }
}
