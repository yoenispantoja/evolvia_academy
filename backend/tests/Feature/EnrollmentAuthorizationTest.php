<?php

namespace Tests\Feature;

use App\Models\Enrollment;
use App\Models\User;
use Database\Seeders\DemoAcademySeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EnrollmentAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_owner_can_read_assigned_training(): void
    {
        $this->seed(DemoAcademySeeder::class);
        $enrollment = Enrollment::firstOrFail();
        $student = $enrollment->user;
        $this->actingAs($student)->getJson('/api/v1/enrollments')->assertOk()->assertJsonCount(1, 'data');
        $this->getJson('/api/v1/enrollments/'.$enrollment->id)->assertOk()->assertJsonCount(6, 'data.program.courses.0.modules');
        $other = User::factory()->create();
        $other->forceFill(['status' => 'active'])->save();
        $this->actingAs($other)->getJson('/api/v1/enrollments/'.$enrollment->id)->assertForbidden();
        $this->getJson('/api/v1/enrollments')->assertJsonCount(0, 'data');
    }

    public function test_seed_is_idempotent_and_students_cannot_access_administration(): void
    {
        $this->seed(DemoAcademySeeder::class);
        $this->seed(DemoAcademySeeder::class);
        $this->assertDatabaseCount('enrollments', 1);
        $this->assertDatabaseCount('modules', 6);
        $student = User::where('email', 'demo.student@evolvia.test')->firstOrFail();
        $this->assertFalse($student->canAccessPanel(Filament::getPanel('admin')));
        $this->assertFalse($student->can('users.manage'));
        $this->actingAs($student)->get('/admin')->assertForbidden();
    }
}
