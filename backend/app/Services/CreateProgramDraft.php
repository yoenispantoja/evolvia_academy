<?php

namespace App\Services;

use App\Models\ProgramVersion;
use App\Models\TrainingProgram;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class CreateProgramDraft
{
    public function from(ProgramVersion $source): ProgramVersion
    {
        Gate::authorize('create', ProgramVersion::class);
        Gate::authorize('view', $source);

        return DB::transaction(function () use ($source): ProgramVersion {
            TrainingProgram::whereKey($source->training_program_id)->lockForUpdate()->firstOrFail();
            $source = ProgramVersion::with('courses.modules.lessons')->findOrFail($source->id);
            if (! $source->published_at) {
                throw ValidationException::withMessages(['source_version' => 'Choose a published version to copy.']);
            }
            $draft = $source->replicate()->setRelations([]);
            $draft->version = ProgramVersion::where('training_program_id', $source->training_program_id)->max('version') + 1;
            $draft->published_at = null;
            $draft->save();
            foreach ($source->courses as $course) {
                $newCourse = $course->replicate()->setRelations([]);
                $newCourse->program_version_id = $draft->id;
                $newCourse->save();
                foreach ($course->modules as $module) {
                    $newModule = $module->replicate()->setRelations([]);
                    $newModule->course_id = $newCourse->id;
                    $newModule->save();
                    foreach ($module->lessons as $lesson) {
                        $newLesson = $lesson->replicate()->setRelations([]);
                        $newLesson->module_id = $newModule->id;
                        $newLesson->save();
                    }
                }
            }

            return $draft->load('courses.modules');
        });
    }
}
