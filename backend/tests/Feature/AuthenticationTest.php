<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        $this->withHeaders(['Origin' => 'http://localhost:4200', 'Accept' => 'application/json']);
    }

    public function test_registration_stays_pending_and_cannot_self_assign_privileges(): void
    {
        Notification::fake();
        $this->postJson('/api/v1/auth/register', [
            'name' => 'Applicant', 'email' => 'applicant@example.test', 'password' => 'SafePassword123!',
            'password_confirmation' => 'SafePassword123!', 'status' => 'qualified', 'roles' => ['super_administrator'],
        ])->assertCreated()->assertJsonPath('data.status', 'pending_approval')->assertJsonPath('data.roles.0', 'student')->assertJsonMissingPath('data.password');
        $user = User::where('email', 'applicant@example.test')->firstOrFail();
        $this->assertFalse($user->hasRole('super_administrator'));
        Notification::assertSentTo($user, VerifyEmail::class);
        $this->getJson('/api/v1/enrollments')->assertForbidden();
    }

    public function test_login_logout_and_profile_require_a_real_session(): void
    {
        $user = User::factory()->create(['password' => 'SafePassword123!']);
        $this->postJson('/api/v1/auth/login', ['email' => $user->email, 'password' => 'wrong'])->assertUnprocessable();
        $this->postJson('/api/v1/auth/login', ['email' => $user->email, 'password' => 'SafePassword123!'])->assertOk();
        $this->getJson('/api/v1/profile')->assertOk()->assertJsonPath('data.id', $user->id);
        $this->postJson('/api/v1/auth/logout')->assertOk();
        $this->app['auth']->forgetGuards();
        $this->getJson('/api/v1/profile')->assertUnauthorized();
    }

    public function test_suspended_account_cannot_log_in(): void
    {
        $user = User::factory()->create(['password' => 'SafePassword123!']);
        $user->forceFill(['status' => 'suspended'])->save();
        $this->postJson('/api/v1/auth/login', ['email' => $user->email, 'password' => 'SafePassword123!'])->assertForbidden();
        $this->getJson('/api/v1/profile')->assertUnauthorized();
    }

    public function test_registration_rejects_weak_passwords(): void
    {
        $this->postJson('/api/v1/auth/register', ['name' => 'A', 'email' => 'a@example.test', 'password' => 'short', 'password_confirmation' => 'short'])->assertUnprocessable();
        $this->assertDatabaseCount('users', 0);
    }

    public function test_session_login_does_not_depend_on_origin_or_referer_headers(): void
    {
        $this->flushHeaders();
        config(['sanctum.stateful' => []]);
        $user = User::factory()->create(['password' => 'SafePassword123!']);
        $this->postJson('/api/v1/auth/login', ['email' => $user->email, 'password' => 'SafePassword123!'])->assertOk();
        $this->getJson('/api/v1/profile')->assertOk()->assertJsonPath('data.id', $user->id);
        $this->postJson('/api/v1/auth/logout')->assertOk();
    }

    public function test_session_authentication_keeps_csrf_protection_enabled(): void
    {
        $this->app->instance('env', 'local');
        $this->postJson('/api/v1/auth/login', ['email' => 'someone@example.test', 'password' => 'wrong'])->assertStatus(419);
    }
}
