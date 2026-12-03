import { ChangeDetectionStrategy, Component, input, output } from '@angular/core';
import { RouterLink } from '@angular/router';
import { Enrollment } from '../../../core/services/learning';
import { Icon } from '../../../shared/components/icon/icon';
@Component({
  selector: 'app-lesson-outline',
  imports: [RouterLink, Icon],
  template: `<h2 class="outline-heading">Program contents</h2>
    @for (course of enrollment().program.courses; track course.id) {
      @for (module of course.modules; track module.id) {
        <details class="outline-module" open>
          <summary>{{ module.name }}</summary>
          <nav [attr.aria-label]="module.name + ' lessons'">
            @for (entry of module.lessons; track entry.id) {
              <a
                [routerLink]="['/learning', enrollment().id, 'lessons', entry.id]"
                class="outline-lesson"
                [attr.aria-current]="entry.id === currentLessonId() ? 'page' : null"
                (click)="selected.emit()"
                ><app-icon
                  [name]="
                    (
                      entry.id === currentLessonId()
                        ? currentCompleted()
                        : entry.progress?.completed_at
                    )
                      ? 'check'
                      : entry.type === 'video'
                        ? 'play'
                        : 'file'
                  "
                  class="mt-0.5 size-4"
                /><span
                  >{{ entry.name
                  }}<span class="mt-1 block text-xs font-normal text-white/80"
                    >{{ entry.estimated_minutes }} min{{
                      (
                        entry.id === currentLessonId()
                          ? currentCompleted()
                          : entry.progress?.completed_at
                      )
                        ? ' - Completed'
                        : ''
                    }}</span
                  ></span
                ></a
              >
            }
          </nav>
        </details>
      }
    }`,
  changeDetection: ChangeDetectionStrategy.OnPush,
})
export class LessonOutline {
  readonly enrollment = input.required<Enrollment>();
  readonly currentLessonId = input.required<number>();
  readonly currentCompleted = input(false);
  readonly selected = output<void>();
}
