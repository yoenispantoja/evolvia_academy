import { TestBed } from '@angular/core/testing';
import { provideRouter } from '@angular/router';
import { LessonOutline } from './lesson-outline';
describe('Grouped lesson navigation', () => {
  it('exposes the current lesson and updates its completion state', () => {
    TestBed.configureTestingModule({ imports: [LessonOutline], providers: [provideRouter([])] });
    const fixture = TestBed.createComponent(LessonOutline);
    fixture.componentRef.setInput('enrollment', {
      id: 2,
      program: {
        courses: [
          {
            id: 1,
            name: 'Course',
            modules: [
              {
                id: 1,
                name: 'Module',
                lessons: [{ id: 7, name: 'Video lesson', type: 'video', estimated_minutes: 1 }],
              },
            ],
          },
        ],
      },
    });
    fixture.componentRef.setInput('currentLessonId', 7);
    fixture.detectChanges();
    const current = fixture.nativeElement.querySelector('[aria-current="page"]');
    expect(current.textContent).toContain('Video lesson');
    expect(current.getAttribute('href')).toBe('/learning/2/lessons/7');
    fixture.componentRef.setInput('currentCompleted', true);
    fixture.detectChanges();
    expect(current.textContent).toContain('Completed');
  });
});
