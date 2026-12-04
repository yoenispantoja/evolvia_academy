<?php

namespace Tests\Feature;

use App\Models\Enrollment;
use App\Models\ProgramVersion;
use App\Models\User;
use App\Services\CreateProgramDraft;
use Database\Seeders\DemoAcademySeeder;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProgramDraftTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_can_copy_published_curriculum_without_changing_assignments(): void
    {
        $this->seed(DemoAcademySeeder::class);
        $this->actingAs(User::where('email', 'demo.manager@evolvia.test')->firstOrFail());
        $source = ProgramVersion::with('courses.modules.lessons')->firstOrFail();
        $assignments = Enrollment::pluck('program_version_id', 'id')->all();
        $draft = app(CreateProgramDraft::class)->from($source);
        $this->assertNull($draft->published_at);
        $this->assertSame($source->version + 1, $draft->version);
        $this->assertSame($source->courses->count(), $draft->courses->count());
        $oldModules = $source->courses->flatMap->modules;
        $newModules = $draft->courses->flatMap->modules;
        $this->assertSame($oldModules->pluck('name')->all(), $newModules->pluck('name')->all());
        $this->assertNotSame($oldModules->first()->id, $newModules->first()->id);
        $this->assertSame($oldModules->first()->lessons->count(), $newModules->first()->lessons->count());
        $newModules->first()->update(['name' => 'Editable module']);
        $this->assertNotSame('Editable module', $oldModules->first()->fresh()->name);
        $this->assertSame($assignments, Enrollment::pluck('program_version_id', 'id')->all());
        $second = app(CreateProgramDraft::class)->from($source);
        $this->assertSame($draft->version + 1, $second->version);
    }

    public function test_students_cannot_create_draft_copies(): void
    {
        $this->seed(DemoAcademySeeder::class);
        $this->actingAs(User::where('email', 'demo.student@evolvia.test')->firstOrFail());
        $this->expectException(AuthorizationException::class);
        app(CreateProgramDraft::class)->from(ProgramVersion::firstOrFail());
    }
}
