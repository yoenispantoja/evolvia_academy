import { Icon } from '../../../shared/components/icon/icon';
import { ChangeDetectionStrategy, Component, computed, inject, signal } from '@angular/core';
import { FormBuilder, ReactiveFormsModule, Validators } from '@angular/forms';
import { ActivatedRoute, Router, RouterLink } from '@angular/router';
import { HttpErrorResponse } from '@angular/common/http';
import { Auth } from '../../../core/auth/auth';
@Component({
  selector: 'app-auth-page',
  imports: [Icon, ReactiveFormsModule, RouterLink],
  templateUrl: './auth-page.html',
  changeDetection: ChangeDetectionStrategy.OnPush,
})
export class AuthPage {
  private readonly route = inject(ActivatedRoute);
  private readonly router = inject(Router);
  private readonly auth = inject(Auth);
  readonly mode = (this.route.snapshot.routeConfig?.path ?? 'login') as
    'login' | 'register' | 'forgot-password' | 'reset-password';
  readonly registering = this.mode === 'register';
  readonly passwordMode = this.mode === 'forgot-password' || this.mode === 'reset-password';
  readonly title =
    this.mode === 'register'
      ? 'Create your account'
      : this.mode === 'forgot-password'
        ? 'Reset your password'
        : this.mode === 'reset-password'
          ? 'Choose a new password'
          : 'Sign in';
  readonly busy = signal(false);
  readonly showPassword = signal(false);
  readonly showConfirmation = signal(false);
  readonly error = signal('');
  readonly message = signal('');
  readonly form = inject(FormBuilder).nonNullable.group({
    name: ['', this.registering ? [Validators.required, Validators.maxLength(255)] : []],
    email: [
      this.route.snapshot.queryParamMap.get('email') ?? '',
      [Validators.required, Validators.email],
    ],
    password: [
      '',
      this.mode === 'forgot-password'
        ? []
        : [
            Validators.required,
            ...(this.mode === 'login'
              ? []
              : [Validators.minLength(12), Validators.pattern(/^(?=.*[a-zA-Z])(?=.*[0-9]).*$/)]),
          ],
    ],
    password_confirmation: [
      '',
      this.registering || this.mode === 'reset-password' ? [Validators.required] : [],
    ],
  });
  invalid(name: 'name' | 'email' | 'password' | 'password_confirmation'): boolean {
    const control = this.form.controls[name];
    return control.touched && control.invalid;
  }
  fieldError(name: 'name' | 'email' | 'password' | 'password_confirmation'): string {
    const control = this.form.controls[name];
    if (control.hasError('required'))
      return name === 'password_confirmation'
        ? 'Confirm your password.'
        : name === 'name'
          ? 'Enter your full name.'
          : name === 'email'
            ? 'Enter your email address.'
            : 'Enter your password.';
    if (control.hasError('email')) return 'Use a valid email address.';
    return 'Use at least 12 characters with letters and numbers.';
  }
  async submit(): Promise<void> {
    this.form.markAllAsTouched();
    this.error.set('');
    this.message.set('');
    if (this.form.invalid) {
      this.error.set(
        'Please complete the required fields. New passwords need 12 characters, letters and numbers.',
      );
      return;
    }
    const value = this.form.getRawValue();
    if (
      (this.registering || this.mode === 'reset-password') &&
      value.password !== value.password_confirmation
    ) {
      this.error.set('Passwords do not match.');
      return;
    }
    this.busy.set(true);
    try {
      if (this.mode === 'forgot-password' || this.mode === 'reset-password') {
        this.message.set(
          await this.auth.passwordAction(this.mode, {
            ...value,
            token: this.route.snapshot.queryParamMap.get('token') ?? '',
          }),
        );
      } else {
        await this.auth.authenticate(this.mode, value);
        await this.router.navigateByUrl('/dashboard');
      }
    } catch (e) {
      this.error.set(
        e instanceof HttpErrorResponse
          ? e.status === 0
            ? 'Unable to reach the server. Please try again.'
            : Object.values(e.error?.errors ?? {})
                .flat()
                .join(' ') ||
              e.error?.message ||
              'Unable to continue. Please try again.'
          : 'Unable to continue. Please try again.',
      );
    } finally {
      this.busy.set(false);
    }
  }
}
