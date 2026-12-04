import { TestBed } from '@angular/core/testing';
import { ActivatedRoute, convertToParamMap, provideRouter } from '@angular/router';
import { Auth } from '../../../core/auth/auth';
import { AuthPage } from './auth-page';
describe('Applicant registration', () => {
  it('rejects mismatched passwords before sending credentials', async () => {
    const authenticate = vi.fn();
    TestBed.configureTestingModule({
      imports: [AuthPage],
      providers: [
        provideRouter([]),
        { provide: Auth, useValue: { authenticate } },
        {
          provide: ActivatedRoute,
          useValue: {
            snapshot: { routeConfig: { path: 'register' }, queryParamMap: convertToParamMap({}) },
          },
        },
      ],
    });
    const fixture = TestBed.createComponent(AuthPage);
    const page = fixture.componentInstance;
    page.form.setValue({
      name: 'Applicant',
      email: 'a@example.test',
      password: 'GoodPassword123!',
      password_confirmation: 'DifferentPassword123!',
    });
    fixture.detectChanges();
    const reveal: HTMLButtonElement = fixture.nativeElement.querySelector(
      '[aria-controls="password"]',
    );
    reveal.click();
    fixture.detectChanges();
    expect(fixture.nativeElement.querySelector('#password').type).toBe('text');
    expect(fixture.nativeElement.querySelector('#confirmation').type).toBe('password');
    expect(reveal.type).toBe('button');
    reveal.click();
    fixture.detectChanges();
    expect(fixture.nativeElement.querySelector('#password').type).toBe('password');
    expect(page.form.controls.password.value).toBe('GoodPassword123!');
    await page.submit();
    fixture.detectChanges();
    expect(authenticate).not.toHaveBeenCalled();
    expect(fixture.nativeElement.textContent).toContain('Passwords do not match.');
  });
});
