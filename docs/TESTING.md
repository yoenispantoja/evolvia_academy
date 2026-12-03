# Testing

Backend: php artisan test. phpunit.xml forces SQLite :memory:, leaving the application MySQL database untouched. Tests cover privilege-safe registration, session login/logout, suspended login, password strength, owner-scoped enrollments, demo seed idempotency and student panel denial. More tests are required as curriculum management and later domains expand.

Frontend: npm test -- --watch=false. Tests cover CSRF before credentials, returned identity state, route rejection, mismatched passwords, approval-gated data fetches, training access errors, session navigation and API loading. Build: npm run build.

Manual browser checks use the Playwright skill CLI. Login has been inspected at desktop and 390px mobile widths. A real demo student session loads its assigned MySQL program. Screenshots are local artifacts under output/playwright, excluded from version control. Browser automation logs are also ignored.

No coverage percentage or WCAG conformance is claimed. Full critical-flow E2E tests depend on the remaining learning, assessment and certification implementation.
