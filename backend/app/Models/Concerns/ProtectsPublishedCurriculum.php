<?php

namespace App\Models\Concerns;

use App\Models\Course;
use App\Models\Module;
use App\Models\ProgramVersion;
use Illuminate\Validation\ValidationException;

trait ProtectsPublishedCurriculum
{
    public function publishedVersion(): bool
    {
        foreach ([false, true] as $original) {
            $parent = fn (string $key) => $original ? $this->getRawOriginal($key) : $this->getAttribute($key);
            $versionId = match (static::class) {
                Course::class => $parent('program_version_id'),
                Module::class => Course::find($parent('course_id'))?->program_version_id,
                default => Module::with('course')->find($parent('module_id'))?->course?->program_version_id,
            };
            if ($versionId && ProgramVersion::find($versionId)?->published_at) {
                return true;
            }
        }

        return false;
    }

    protected static function bootProtectsPublishedCurriculum(): void
    {
        $guard = function ($record): void {
            if ($record->publishedVersion()) {
                throw ValidationException::withMessages(['name' => 'Published curriculum is immutable. Create a new draft version to change it.']);
            }
        };
        static::saving($guard);
        static::deleting($guard);
    }
}
