import { Icon } from '../../../shared/components/icon/icon';
import { ChangeDetectionStrategy, Component, inject, signal } from '@angular/core';
import { ActivatedRoute, RouterLink } from '@angular/router';
import { Enrollment, Learning } from '../../../core/services/learning';
@Component({
  selector: 'app-program-detail',
  imports: [Icon, RouterLink],
  templateUrl: './program-detail.html',
  changeDetection: ChangeDetectionStrategy.OnPush,
})
export class ProgramDetail {
  private readonly learning = inject(Learning);
  private readonly id = inject(ActivatedRoute).snapshot.paramMap.get('id') ?? '';
  readonly enrollment = signal<Enrollment | null>(null);
  readonly error = signal('');
  constructor() {
    void this.load();
  }
  async load(): Promise<void> {
    this.error.set('');
    try {
      this.enrollment.set((await this.learning.get(this.id)).data);
    } catch {
      this.error.set('This training is unavailable or you do not have permission to access it.');
    }
  }
}
