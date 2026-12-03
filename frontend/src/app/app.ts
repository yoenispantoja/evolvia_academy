import { takeUntilDestroyed } from '@angular/core/rxjs-interop';
import { Icon } from './shared/components/icon/icon';
import { ChangeDetectionStrategy, Component, inject, signal } from '@angular/core';
import { Router, RouterLink, RouterLinkActive, RouterOutlet, NavigationEnd } from '@angular/router';
import { NgOptimizedImage } from '@angular/common';
import { Auth } from './core/auth/auth';
@Component({
  selector: 'app-root',
  imports: [Icon, RouterOutlet, RouterLink, RouterLinkActive, NgOptimizedImage],
  templateUrl: './app.html',
  changeDetection: ChangeDetectionStrategy.OnPush,
})
export class App {
  readonly auth = inject(Auth);
  private readonly router = inject(Router);
  readonly isWorkspace = signal(false);
  readonly appError = signal('');
  constructor() {
    this.router.events.pipe(takeUntilDestroyed()).subscribe((event) => {
      if (event instanceof NavigationEnd)
        this.isWorkspace.set(event.urlAfterRedirects.includes('/lessons/'));
    });
  }
  readonly signingOut = signal(false);
  async signOut(): Promise<void> {
    this.signingOut.set(true);
    try {
      await this.auth.logout();
      await this.router.navigateByUrl('/login');
    } catch {
      this.appError.set('Unable to sign out. Check your connection and try again.');
    } finally {
      this.signingOut.set(false);
    }
  }
}
