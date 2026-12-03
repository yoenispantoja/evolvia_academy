<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\ValidationException;

class Enrollment extends Model
{
    protected $fillable = ['user_id', 'program_version_id', 'assigned_by', 'status', 'started_at', 'completed_at'];

    protected $casts = ['started_at' => 'datetime', 'completed_at' => 'datetime'];

    protected static function booted(): void
    {
        static::creating(function (Enrollment $enrollment): void {
            $enrollment->assigned_by ??= auth()->id();
            $student = User::findOrFail($enrollment->user_id);
            $version = ProgramVersion::findOrFail($enrollment->program_version_id);
            if (! $student->hasRole('student') || ! $student->hasVerifiedEmail() || ! in_array($student->status, ['active', 'in_training'], true) || ! $version->published_at || $version->published_at->isFuture()) {
                throw ValidationException::withMessages(['user_id' => 'Enroll a verified, approved student in a published program version.']);
            }
            if (static::where('user_id', $student->id)->where('program_version_id', $version->id)->exists()) {
                throw ValidationException::withMessages(['program_version_id' => 'This student is already enrolled in this version.']);
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function programVersion(): BelongsTo
    {
        return $this->belongsTo(ProgramVersion::class);
    }

    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function progress(): HasMany
    {
        return $this->hasMany(LessonProgress::class);
    }
}
