import { HttpInterceptorFn } from '@angular/common/http';
export const sessionInterceptor: HttpInterceptorFn = (req, next) => {
  if (!req.url.startsWith('/api/') && !req.url.startsWith('/sanctum/')) return next(req);
  return next(req.clone({ withCredentials: true, setHeaders: { Accept: 'application/json' } }));
};
