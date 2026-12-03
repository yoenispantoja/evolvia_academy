import { Icon } from '../../../shared/components/icon/icon';
import { ChangeDetectionStrategy, Component, computed, inject, signal } from '@angular/core';
import { RouterLink } from '@angular/router';
import { Auth } from '../../../core/auth/auth';
import { Enrollment, Learning, LessonSummary } from '../../../core/services/learning';
@Component({
  selector: 'app-dashboard',
  imports: [Icon, RouterLink],
  templateUrl: './dashboard.html',
  changeDetection: ChangeDetectionStrategy.OnPush,
})
export class Dashboard {
  readonly auth = inject(Auth);
  private readonly learning = inject(Learning);
  readonly enrollments = signal<Enrollment[]>([]);
  readonly loading = signal(false);
  readonly error = signal('');
  readonly notice = signal('');
  readonly firstName = computed(() => this.auth.user()?.name.split(' ')[0] ?? 'there');
  readonly eligible = computed(
    () =>
      this.auth.user()?.email_verified &&
      !['pending_approval', 'suspended', 'not_qualified'].includes(
        this.auth.user()?.status ?? 'pending_approval',
      ),
  );
  readonly completed = computed(() => this.enrollments().filter((e) => e.completed_at).length);
  readonly current = computed(
    () =>
      this.enrollments().find((e) =>
        this.lessonList(e).some(
          (l) =>
            !l.progress?.completed_at &&
            ((l.progress?.last_position ?? 0) > 0 || (l.progress?.active_seconds ?? 0) > 0),
        ),
      ) ??
      this.enrollments().find((e) => !e.learning_progress?.learning_objectives_met) ??
      this.enrollments()[0] ??
      null,
  );
  readonly otherPrograms = computed(() =>
    this.enrollments().filter((item) => item.id !== this.current()?.id),
  );
  readonly nextLesson = computed(() => {
    const e = this.current();
    return e ? this.nextFor(e) : null;
  });
  lessonList(e: Enrollment): LessonSummary[] {
    return e.program.courses?.flatMap((c) => c.modules.flatMap((m) => m.lessons)) ?? [];
  }
  nextFor(e: Enrollment): LessonSummary | null {
    const lessons = this.lessonList(e);
    return (
      lessons.find(
        (l) =>
          !l.progress?.completed_at &&
          ((l.progress?.last_position ?? 0) > 0 || (l.progress?.active_seconds ?? 0) > 0),
      ) ??
      lessons.find((l) => !l.progress?.completed_at) ??
      lessons[0] ??
      null
    );
  }
  constructor() {
    if (this.eligible()) void this.load();
  }
  async load(): Promise<void> {
    this.loading.set(true);
    this.error.set('');
    try {
      const list = (await this.learning.list()).data;
      const details = await Promise.all(list.map((item) => this.learning.get(String(item.id))));
      this.enrollments.set(details.map((result) => result.data));
    } catch {
      this.error.set('We could not load your learning. Please try again.');
    } finally {
      this.loading.set(false);
    }
  }
  async refresh(): Promise<void> {
    try {
      await this.auth.refresh();
      if (this.eligible()) await this.load();
    } catch {
      this.error.set('Unable to refresh your account.');
    }
  }
  async verify(): Promise<void> {
    try {
      await this.auth.resendVerification();
      this.notice.set('Verification email requested. Check your inbox.');
    } catch {
      this.error.set('Unable to send the email. Please try again later.');
    }
  }
}
