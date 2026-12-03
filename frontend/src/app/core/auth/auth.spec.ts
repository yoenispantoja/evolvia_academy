import { TestBed } from '@angular/core/testing';
import { provideHttpClient } from '@angular/common/http';
import { HttpTestingController, provideHttpClientTesting } from '@angular/common/http/testing';
import { Auth } from './auth';
describe('Session authentication', () => {
  it('requests a CSRF cookie before credentials and uses the returned identity', async () => {
    TestBed.configureTestingModule({
      providers: [provideHttpClient(), provideHttpClientTesting()],
    });
    const auth = TestBed.inject(Auth);
    const http = TestBed.inject(HttpTestingController);
    const promise = auth.authenticate('login', { email: 's@example.test', password: 'a-password' });
    http.expectOne('/sanctum/csrf-cookie').flush(null);
    await Promise.resolve();
    await Promise.resolve();
    const request = http.expectOne('/api/v1/auth/login');
    expect(request.request.method).toBe('POST');
    request.flush({
      data: {
        id: 3,
        name: 'Student',
        email: 's@example.test',
        status: 'pending_approval',
        email_verified: false,
        roles: ['student'],
      },
    });
    await promise;
    expect(auth.user()?.status).toBe('pending_approval');
    http.verify();
  });
});
