import { inject, Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { firstValueFrom } from 'rxjs';
import { ApiData } from '../auth/auth';
export interface LessonSummary {
  id: number;
  name: string;
  type: string;
  estimated_minutes: number;
  progress?: LessonProgress;
}
export interface LearningModule {
  id: number;
  name: string;
  lessons: LessonSummary[];
}
export interface Enrollment {
  learning_progress?: {
    required_lessons: number;
    completed_required_lessons: number;
    percent: number;
    learning_objectives_met: boolean;
  };
  id: number;
  status: string;
  assigned_at: string;
  completed_at: string | null;
  program: {
    id: number;
    name: string;
    description: string;
    version: number;
    estimated_minutes: number;
    is_demo: boolean;
    courses?: { id: number; name: string; modules: LearningModule[] }[];
  };
}
@Injectable({ providedIn: 'root' })
export class Learning {
  private readonly http = inject(HttpClient);
  list(): Promise<ApiData<Enrollment[]>> {
    return firstValueFrom(this.http.get<ApiData<Enrollment[]>>('/api/v1/enrollments'));
  }
  lesson(enrollment: string, lesson: string): Promise<ApiData<LearningLesson>> {
    return firstValueFrom(
      this.http.get<ApiData<LearningLesson>>(`/api/v1/enrollments/${enrollment}/lessons/${lesson}`),
    );
  }
  start(enrollment: string, lesson: string): Promise<ApiData<LearningSession>> {
    return firstValueFrom(
      this.http.post<ApiData<LearningSession>>(
        `/api/v1/enrollments/${enrollment}/lessons/${lesson}/sessions`,
        {},
      ),
    );
  }
  event(
    enrollment: string,
    lesson: string,
    session: string,
    event: LearningEvent,
  ): Promise<ApiData<LessonProgress>> {
    return firstValueFrom(
      this.http.post<ApiData<LessonProgress>>(
        `/api/v1/enrollments/${enrollment}/lessons/${lesson}/sessions/${session}`,
        event,
      ),
    );
  }
  get(id: string): Promise<ApiData<Enrollment>> {
    return firstValueFrom(
      this.http.get<ApiData<Enrollment>>(`/api/v1/enrollments/${encodeURIComponent(id)}`),
    );
  }
}

export interface LessonProgress {
  last_position: number;
  watched_seconds: number;
  active_seconds: number;
  scroll_percent: number;
  video_percent: number | null;
  completed_at: string | null;
  can_confirm_read: boolean;
}
export interface LearningLesson {
  id: number;
  name: string;
  kind: 'video' | 'pdf' | 'html';
  content: string | null;
  material_name: string | null;
  media_url: string | null;
  duration_seconds: number | null;
  minimum_video_percent: number;
  minimum_reading_seconds: number;
  minimum_scroll_percent: number;
  progress: LessonProgress;
}
export interface LearningSession {
  session_id: string;
  sequence: number;
  progress: LessonProgress;
}
export interface LearningEvent {
  sequence: number;
  position: number;
  state: 'playing' | 'paused' | 'seeking' | 'reading' | 'idle';
  scroll_percent: number;
  confirm_read?: boolean;
}
