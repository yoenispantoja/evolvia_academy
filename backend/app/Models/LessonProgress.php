<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LessonProgress extends Model
{
    protected $table = 'lesson_progress';

    protected $guarded = ['id'];

    protected $casts = ['last_position' => 'float', 'watched_seconds' => 'float', 'active_seconds' => 'float', 'scroll_percent' => 'float', 'completed_at' => 'datetime', 'opened_at' => 'datetime', 'last_activity_at' => 'datetime'];

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }
}
