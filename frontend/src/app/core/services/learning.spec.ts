import { TestBed } from '@angular/core/testing';
import { provideHttpClient } from '@angular/common/http';
import { HttpTestingController, provideHttpClientTesting } from '@angular/common/http/testing';
import { Learning } from './learning';
describe('Learning data', () => {
  it('loads enrollment summaries from the versioned API', async () => {
    TestBed.configureTestingModule({
      providers: [provideHttpClient(), provideHttpClientTesting()],
    });
    const promise = TestBed.inject(Learning).list();
    const http = TestBed.inject(HttpTestingController);
    http.expectOne('/api/v1/enrollments').flush({ data: [] });
    expect((await promise).data).toEqual([]);
    http.verify();
  });
});
