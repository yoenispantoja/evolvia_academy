<?php

namespace App\Services;

use App\Models\Enrollment;
use App\Models\LearningSession;
use App\Models\Lesson;
use App\Models\LessonProgress;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LearningTracker
{
    public function start(Enrollment $enrollment, Lesson $lesson): array
    {
        return DB::transaction(function () use ($enrollment, $lesson): array {
            $enrollment = Enrollment::whereKey($enrollment->id)->lockForUpdate()->firstOrFail();
            LearningSession::whereIn('lesson_progress_id', LessonProgress::where('enrollment_id', $enrollment->id)->select('id'))->whereNull('closed_at')->update(['closed_at' => now()]);
            $progress = LessonProgress::firstOrCreate(['enrollment_id' => $enrollment->id, 'lesson_id' => $lesson->id], ['opened_at' => now(), 'last_activity_at' => now()]);
            $progress->refresh();
            $session = LearningSession::create(['id' => (string) Str::uuid(), 'lesson_progress_id' => $progress->id, 'heartbeat_at' => now(), 'last_position' => $progress->last_position]);
            if (! $enrollment->started_at) {
                $enrollment->update(['started_at' => now(), 'status' => 'in_progress']);
            }

            return ['session_id' => $session->id, 'sequence' => 0, 'progress' => $this->summary($progress, $lesson)];
        });
    }

    public function event(Enrollment $enrollment, Lesson $lesson, string $sessionId, array $data): array
    {
        return DB::transaction(function () use ($enrollment, $lesson, $sessionId, $data): array {
            Enrollment::whereKey($enrollment->id)->lockForUpdate()->firstOrFail();
            $progress = LessonProgress::where('enrollment_id', $enrollment->id)->where('lesson_id', $lesson->id)->lockForUpdate()->firstOrFail();
            $session = LearningSession::whereKey($sessionId)->where('lesson_progress_id', $progress->id)->lockForUpdate()->firstOrFail();
            abort_if($session->closed_at !== null, 409, 'This learning session was replaced. Reopen this lesson to continue.');
            if ($data['sequence'] <= $session->sequence) {
                return $this->summary($progress, $lesson);
            }
            abort_unless($data['sequence'] === $session->sequence + 1, 409, 'Learning events must be sent in sequence.');
            $elapsed = max(0, now()->getTimestampMs() - $session->heartbeat_at->getTimestampMs()) / 1000;
            $validGap = $elapsed <= config('learning.max_heartbeat_gap_seconds');
            $position = (float) $data['position'];
            $kind = $lesson->material?->kind ?? 'html';
            if ($kind === 'video') {
                $duration = $lesson->material->duration_seconds;
                if ($position > $duration + 0.5) {
                    throw ValidationException::withMessages(['position' => 'Position exceeds the duration of this video.']);
                }
                $position = min($position, $duration);
                $delta = $position - $session->last_position;
                // Carry a server-time budget across heartbeats so network jitter does not discard legitimate playback.
                // The small borrowing allowance is also capped by total server-observed session time.
                $rate = config('learning.maximum_playback_rate');
                $budget = $validGap && $session->state === 'playing' ? (float) $session->playback_budget_seconds + $elapsed * $rate : 0;
                $sessionAge = max(0, now()->getTimestampMs() - $session->created_at->getTimestampMs()) / 1000;
                if ($validGap && $session->state === 'playing' && $data['state'] !== 'seeking' && $delta > 0
                    && $delta <= $budget + 3 && $delta <= config('learning.max_heartbeat_gap_seconds') * $rate
                    && (float) $session->credited_seconds + $delta <= $sessionAge * $rate) {
                    $this->mergeInterval($progress, $session->last_position, $position);
                    $progress->active_seconds += min($elapsed, $delta);
                    $budget -= $delta;
                    $session->credited_seconds = (float) $session->credited_seconds + $delta;
                }
                $session->playback_budget_seconds = $data['state'] === 'playing' ? min(10, $budget) : 0;
                $progress->last_position = $position;
                if ($progress->watched_seconds / $duration * 100 >= $lesson->minimum_video_percent) {
                    $progress->completed_at ??= now();
                }
            } else {
                if ($validGap && $session->state === 'reading' && $data['state'] === 'reading') {
                    $progress->active_seconds += $elapsed;
                }
                if ($data['state'] === 'reading') {
                    $progress->scroll_percent = max($progress->scroll_percent, (float) ($data['scroll_percent'] ?? 0));
                }
                if ($data['confirm_read'] ?? false) {
                    if ($progress->active_seconds < $lesson->minimum_reading_seconds || $progress->scroll_percent < $lesson->minimum_scroll_percent) {
                        throw ValidationException::withMessages(['confirm_read' => 'Consult the document for the required time and reach the required scroll position before confirming.']);
                    }
                    $progress->completed_at ??= now();
                }
            }
            $session->update(['sequence' => $data['sequence'], 'last_position' => $position, 'state' => $data['state'], 'heartbeat_at' => now()]);
            $progress->last_activity_at = now();
            $progress->save();

            return $this->summary($progress, $lesson);
        });
    }

    private function mergeInterval(LessonProgress $progress, float $start, float $end): void
    {
        $rows = DB::table('video_watch_intervals')->where('lesson_progress_id', $progress->id)->orderBy('start_seconds')->get()->map(fn ($row) => [(float) $row->start_seconds, (float) $row->end_seconds])->all();
        $rows[] = [$start, $end];
        usort($rows, fn ($a, $b) => $a[0] <=> $b[0]);
        $merged = [];
        foreach ($rows as $row) {
            $last = count($merged) - 1;
            if ($last >= 0 && $row[0] <= $merged[$last][1]) {
                $merged[$last][1] = max($merged[$last][1], $row[1]);
            } else {
                $merged[] = $row;
            }
        }
        DB::table('video_watch_intervals')->where('lesson_progress_id', $progress->id)->delete();
        foreach ($merged as [$a,$b]) {
            DB::table('video_watch_intervals')->insert(['lesson_progress_id' => $progress->id, 'start_seconds' => round($a, 3), 'end_seconds' => round($b, 3)]);
        }
        $progress->watched_seconds = round(array_sum(array_map(fn ($range) => $range[1] - $range[0], $merged)), 3);
    }

    public function summary(?LessonProgress $p, Lesson $lesson): array
    {
        $kind = $lesson->material?->kind ?? 'html';
        $duration = $lesson->material?->duration_seconds;

        return ['last_position' => $p?->last_position ?? 0, 'watched_seconds' => $p?->watched_seconds ?? 0, 'active_seconds' => $p?->active_seconds ?? 0, 'scroll_percent' => $p?->scroll_percent ?? 0, 'video_percent' => $duration ? min(100, round(($p?->watched_seconds ?? 0) / $duration * 100, 1)) : null, 'completed_at' => $p?->completed_at?->toIso8601String(), 'can_confirm_read' => $kind !== 'video' && ($p?->active_seconds ?? 0) >= $lesson->minimum_reading_seconds && ($p?->scroll_percent ?? 0) >= $lesson->minimum_scroll_percent];
    }
}
