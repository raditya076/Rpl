<?php

namespace App\Models;

use App\Models\JobListing;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    const MAX_LOGIN_ATTEMPTS    = 3;
    const LOCK_DURATION_MINUTES = 30;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'role',
        'login_attempts',
        'locked_until',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'locked_until'      => 'datetime',
        'password'          => 'hashed',
    ];

    public function isLocked(): bool
    {
        if (is_null($this->locked_until)) {
            return false;
        }

        if ($this->locked_until->isPast()) {
            $this->update([
                'login_attempts' => 0,
                'locked_until'   => null,
            ]);
            return false;
        }

        return true;
    }

    public function incrementLoginAttempts(): void
    {
        $this->increment('login_attempts');
        $this->refresh();

        if ($this->login_attempts >= self::MAX_LOGIN_ATTEMPTS) {
            $this->update([
                'locked_until' => Carbon::now()->addMinutes(self::LOCK_DURATION_MINUTES),
            ]);
        }
    }

    public function resetLoginAttempts(): void
    {
        $this->update([
            'login_attempts' => 0,
            'locked_until'   => null,
        ]);
    }

    public function isHR(): bool
    {
        return $this->role === 'hr';
    }

    public function isPelamar(): bool
    {
        return $this->role === 'pelamar';
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function jobListings()
    {
        return $this->hasMany(JobListing::class, 'created_by');
    }
}