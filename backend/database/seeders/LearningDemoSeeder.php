<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\Material;
use App\Models\Module;
use App\Models\ProgramVersion;
use App\Models\TrainingProgram;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LearningDemoSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            throw new \RuntimeException('Local demonstration only.');
        }
        DB::transaction(function (): void {
            $manager = User::where('email', 'demo.manager@evolvia.test')->firstOrFail();
            $student = User::where('email', 'demo.student@evolvia.test')->firstOrFail();
            $video = Material::firstOrCreate(['path' => 'materials/demo/playback-demo.mp4'], ['name' => 'Video playback and resume - DEMO', 'created_by' => $manager->id]);
            $pdf = Material::firstOrCreate(['path' => 'materials/demo/reading-demo.pdf'], ['name' => 'Reading activity - DEMO PDF', 'created_by' => $manager->id]);
            $program = TrainingProgram::firstOrCreate(['slug' => 'learning-workspace-demo'], ['name' => 'Learning Workspace - Video & Documents', 'description' => 'Fictional material for testing video resume, watch coverage and document reading. Not approved clinical training.', 'status' => 'published', 'is_demo' => true, 'created_by' => $manager->id]);
            $version = ProgramVersion::firstOrCreate(['training_program_id' => $program->id, 'version' => 1], ['name' => $program->name, 'description' => $program->description, 'estimated_minutes' => 3]);
            if (! $version->published_at) {
                $course = Course::create(['program_version_id' => $version->id, 'name' => 'Try the learning workspace', 'position' => 1]);
                $module = Module::create(['course_id' => $course->id, 'name' => 'Video and reading activity', 'position' => 1, 'required' => true]);
                Lesson::create(['module_id' => $module->id, 'name' => 'Watch the demo video', 'type' => 'video', 'material_id' => $video->id, 'content' => 'Demonstration video: watch, pause, leave and return. The moving test pattern is for software testing only.', 'position' => 1, 'estimated_minutes' => 1, 'required' => true, 'minimum_video_percent' => 95]);
                Lesson::create(['module_id' => $module->id, 'name' => 'Consult the demo PDF', 'type' => 'pdf', 'material_id' => $pdf->id, 'position' => 2, 'estimated_minutes' => 1, 'required' => true, 'minimum_reading_seconds' => 20, 'minimum_scroll_percent' => 90]);
                Lesson::create(['module_id' => $module->id, 'name' => 'Read the workspace guide', 'type' => 'html', 'position' => 3, 'estimated_minutes' => 1, 'required' => true, 'minimum_reading_seconds' => 15, 'minimum_scroll_percent' => 90, 'content' => implode("\n\n", ['This is fictional software demonstration content, not approved clinical training.', 'Video progress tracks unique watched intervals. Replaying a section does not increase unique watch coverage. Seeking to the end does not complete the objective.', 'The saved position is separate from coverage. You may resume where you stopped while still needing to watch previously skipped sections.', 'Document activity records consultation time while the tab is visible and focused. Scroll activity is a signal of consultation and does not prove comprehension.', 'Confirm reading after meeting the configured time and scroll requirements. Formal learning objectives can also require assessments and manager review.'])]);
                $version->update(['published_at' => now()]);
            }
            Enrollment::firstOrCreate(['user_id' => $student->id, 'program_version_id' => $version->id], ['assigned_by' => $manager->id]);
        });
    }
}
