import { LessonOutline } from '../lesson-outline/lesson-outline';
import {
  ChangeDetectionStrategy,
  Component,
  ElementRef,
  OnDestroy,
  computed,
  inject,
  signal,
  viewChild,
} from '@angular/core';
import { ActivatedRoute, RouterLink } from '@angular/router';
import { HttpErrorResponse } from '@angular/common/http';
import { Subscription } from 'rxjs';
import {
  Enrollment,
  Learning,
  LearningEvent,
  LearningLesson,
  LessonProgress,
} from '../../../core/services/learning';
import { Icon } from '../../../shared/components/icon/icon';
import { PdfViewer } from '../../../shared/components/pdf-viewer/pdf-viewer';
@Component({
  selector: 'app-workspace',
  imports: [RouterLink, Icon, PdfViewer, LessonOutline],
  templateUrl: './workspace.html',
  changeDetection: ChangeDetectionStrategy.OnPush,
})
export class Workspace implements OnDestroy {
  private readonly api = inject(Learning);
  private readonly route = inject(ActivatedRoute);
  readonly lesson = signal<LearningLesson | null>(null);
  readonly enrollment = signal<Enrollment | null>(null);
  readonly progress = signal<LessonProgress | null>(null);
  readonly loading = signal(true);
  readonly programId = signal('');
  retry(): void {
    void this.open(
      this.route.snapshot.paramMap.get('id') ?? '',
      this.route.snapshot.paramMap.get('lesson') ?? '',
    );
  }
  readonly error = signal('');
  readonly saving = signal(false);
  readonly saved = signal('');
  readonly documentReady = signal(false);
  readonly lessonTitle = viewChild<ElementRef<HTMLHeadingElement>>('lessonTitle');
  readonly player = viewChild<ElementRef<HTMLVideoElement>>('player');
  readonly reader = viewChild<ElementRef<HTMLDivElement>>('reader');
  readonly lessons = computed(
    () =>
      this.enrollment()?.program.courses?.flatMap((c) => c.modules.flatMap((m) => m.lessons)) ?? [],
  );
  readonly completed = computed(
    () => this.progress()?.completed_at !== null && !!this.progress()?.completed_at,
  );
  toggleOutline(): void {
    this.focusMode.set(false);
    this.outlineOpen.update((value) => !value);
  }
  readonly outlineOpen = signal(false);
  readonly focusMode = signal(false);
  readonly currentIndex = computed(() =>
    this.lessons().findIndex((entry) => entry.id === this.lesson()?.id),
  );
  readonly previous = computed(() => this.lessons()[this.currentIndex() - 1] ?? null);
  readonly next = computed(() => this.lessons()[this.currentIndex() + 1] ?? null);
  private enrollmentId = '';
  private lessonId = '';
  private session = '';
  private sequence = 0;
  private queue: Promise<void> = Promise.resolve();
  private dead = false;
  private generation = 0;
  private lastPulse = 0;
  private scroll = 0;
  private readonly subscription: Subscription;
  private readonly timer: ReturnType<typeof setInterval>;
  constructor() {
    this.subscription = this.route.paramMap.subscribe(
      (params) => void this.open(params.get('id') ?? '', params.get('lesson') ?? ''),
    );
    this.timer = setInterval(() => {
      if (this.documentReady()) void this.report(this.readingState());
    }, 5000);
    document.addEventListener('visibilitychange', this.visibility);
    window.addEventListener('pagehide', this.pagehide);
  }
  private async open(enrollment: string, lesson: string): Promise<void> {
    const generation = ++this.generation;
    this.player()?.nativeElement.pause();
    await this.queue;
    this.session = '';
    this.programId.set(enrollment);
    this.lesson.set(null);
    this.loading.set(true);
    this.error.set('');
    this.documentReady.set(false);
    this.scroll = 0;
    try {
      const [detail, course] = await Promise.all([
        this.api.lesson(enrollment, lesson),
        this.api.get(enrollment),
      ]);
      if (generation !== this.generation || this.dead) return;
      const session = await this.api.start(enrollment, lesson);
      if (generation !== this.generation || this.dead) return;
      this.enrollmentId = enrollment;
      this.lessonId = lesson;
      this.session = session.data.session_id;
      this.sequence = 0;
      this.lesson.set(detail.data);
      this.enrollment.set(course.data);
      this.progress.set(session.data.progress);
      this.scroll = session.data.progress.scroll_percent;
      this.lastPulse = performance.now();
    } catch (e) {
      this.error.set(this.message(e));
    } finally {
      if (generation === this.generation) {
        this.loading.set(false);
        if (this.lesson())
          setTimeout(() => this.lessonTitle()?.nativeElement.focus({ preventScroll: true }));
      }
    }
  }
  private message(e: unknown): string {
    if (e instanceof HttpErrorResponse && e.status === 429)
      return 'Too many lesson requests. Wait a minute, then reopen this lesson.';
    return e instanceof HttpErrorResponse
      ? Object.values(e.error?.errors ?? {})
          .flat()
          .join(' ') ||
          e.error?.message ||
          'Unable to save learning activity. Please reopen this lesson.'
      : 'Unable to load this lesson. Please try again.';
  }
  format(seconds: number): string {
    const s = Math.floor(seconds);
    return `${Math.floor(s / 60)}:${String(s % 60).padStart(2, '0')}`;
  }
  metadata(): void {
    const video = this.player()?.nativeElement;
    if (video)
      video.currentTime = Math.min(this.progress()?.last_position ?? 0, video.duration || 0);
  }
  videoState(state: LearningEvent['state']): void {
    void this.report(document.hidden ? 'paused' : state);
  }
  tick(): void {
    if (performance.now() - this.lastPulse >= 5000) {
      this.lastPulse = performance.now();
      this.videoState('playing');
    }
  }
  seeked(): void {
    this.videoState(this.player()?.nativeElement.paused ? 'paused' : 'playing');
  }
  rate(): void {
    const video = this.player()?.nativeElement;
    if (video && video.playbackRate > 1.5) video.playbackRate = 1.5;
  }
  mediaError(): void {
    this.error.set('The video could not be loaded. Check the file format or contact your manager.');
  }
  ready(): void {
    this.documentReady.set(true);
    setTimeout(() => {
      this.measureScroll();
      void this.report(this.readingState());
    });
  }
  measureScroll(): void {
    const el = this.reader()?.nativeElement;
    if (el)
      this.scroll = Math.max(
        this.scroll,
        el.scrollHeight <= el.clientHeight + 2
          ? 100
          : Math.min(100, (el.scrollTop / (el.scrollHeight - el.clientHeight)) * 100),
      );
  }
  private readingState(): LearningEvent['state'] {
    return !document.hidden && document.hasFocus() ? 'reading' : 'idle';
  }
  confirm(): void {
    void this.report(this.readingState(), true);
  }
  private report(state: LearningEvent['state'], confirm = false): Promise<void> {
    if (!this.session) return Promise.resolve();
    const session = this.session;
    const enrollment = this.enrollmentId;
    const lesson = this.lessonId;
    const position = this.player()?.nativeElement.currentTime ?? 0;
    const scroll = this.scroll;
    this.queue = this.queue.then(async () => {
      if (this.dead || session !== this.session) return;
      this.saving.set(true);
      try {
        const result = await this.api.event(enrollment, lesson, session, {
          sequence: this.sequence + 1,
          position,
          state,
          scroll_percent: scroll,
          confirm_read: confirm,
        });
        this.sequence++;
        if (session === this.session) {
          this.progress.set(result.data);
          this.saved.set('Progress saved');
          this.error.set('');
        }
      } catch (e) {
        if (session === this.session) this.error.set(this.message(e));
      } finally {
        this.saving.set(false);
      }
    });
    return this.queue;
  }
  private readonly visibility = (): void => {
    if (document.hidden) this.player()?.nativeElement.pause();
    if (this.documentReady()) void this.report(this.readingState());
  };
  private readonly pagehide = (): void => {
    if (!this.session) return;
    const token = document.cookie
      .split('; ')
      .find((v) => v.startsWith('XSRF-TOKEN='))
      ?.split('=')
      .slice(1)
      .join('=');
    if (!token) return;
    void fetch(
      `/api/v1/enrollments/${this.enrollmentId}/lessons/${this.lessonId}/sessions/${this.session}`,
      {
        method: 'POST',
        credentials: 'same-origin',
        keepalive: true,
        headers: {
          'Content-Type': 'application/json',
          Accept: 'application/json',
          'X-XSRF-TOKEN': decodeURIComponent(token),
        },
        body: JSON.stringify({
          sequence: this.sequence + 1,
          position: this.player()?.nativeElement.currentTime ?? 0,
          state: this.lesson()?.kind === 'video' ? 'paused' : 'idle',
          scroll_percent: this.scroll,
        }),
      },
    );
  };
  ngOnDestroy(): void {
    this.pagehide();
    this.dead = true;
    this.subscription.unsubscribe();
    clearInterval(this.timer);
    document.removeEventListener('visibilitychange', this.visibility);
    window.removeEventListener('pagehide', this.pagehide);
  }
}
