<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BackendNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_entry_points_redirect_to_canonical_admin_routes(): void
    {
        $this->get('/')->assertRedirect('/admin');
        foreach (['/user', '/users', '/admin/user'] as $path) {
            $this->get($path)->assertRedirect('/admin/users');
        }
        $this->get('/admin/users')->assertRedirect('/admin/login');
    }

    public function test_student_denied_admin_access_has_a_safe_way_to_switch_accounts(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $student = User::factory()->create(['status' => 'active']);
        $student->assignRole('student');
        $this->actingAs($student)->get('/admin/users')->assertForbidden()
            ->assertSee('Sign in with another account')->assertSee('Go to my learning');
        $this->post('/switch-account')->assertRedirect('/admin/login');
        $this->assertGuest();
        $this->get('/admin/login')->assertOk()->assertSee('favicon-32x32.png');
    }

    public function test_manager_can_manage_students_but_cannot_edit_an_administrator(): void
    {
        $this->withoutVite();
        $this->seed(RolePermissionSeeder::class);
        $manager = User::factory()->create(['status' => 'active']);
        $manager->assignRole('manager');
        $student = User::factory()->create(['status' => 'active']);
        $student->assignRole('student');
        $admin = User::factory()->create(['status' => 'active']);
        $admin->assignRole('super_administrator');
        $this->actingAs($manager)->get('/admin/users')->assertOk();
        $this->get('/admin/users/'.$student->id.'/edit')->assertOk();
        $this->get('/admin/users/'.$admin->id.'/edit')->assertForbidden()
            ->assertSee('Go to administration');
    }

    public function test_missing_pages_offer_real_recovery_links(): void
    {
        $this->get('/missing-page')->assertNotFound()->assertSee('Page not found')
            ->assertSee('Go to administration')->assertSee('Go to my learning');
    }
}
