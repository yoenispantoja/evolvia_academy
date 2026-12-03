import { TestBed } from '@angular/core/testing';
import { ActivatedRoute, convertToParamMap, provideRouter } from '@angular/router';
import { Learning } from '../../../core/services/learning';
import { ProgramDetail } from './program-detail';
describe('Training access', () => {
  it('shows an access error when the server refuses the enrollment', async () => {
    TestBed.configureTestingModule({
      imports: [ProgramDetail],
      providers: [
        provideRouter([]),
        {
          provide: ActivatedRoute,
          useValue: { snapshot: { paramMap: convertToParamMap({ id: '18' }) } },
        },
        { provide: Learning, useValue: { get: () => Promise.reject(new Error('forbidden')) } },
      ],
    });
    const fixture = TestBed.createComponent(ProgramDetail);
    await fixture.whenStable();
    fixture.detectChanges();
    expect(fixture.nativeElement.textContent).toContain('do not have permission');
  });
});
