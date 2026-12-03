<?php

namespace App\Http\Controllers;

use App\Http\Requests\LearningEventRequest;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Services\LearningAccess;
use App\Services\LearningTracker;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class LearningController extends Controller
{
    public function __construct(private LearningAccess $access, private LearningTracker $tracker) {}

    public function show(Enrollment $enrollment, Lesson $lesson): array
    {
        $this->access->authorize($enrollment, $lesson);
        $p = LessonProgress::where('enrollment_id', $enrollment->id)->where('lesson_id', $lesson->id)->first();

        return ['data' => ['id' => $lesson->id, 'name' => $lesson->name, 'kind' => $lesson->material?->kind ?? 'html', 'content' => $lesson->content, 'material_name' => $lesson->material?->name, 'media_url' => $lesson->material ? '/api/v1/enrollments/'.$enrollment->id.'/lessons/'.$lesson->id.'/content' : null, 'duration_seconds' => $lesson->material?->duration_seconds, 'minimum_video_percent' => $lesson->minimum_video_percent, 'minimum_reading_seconds' => $lesson->minimum_reading_seconds, 'minimum_scroll_percent' => $lesson->minimum_scroll_percent, 'progress' => $this->tracker->summary($p, $lesson)]];
    }

    public function content(Enrollment $enrollment, Lesson $lesson): BinaryFileResponse
    {
        $this->access->authorize($enrollment, $lesson);
        abort_unless($lesson->material, 404);
        $disk = Storage::disk('local');
        abort_unless($disk->exists($lesson->material->path), 404);

        return response()->file($disk->path($lesson->material->path), ['Content-Type' => $lesson->material->mime_type, 'Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff']);
    }

    public function start(Enrollment $enrollment, Lesson $lesson): array
    {
        $this->access->authorize($enrollment, $lesson);

        return ['data' => $this->tracker->start($enrollment, $lesson)];
    }

    public function event(LearningEventRequest $request, Enrollment $enrollment, Lesson $lesson, string $session): array
    {
        $this->access->authorize($enrollment, $lesson);

        return ['data' => $this->tracker->event($enrollment, $lesson, $session, $request->validated())];
    }
}
