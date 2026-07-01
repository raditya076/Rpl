<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobListing extends Model
{
    use HasFactory;

    protected $fillable = [
        'created_by', 'title', 'description', 'status', 'deadline', 'salary_min', 'salary_max', 'type',
    ];

    protected $casts = [
        'deadline' => 'date',
    ];

    public function getSalaryRangeAttribute(): string
    {
        if (is_null($this->salary_min) && is_null($this->salary_max)) {
            return 'Negotiable';
        }

        $min = $this->salary_min ? 'Rp ' . number_format($this->salary_min, 0, ',', '.') : '';
        $max = $this->salary_max ? 'Rp ' . number_format($this->salary_max, 0, ',', '.') : '';

        if ($min && $max) {
            return "{$min} - {$max}";
        }

        return $min ?: $max;
    }

    public function getTypeLabelAttribute(): string
    {
        $types = [
            'full_time'  => 'Full Time',
            'part_time'  => 'Part Time',
            'contract'   => 'Contract',
            'internship' => 'Internship',
        ];

        return $types[$this->type] ?? $this->type ?? 'Full Time';
    }

    public function getIsExpiredAttribute(): bool
    {
        if (is_null($this->deadline)) {
            return false;
        }

        return $this->deadline->isPast();
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }
}