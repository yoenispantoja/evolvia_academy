<?php

namespace Tests\Feature;

use App\Filament\Widgets\AcademyStats;
use App\Filament\Widgets\PeopleStats;
use App\Filament\Widgets\RecentEnrollments;
use App\Models\User;
use Database\Seeders\DemoAcademySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPresentationTest extends TestCase
{
    use RefreshDatabase;

    public function test_authorized_admin_can_render_the_dashboard_and_all_resource_pages(): void
    {
        $this->withoutVite();
        $this->seed(DemoAcademySeeder::class);
        $admin = User::factory()->create(['status' => 'active']);
        $admin->assignRole('super_administrator');
        $this->actingAs($admin);
        $this->get('/admin')->assertOk()->assertSee('Manage people')->assertSee('Recent training assignments');
        foreach (['users', 'enrollments', 'training-programs', 'program-versions', 'courses', 'modules', 'lessons'] as $path) {
            $this->get('/admin/'.$path)->assertOk();
            $this->get('/admin/'.$path.'/create')->assertOk();
        }
    }

    public function test_instructors_cannot_see_organization_metrics_or_training_assignments(): void
    {
        $this->withoutVite();
        $this->seed(DemoAcademySeeder::class);
        $instructor = User::factory()->create(['status' => 'active']);
        $instructor->assignRole('instructor');
        $this->actingAs($instructor);
        $this->assertFalse(AcademyStats::canView());
        $this->assertFalse(PeopleStats::canView());
        $this->assertFalse(RecentEnrollments::canView());
        $this->get('/admin/users')->assertForbidden();
    }
}
