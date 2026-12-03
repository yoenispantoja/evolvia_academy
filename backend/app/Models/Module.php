<?php

namespace App\Models;

use App\Models\Concerns\ProtectsPublishedCurriculum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Module extends Model
{
    use ProtectsPublishedCurriculum;

    protected $fillable = ['course_id', 'name', 'position', 'required'];

    protected $casts = ['required' => 'boolean'];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class)->orderBy('position');
    }
}
