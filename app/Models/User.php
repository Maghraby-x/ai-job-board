<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'age',
        'job_title',
        'profile_description',
        'phone_number',
        'skills',
        'profile_image',
        'resume',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function jobApplications()
    {
        return $this->hasMany(JobApplication::class);
    }

    public function postedJobs()
    {
        return $this->hasMany(JobPost::class, 'admin_id');
    }

    // Helper: skills as array
    public function skillsArray(): array
    {
        if (! $this->skills) {
            return [];
        }

        return array_map('trim', explode(',', $this->skills));
    }
}
