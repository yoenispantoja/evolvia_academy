<?php

namespace App\Models;

use App\Services\MaterialMetadata;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\ValidationException;

class Material extends Model
{
    protected $fillable = ['name', 'path', 'created_by'];

    protected $casts = ['duration_seconds' => 'float'];

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class);
    }

    protected static function booted(): void
    {
        static::saving(function (Material $material): void {
            if ($material->exists && $material->isDirty('path')) {
                throw ValidationException::withMessages(['path' => 'Create a new material to replace a file and preserve academic history.']);
            }
            if (! $material->exists) {
                $material->created_by ??= auth()->id();
                $metadata = app(MaterialMetadata::class)->inspect($material->path);
                $material->forceFill($metadata);
            }
        });
    }
}
