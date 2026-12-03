import { inject, Injectable, signal } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { firstValueFrom } from 'rxjs';
export interface AcademyUser {
  id: number;
  name: string;
  email: string;
  status: string;
  email_verified: boolean;
  roles: string[];
}
export interface ApiData<T> {
  data: T;
}
@Injectable({ providedIn: 'root' })
export class Auth {
  private readonly http = inject(HttpClient);
  readonly user = signal<AcademyUser | null>(null);
  async refresh(): Promise<boolean> {
    const result = await firstValueFrom(this.http.get<ApiData<AcademyUser>>('/api/v1/profile'));
    this.user.set(result.data);
    return true;
  }
  private async csrf(): Promise<void> {
    await firstValueFrom(this.http.get('/sanctum/csrf-cookie'));
  }
  async authenticate(mode: 'login' | 'register', data: Record<string, string>): Promise<void> {
    await this.csrf();
    const result = await firstValueFrom(
      this.http.post<ApiData<AcademyUser>>(`/api/v1/auth/${mode}`, data),
    );
    this.user.set(result.data);
  }
  async passwordAction(
    mode: 'forgot-password' | 'reset-password',
    data: Record<string, string>,
  ): Promise<string> {
    await this.csrf();
    return (await firstValueFrom(this.http.post<{ message: string }>(`/api/v1/auth/${mode}`, data)))
      .message;
  }
  async logout(): Promise<void> {
    await firstValueFrom(this.http.post('/api/v1/auth/logout', {}));
    this.user.set(null);
  }
  async resendVerification(): Promise<void> {
    await firstValueFrom(this.http.post('/api/v1/auth/email/verification-notification', {}));
  }
}
