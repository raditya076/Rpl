<?php

namespace Tests\Unit;

use App\Models\JobListing;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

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
