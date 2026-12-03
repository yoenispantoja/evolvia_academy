<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\Material;
use App\Models\Module;
use App\Models\ProgramVersion;
use App\Models\TrainingProgram;
use App\Models\User;
use Database\Seeders\DemoAcademySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LearningTrackingTest extends TestCase
{
    use RefreshDatabase;

    private Enrollment $enrollment;

    private Lesson $video;

    private Lesson $document;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DemoAcademySeeder::class);
        $this->travelTo(now()->startOfSecond());
        $student = User::where('email', 'demo.student@evolvia.test')->firstOrFail();
        $manager = User::where('email', 'demo.manager@evolvia.test')->firstOrFail();
        $version = ProgramVersion::create(['training_program_id' => TrainingProgram::firstOrFail()->id, 'version' => 2, 'name' => 'Tracking', 'description' => 'Test']);
        $course = Course::create(['program_version_id' => $version->id, 'name' => 'Course']);
        $module = Module::create(['course_id' => $course->id, 'name' => 'Module']);
        $material = new Material;
        $material->forceFill(['name' => 'Video', 'kind' => 'video', 'path' => 'materials/test.mp4', 'mime_type' => 'video/mp4', 'size_bytes' => 100, 'duration_seconds' => 100, 'created_by' => $manager->id])->saveQuietly();
        $this->video = Lesson::create(['module_id' => $module->id, 'name' => 'Video', 'type' => 'video', 'material_id' => $material->id, 'minimum_video_percent' => 95]);
        $this->document = Lesson::create(['module_id' => $module->id, 'name' => 'Reading', 'type' => 'html', 'content' => 'Read me', 'minimum_reading_seconds' => 10, 'minimum_scroll_percent' => 90]);
        $version->update(['published_at' => now()]);
        $this->enrollment = Enrollment::create(['user_id' => $student->id, 'program_version_id' => $version->id, 'assigned_by' => $manager->id]);
        $this->actingAs($student);
    }

    private function base(Lesson $lesson): string
    {
        return '/api/v1/enrollments/'.$this->enrollment->id.'/lessons/'.$lesson->id;
    }

    private function start(Lesson $lesson): string
    {
        return $this->postJson($this->base($lesson).'/sessions')->assertOk()->json('data.session_id');
    }

    private function event(Lesson $lesson, string $session, int $seq, float $pos, string $state, array $extra = [])
    {
        return $this->postJson($this->base($lesson).'/sessions/'.$session, array_merge(['sequence' => $seq, 'position' => $pos, 'state' => $state, 'scroll_percent' => 0], $extra));
    }

    public function test_watch_intervals_are_unique_and_position_is_restored(): void
    {
        $id = $this->start($this->video);
        $this->event($this->video, $id, 1, 0, 'playing')->assertOk();
        $this->travel(10)->seconds();
        $this->event($this->video, $id, 2, 10, 'paused')->assertOk()->assertJsonPath('data.watched_seconds', 10)->assertJsonPath('data.video_percent', 10);
        $this->event($this->video, $id, 2, 10, 'paused')->assertOk()->assertJsonPath('data.watched_seconds', 10);
        $this->event($this->video, $id, 3, 0, 'seeking')->assertOk();
        $this->event($this->video, $id, 4, 0, 'playing')->assertOk();
        $this->travel(10)->seconds();
        $this->event($this->video, $id, 5, 10, 'paused')->assertOk()->assertJsonPath('data.watched_seconds', 10);
        $new = $this->postJson($this->base($this->video).'/sessions')->assertOk()->assertJsonPath('data.progress.last_position', 10);
        $this->assertDatabaseCount('video_watch_intervals', 1);
    }

    public function test_seeking_to_end_cannot_complete_video_and_large_jumps_are_rejected_for_credit(): void
    {
        $id = $this->start($this->video);
        $this->event($this->video, $id, 1, 0, 'playing');
        $this->travel(1)->seconds();
        $this->event($this->video, $id, 2, 99, 'playing')->assertOk()->assertJsonPath('data.watched_seconds', 0)->assertJsonPath('data.completed_at', null);
        $this->event($this->video, $id, 3, 100, 'seeking')->assertOk()->assertJsonPath('data.watched_seconds', 0);
        $this->event($this->video, $id, 4, 100, 'paused')->assertOk()->assertJsonPath('data.completed_at', null);
    }

    public function test_video_objective_completes_only_at_its_configured_coverage(): void
    {
        $id = $this->start($this->video);
        $this->event($this->video, $id, 1, 0, 'playing');
        for ($i = 1; $i <= 10; $i++) {
            $this->travel(10)->seconds();
            $response = $this->event($this->video, $id, $i + 1, $i * 10, 'playing')->assertOk();
            if ($i < 10) {
                $response->assertJsonPath('data.completed_at', null);
            }
        }
        $response->assertJsonPath('data.video_percent', 100);
        $this->assertNotNull($response->json('data.completed_at'));
    }

    public function test_reading_needs_active_time_scroll_and_explicit_confirmation(): void
    {
        $id = $this->start($this->document);
        $this->event($this->document, $id, 1, 0, 'reading', ['scroll_percent' => 100]);
        $this->travel(2)->seconds();
        $this->event($this->document, $id, 2, 0, 'reading', ['scroll_percent' => 100, 'confirm_read' => true])->assertUnprocessable();
        $this->travel(9)->seconds();
        $response = $this->event($this->document, $id, 2, 0, 'reading', ['scroll_percent' => 100, 'confirm_read' => true])->assertOk();
        $this->assertNotNull($response->json('data.completed_at'));
    }

    public function test_idle_or_stale_documents_do_not_accumulate_active_time(): void
    {
        $id = $this->start($this->document);
        $this->event($this->document, $id, 1, 0, 'reading');
        $this->travel(40)->seconds();
        $this->event($this->document, $id, 2, 0, 'reading')->assertOk()->assertJsonPath('data.active_seconds', 0);
        $this->event($this->document, $id, 3, 0, 'idle');
        $this->travel(10)->seconds();
        $this->event($this->document, $id, 4, 0, 'reading')->assertOk()->assertJsonPath('data.active_seconds', 0);
    }

    public function test_other_students_cannot_read_content_or_submit_activity(): void
    {
        $id = $this->start($this->video);
        $other = User::factory()->create(['status' => 'active']);
        $this->actingAs($other);
        $this->getJson($this->base($this->video))->assertForbidden();
        $this->getJson($this->base($this->video).'/content')->assertForbidden();
        $this->event($this->video, $id, 1, 0, 'playing')->assertForbidden();
    }

    public function test_new_session_closes_old_sessions_and_out_of_order_events_do_not_count(): void
    {
        $id = $this->start($this->video);
        $this->event($this->video, $id, 2, 0, 'playing')->assertStatus(409);
        $this->start($this->document);
        $this->event($this->video, $id, 1, 0, 'playing')->assertStatus(409);
    }

    public function test_private_media_supports_range_requests(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('materials/test.mp4', '0123456789');
        $this->withHeader('Range', 'bytes=2-5')->get($this->base($this->video).'/content')->assertStatus(206)->assertHeader('Content-Range', 'bytes 2-5/10');
    }

    public function test_delayed_play_events_tolerate_network_jitter_without_unbounded_credit(): void
    {
        $id = $this->start($this->video);
        $this->travel(3)->seconds();
        $this->event($this->video, $id, 1, 0, 'playing');
        $this->travel(2)->seconds();
        $this->event($this->video, $id, 2, 5, 'playing')->assertOk()->assertJsonPath('data.watched_seconds', 5);
        $this->event($this->video, $id, 3, 50, 'playing')->assertOk()->assertJsonPath('data.watched_seconds',5);
    }
}
