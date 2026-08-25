<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobPost extends Model
{
    use HasFactory;

    // Uses the "jobs" table (class named JobPost to avoid clashing with Laravel's queue Job)
    protected $table = 'jobs';

    protected $fillable = [
        'title',
        'description',
        'required_skills',
        'category_id',
        'location',
        'work_type',
        'salary',
        'application_deadline',
        'admin_id',
    ];

    protected $casts = [
        'application_deadline' => 'date',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function applications()
    {
        return $this->hasMany(JobApplication::class, 'job_id');
    }

    public function requiredSkillsArray(): array
    {
        if (! $this->required_skills) {
            return [];
        }

        return array_map('trim', explode(',', $this->required_skills));
    }

    public function isExpired(): bool
    {
        return $this->application_deadline->copy()->endOfDay()->isPast();
    }
}
