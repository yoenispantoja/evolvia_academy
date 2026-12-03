<?php

namespace App\Services;

use App\Models\Enrollment;
use App\Models\Lesson;
use Illuminate\Support\Facades\Auth;

class LearningAccess
{
    public function authorize(Enrollment $enrollment, Lesson $lesson): void
    {
        abort_unless($enrollment->user_id === Auth::id(), 403);
        $lesson->loadMissing(['module.course', 'material']);
        abort_unless($lesson->module->course->program_version_id === $enrollment->program_version_id, 404);
    }
}
