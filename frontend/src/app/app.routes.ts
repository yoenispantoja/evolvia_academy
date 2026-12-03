import { Routes } from '@angular/router';
import { authGuard } from './core/guards/auth-guard';
export const routes: Routes = [
  ...['login', 'register', 'forgot-password', 'reset-password'].map((path) => ({
    path,
    loadComponent: () =>
      import('./features/authentication/auth-page/auth-page').then((m) => m.AuthPage),
  })),
  {
    path: 'dashboard',
    canActivate: [authGuard],
    loadComponent: () =>
      import('./features/dashboard/dashboard/dashboard').then((m) => m.Dashboard),
  },
  {
    path: 'learning/:id',
    canActivate: [authGuard],
    loadComponent: () =>
      import('./features/programs/program-detail/program-detail').then((m) => m.ProgramDetail),
  },
  {
    path: 'learning/:id/lessons/:lesson',
    canActivate: [authGuard],
    loadComponent: () => import('./features/learning/workspace/workspace').then((m) => m.Workspace),
  },
  { path: '', pathMatch: 'full', redirectTo: 'dashboard' },
  { path: '**', redirectTo: 'dashboard' },
];
