<?php

namespace App\Http\Resources;

use App\Services\LearningTracker;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EnrollmentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id, 'status' => $this->status,
            'assigned_at' => $this->created_at, 'completed_at' => $this->completed_at,
            'learning_progress' => $this->when($this->programVersion->relationLoaded('courses'), fn () => $this->learningSummary()),
            'program' => [
                'id' => $this->programVersion->id, 'name' => $this->programVersion->name,
                'description' => $this->programVersion->description,
                'version' => $this->programVersion->version,
                'estimated_minutes' => $this->programVersion->estimated_minutes,
                'is_demo' => $this->programVersion->trainingProgram->is_demo,
                'courses' => $this->when($this->programVersion->relationLoaded('courses'), fn () => $this->programVersion->courses->map(fn ($course) => [
                    'id' => $course->id, 'name' => $course->name,
                    'modules' => $course->modules->map(fn ($module) => [
                        'id' => $module->id, 'name' => $module->name,
                        'lessons' => $module->lessons->map(fn ($lesson) => ['id' => $lesson->id, 'name' => $lesson->name, 'type' => $lesson->type, 'estimated_minutes' => $lesson->estimated_minutes, 'progress' => app(LearningTracker::class)->summary($this->progress->firstWhere('lesson_id', $lesson->id), $lesson)]),
                    ]),
                ])),
            ],
        ];
    }

    private function learningSummary(): array
    {
        $lessons = $this->programVersion->courses->flatMap(fn ($course) => $course->modules->where('required', true)->flatMap(fn ($module) => $module->lessons->where('required', true)));
        $total = $lessons->count();
        $done = $this->progress->whereNotNull('completed_at')->whereIn('lesson_id', $lessons->pluck('id'))->count();

        return ['required_lessons' => $total, 'completed_required_lessons' => $done, 'percent' => $total ? round($done / $total * 100, 1) : 0, 'learning_objectives_met' => $total > 0 && $done === $total];
    }
}
