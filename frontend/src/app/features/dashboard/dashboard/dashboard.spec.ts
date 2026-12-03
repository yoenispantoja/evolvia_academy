import { TestBed } from '@angular/core/testing';
import { provideRouter } from '@angular/router';
import { signal } from '@angular/core';
import { Auth } from '../../../core/auth/auth';
import { Learning } from '../../../core/services/learning';
import { Dashboard } from './dashboard';
describe('Student dashboard', () => {
  it('does not request learning records for an unapproved applicant', () => {
    const list = vi.fn();
    TestBed.configureTestingModule({
      imports: [Dashboard],
      providers: [
        provideRouter([]),
        {
          provide: Auth,
          useValue: {
            user: signal({
              name: 'Applicant Example',
              status: 'pending_approval',
              email_verified: true,
            }),
          },
        },
        { provide: Learning, useValue: { list } },
      ],
    });
    const fixture = TestBed.createComponent(Dashboard);
    fixture.detectChanges();
    expect(list).not.toHaveBeenCalled();
    expect(fixture.nativeElement.textContent).toContain('Your account is under review');
  });
  it('offers Continue Learning for the partially watched lesson returned by the real contract', async () => {
    const p = {
      last_position: 12,
      watched_seconds: 12,
      active_seconds: 12,
      scroll_percent: 0,
      video_percent: 12,
      completed_at: null,
      can_confirm_read: false,
    };
    const enrollment = {
      id: 2,
      program: {
        name: 'Assigned program',
        description: 'Internal training',
        estimated_minutes: 10,
        version: 1,
        is_demo: false,
        courses: [
          {
            id: 1,
            modules: [
              {
                id: 1,
                lessons: [
                  {
                    id: 7,
                    name: 'Continue this video',
                    type: 'video',
                    estimated_minutes: 1,
                    progress: p,
                  },
                ],
              },
            ],
          },
        ],
      },
      learning_progress: {
        percent: 0,
        required_lessons: 1,
        completed_required_lessons: 0,
        learning_objectives_met: false,
      },
    };
    const get = vi.fn().mockResolvedValue({ data: enrollment });
    TestBed.configureTestingModule({
      imports: [Dashboard],
      providers: [
        provideRouter([]),
        {
          provide: Auth,
          useValue: { user: signal({ name: 'Student', status: 'active', email_verified: true }) },
        },
        { provide: Learning, useValue: { list: async () => ({ data: [{ id: 2 }] }), get } },
      ],
    });
    const fixture = TestBed.createComponent(Dashboard);
    await fixture.whenStable();
    fixture.detectChanges();
    expect(get).toHaveBeenCalledWith('2');
    const link = [...fixture.nativeElement.querySelectorAll('a')].find((item: unknown) =>
      (item as HTMLAnchorElement).textContent?.includes('Continue Learning'),
    ) as HTMLAnchorElement;
    expect(link.getAttribute('href')).toBe('/learning/2/lessons/7');
  });
});
