<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\ValidationException;

class ProgramVersion extends Model
{
    public function publishedVersion(): bool
    {
        return (bool) $this->published_at;
    }

    protected static function booted(): void
    {
        static::saving(function (ProgramVersion $record): void {
            if ($record->exists && $record->getRawOriginal('published_at')) {
                throw ValidationException::withMessages(['name' => 'Published versions are immutable. Create a new draft version.']);
            }
            if ($record->published_at && (! $record->exists || ! $record->courses()->whereHas('modules.lessons')->exists())) {
                throw ValidationException::withMessages(['published_at' => 'Add courses, modules and lessons before publishing.']);
            }
        });
    }

    protected $fillable = ['training_program_id', 'version', 'name', 'description', 'estimated_minutes', 'objectives', 'certification_requirements', 'published_at'];

    protected $casts = ['objectives' => 'array', 'certification_requirements' => 'array', 'published_at' => 'datetime'];

    public function trainingProgram(): BelongsTo
    {
        return $this->belongsTo(TrainingProgram::class);
    }

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class)->orderBy('position');
    }
}
