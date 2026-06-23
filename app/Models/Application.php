<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_listing_id', 'user_id', 'cv_path',
        'cv_original_name', 'cover_letter',
        'expected_salary', 'status', 'hr_notes', 'public_message',
    ];

    const TERMINAL_STATUSES = ['hired', 'rejected', 'withdrawn'];

    const STATUS_LABELS = [
        'submitted'   => 'Dikirim',
        'reviewing'   => 'Sedang Ditinjau',
        'shortlisted' => 'Lolos Seleksi Berkas',
        'interview'   => 'Dipanggil Interview',
        'offered'     => 'Penawaran Diberikan',
        'hired'       => 'Diterima',
        'rejected'    => 'Ditolak',
        'withdrawn'   => 'Ditarik Pelamar',
    ];

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function isEditable(): bool
    {
        return !in_array($this->status, self::TERMINAL_STATUSES);
    }

    public function canTransitionTo(string $newStatus): bool
    {
        if (!$this->isEditable()) return false;
        if ($newStatus === 'withdrawn') return false;
        return true;
    }

    public function jobListing()
    {
        return $this->belongsTo(JobListing::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}