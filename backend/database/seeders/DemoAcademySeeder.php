<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\Module;
use App\Models\ProgramVersion;
use App\Models\TrainingProgram;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DemoAcademySeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            throw new \RuntimeException('Demonstration data is restricted to local or test environments.');
        }
        $this->call(RolePermissionSeeder::class);
        DB::transaction(function (): void {
            $manager = User::firstOrCreate(['email' => 'demo.manager@evolvia.test'], ['name' => 'Demo Manager', 'password' => Str::random(40)]);
            $manager->forceFill(['status' => 'active', 'email_verified_at' => now()])->save();
            $manager->assignRole('manager');
            $student = User::firstOrCreate(['email' => 'demo.student@evolvia.test'], ['name' => 'Demo Student', 'password' => Str::random(40)]);
            $student->forceFill(['status' => 'active', 'email_verified_at' => now()])->save();
            $student->assignRole('student');
            $program = TrainingProgram::firstOrCreate(['slug' => 'aba-professional-onboarding-demo'], [
                'name' => 'ABA Professional Onboarding', 'description' => 'Fictional onboarding demonstration. Pending professional validation by Evolvia.',
                'status' => 'published', 'is_demo' => true, 'created_by' => $manager->id,
            ]);
            $version = ProgramVersion::firstOrCreate(['training_program_id' => $program->id, 'version' => 1], [
                'name' => $program->name, 'description' => $program->description, 'estimated_minutes' => 180,
                'objectives' => ['Explore the internal onboarding workflow.'],
                'certification_requirements' => ['minimum_video_percent' => 95, 'minimum_assessment_percent' => 80, 'manager_approval' => true],
            ]);
            if (! $version->published_at) {
                $course = Course::firstOrCreate(['program_version_id' => $version->id, 'position' => 1], ['name' => 'Getting Started at Evolvia']);
                foreach (['Welcome to Evolvia', 'Introduction to ABA', 'Professional Ethics', 'Intervention Fundamentals', 'Safety and Confidentiality', 'Final Assessment'] as $index => $name) {
                    $module = Module::firstOrCreate(['course_id' => $course->id, 'position' => $index + 1], ['name' => $name]);
                    Lesson::firstOrCreate(['module_id' => $module->id, 'position' => 1], [
                        'name' => $name.' — demonstration', 'type' => 'html', 'estimated_minutes' => 30,
                        'content' => 'Fictional demonstration material for software validation. This lesson requires review and replacement by authorized Evolvia professionals before real training use.',
                    ]);
                }
                $version->update(['published_at' => now()]);
            }
            Enrollment::firstOrCreate(['user_id' => $student->id, 'program_version_id' => $version->id], ['assigned_by' => $manager->id]);
        });
    }
}
