<?php

namespace App\Models;

use App\Models\Concerns\ProtectsPublishedCurriculum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Validation\ValidationException;

class Lesson extends Model
{
    use ProtectsPublishedCurriculum;

    protected $fillable = ['module_id', 'name', 'type', 'content', 'position', 'estimated_minutes', 'required', 'material_id', 'minimum_video_percent', 'minimum_reading_seconds', 'minimum_scroll_percent'];

    protected $casts = ['required' => 'boolean'];

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    protected static function booted(): void
    {
        static::saving(function (Lesson $lesson): void {
            if (in_array($lesson->type, ['video', 'pdf'], true) && (! $lesson->material_id || Material::find($lesson->material_id)?->kind !== $lesson->type)) {
                throw ValidationException::withMessages(['material_id' => 'Choose a material matching the lesson format.']);
            }
        });
    }
}
