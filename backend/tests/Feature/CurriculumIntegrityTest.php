<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\User;
use Database\Seeders\DemoAcademySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class CurriculumIntegrityTest extends TestCase
{
    use RefreshDatabase;

    public function test_published_lessons_cannot_be_changed(): void
    {
        $this->seed(DemoAcademySeeder::class);
        $lesson = Lesson::firstOrFail();
        $this->expectException(ValidationException::class);
        $lesson->update(['content' => 'Changed after publication']);
    }

    public function test_new_courses_cannot_be_added_to_a_published_version(): void
    {
        $this->seed(DemoAcademySeeder::class);
        $this->expectException(ValidationException::class);
        Course::create(['program_version_id' => Course::firstOrFail()->program_version_id, 'name' => 'Late addition']);
    }

    public function test_manager_cannot_edit_other_staff_or_manage_roles(): void
    {
        $this->seed(DemoAcademySeeder::class);
        $manager = User::where('email', 'demo.manager@evolvia.test')->firstOrFail();
        $staff = User::factory()->create();
        $staff->assignRole('super_administrator');
        $this->assertFalse(Gate::forUser($manager)->allows('update', $staff));
        $this->assertFalse($manager->can('roles.manage'));
        $this->assertTrue(Gate::forUser($manager)->allows('update', User::where('email', 'demo.student@evolvia.test')->firstOrFail()));
    }

    public function test_unapproved_students_cannot_be_enrolled(): void
    {
        $this->seed(DemoAcademySeeder::class);
        $existing = Enrollment::firstOrFail();
        $student = User::factory()->create();
        $student->assignRole('student');
        $this->expectException(ValidationException::class);
        Enrollment::create(['user_id' => $student->id, 'program_version_id' => $existing->program_version_id, 'assigned_by' => $existing->assigned_by]);
    }
}
