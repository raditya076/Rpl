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
     * Memastikan canTransitionTo() diblokir jika status sudah terminal.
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
     * Memastikan canTransitionTo() mengizinkan transisi valid.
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


/**
 * ============================================================
 * UNIT TEST — Modul 2: JobListing Model Accessors
 * FR-003: Tampilkan Info Gaji & Tipe Pekerjaan
 * ============================================================
 */
class JobListingModelTest extends TestCase
{
    use RefreshDatabase;

    // ─────────────────────────────────────────────────────────
    // UNIT TEST 10: getSalaryRangeAttribute() — Format gaji
    // ─────────────────────────────────────────────────────────

    /**
     * @test
     * Memastikan accessor salary_range mengembalikan
     * format yang benar untuk berbagai kombinasi gaji.
     */
    public function test_salary_range_returns_negotiable_when_both_null(): void
    {
        $job = new JobListing([
            'salary_min' => null,
            'salary_max' => null,
        ]);

        $this->assertEquals(
            'Negotiable',
            $job->salary_range,
            'Tanpa min/max, salary_range harus "Negotiable".'
        );
    }

    /**
     * @test
     */
    public function test_salary_range_returns_formatted_range_when_both_given(): void
    {
        $job = new JobListing([
            'salary_min' => 5000000,
            'salary_max' => 10000000,
        ]);

        $range = $job->salary_range;

        $this->assertStringContainsString('Rp', $range);
        $this->assertStringContainsString('5.000.000', $range);
        $this->assertStringContainsString('10.000.000', $range);
    }

    // ─────────────────────────────────────────────────────────
    // UNIT TEST 11: getTypeLabelAttribute() — Label tipe pekerjaan
    // ─────────────────────────────────────────────────────────

    /**
     * @test
     * Memastikan accessor type_label mengembalikan teks yang benar.
     */
    public function test_type_label_returns_correct_text(): void
    {
        $cases = [
            'full_time'  => 'Full Time',
            'part_time'  => 'Part Time',
            'contract'   => 'Contract',
            'internship' => 'Internship',
        ];

        foreach ($cases as $type => $expectedLabel) {
            $job = new JobListing(['type' => $type]);

            $this->assertEquals(
                $expectedLabel,
                $job->type_label,
                "Tipe '{$type}' harus menghasilkan label '{$expectedLabel}'."
            );
        }
    }

    // ─────────────────────────────────────────────────────────
    // UNIT TEST 12: getIsExpiredAttribute() — Cek deadline
    // ─────────────────────────────────────────────────────────

    /**
     * @test
     * Memastikan is_expired benar saat deadline sudah lewat.
     */
    public function test_job_is_expired_when_deadline_is_past(): void
    {
        $job = new JobListing([
            'deadline' => Carbon::now()->subDay(),
        ]);

        // Cast manual karena tidak via Eloquent di sini
        $job->deadline = Carbon::now()->subDay();

        $this->assertTrue(
            $job->is_expired,
            'Lowongan dengan deadline kemarin seharusnya expired.'
        );
    }

    /**
     * @test
     */
    public function test_job_is_not_expired_when_deadline_is_future(): void
    {
        $job = new JobListing();
        $job->deadline = Carbon::now()->addDays(7);

        $this->assertFalse(
            $job->is_expired,
            'Lowongan dengan deadline 7 hari ke depan seharusnya belum expired.'
        );
    }
}
