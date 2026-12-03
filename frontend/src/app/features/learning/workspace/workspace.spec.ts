import { TestBed } from '@angular/core/testing';
import { ActivatedRoute, convertToParamMap, provideRouter } from '@angular/router';
import { of } from 'rxjs';
import { Learning } from '../../../core/services/learning';
import { Workspace } from './workspace';
describe('Learning workspace', () => {
  it('restores the position returned by the backend and keeps completion server-owned', async () => {
    const progress = {
      last_position: 12,
      watched_seconds: 8,
      active_seconds: 8,
      scroll_percent: 0,
      video_percent: 8,
      completed_at: null,
      can_confirm_read: false,
    };
    TestBed.configureTestingModule({
      imports: [Workspace],
      providers: [
        provideRouter([]),
        {
          provide: ActivatedRoute,
          useValue: { paramMap: of(convertToParamMap({ id: '2', lesson: '9' })) },
        },
        {
          provide: Learning,
          useValue: {
            lesson: async () => ({
              data: {
                id: 9,
                name: 'Video lesson',
                kind: 'video',
                media_url: '/private-video.mp4',
                minimum_video_percent: 95,
                progress,
              },
            }),
            get: async () => ({ data: { id: 2, program: { courses: [] } } }),
            start: async () => ({ data: { session_id: 'test-session', sequence: 0, progress } }),
          },
        },
      ],
    });
    const fixture = TestBed.createComponent(Workspace);
    await fixture.whenStable();
    fixture.detectChanges();
    const video = fixture.nativeElement.querySelector('video') as HTMLVideoElement;
    Object.defineProperty(video, 'duration', { value: 100 });
    fixture.componentInstance.metadata();
    expect(video.currentTime).toBe(12);
    expect(fixture.componentInstance.completed()).toBe(false);
    expect(fixture.nativeElement.textContent).toContain('8%');
    fixture.destroy();
  });
});
