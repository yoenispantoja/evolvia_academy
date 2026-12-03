import { TestBed } from '@angular/core/testing';
import { provideRouter } from '@angular/router';
import { provideHttpClient } from '@angular/common/http';
import { App } from './app';
import { Auth } from './core/auth/auth';
describe('Academy shell', () => {
  it('shows the signed-in navigation only for an authenticated account', async () => {
    TestBed.configureTestingModule({
      imports: [App],
      providers: [provideRouter([]), provideHttpClient()],
    });
    const fixture = TestBed.createComponent(App);
    fixture.detectChanges();
    expect(fixture.nativeElement.textContent).not.toContain('Sign out');
    TestBed.inject(Auth).user.set({
      id: 1,
      name: 'Student',
      email: 's@test.example',
      status: 'active',
      email_verified: true,
      roles: ['student'],
    });
    fixture.detectChanges();
    expect(fixture.nativeElement.textContent).toContain('Sign out');
    expect(fixture.nativeElement.querySelector('a.skip-link').getAttribute('href')).toBe('#main');
  });
});
