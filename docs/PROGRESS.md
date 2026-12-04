# Progress — 2026-12-03

Local access follow-up: at the user's request, simplified passwords for the three existing local review accounts and synchronized the ignored private credentials file. Account approval, verification and roles were preserved. Hash verification succeeded for all three accounts. Registration and password-reset strength requirements remain unchanged. These temporary review credentials are restricted to the local environment.

## Current phase

Learning workspace implemented: clickable lessons, authorized local MP4/WebM playback, persisted resume position, server-validated unique intervals and per-lesson completion thresholds. Added private MP4/WebM/PDF material library, server-side MIME/duration inspection, PDF.js viewer with local worker, text lessons, focused/visible reading time, scroll indicators and explicit reading confirmation. Program details show required learning completion. Filament Learning progress is read-only and permission-gated. New local launcher supports 500 MB uploads without machine-wide PHP changes.

Learning verification: 25 backend tests / 131 assertions and 11 frontend tests passed; backend and frontend builds passed. Real browser checks covered video playback/resume, full video objective completion, PDF rendering and reading confirmation, a successful PDF upload through Filament and the admin progress list. Workspace has no document overflow at 390px. Network-jitter testing led to bounded server-time playback budgets rather than relying solely on each heartbeat's arrival gap. MySQL migration recovery preserved the already-created material table after an initial timestamp-default incompatibility; subsequent migration succeeded.

Resource-protection follow-up: user asked about preventing downloads and redistribution. Current private authorization was explicitly distinguished from DRM: authorized clients can still extract local media/PDF bytes. Recommended evaluating a managed DRM streaming provider (Bunny Stream Enterprise is a candidate) and server-rendered/watermarked document pages. No provider account, cost or production integration has been activated. See LEARNING.md for the implemented boundary and proposed architecture.

Administration redesign: added a compiled Filament 4/Tailwind 4 theme, local corporate logo/fonts, full-width content, compact purple navigation grouped by people and curriculum, distinct Heroicons, role/status badges, useful filters, labeled relationship columns, sectioned forms and a dashboard with real counts and recent assignments. Metrics are gated by existing permissions; instructor accounts cannot view organization statistics. Backend npm dependencies and build are now required for admin styling. Verified desktop and 390px mobile with no document overflow. All seven resource lists and creation screens render successfully. Backend build, Blade compilation and Pint passed; 16 tests / 62 assertions passed.

Login fixes: first-party API routes now explicitly use Laravel web/session/CSRF middleware instead of conditionally starting sessions based on Origin/Referer. Added regressions for missing-origin login and enforced CSRF. Real student login and assigned-program loading succeeded in the browser. During redesign, an incorrect icon enum constant caused application boot errors; replaced it with the valid Heroicon identifier and cleared caches. Admin login and resource pages were verified afterwards.

Foundation, initial curriculum administration, student browsing and the first learning workspace/tracking flow are implemented. The complete LMS remains under development; assessments, certification and production DRM integration are not implemented yet.

## Completed

- Inspected read-only corporate Angular source and visual tokens. Preserved original requirements in MASTER_PROMPT.md and created permanent AGENTS.md.
- Created MySQL-compatible local database evolvia_academy. Installed Laravel 12.75, Filament 4.17, Sanctum 4 and Spatie permissions 6, compatible with PHP 8.2.35. Twelve migrations have run against local MariaDB.
- Implemented cookie registration/login/logout, email verification requests, password reset endpoints, role seeding, pending applicant defaults, approval checks and owner-based enrollment authorization.
- Added program/version/course/module/lesson/enrollment models, migrations and Filament resources. Published hierarchy rejects model writes; draft content remains editable. User policy prevents managers editing privileged staff.
- Added repeatable fictional onboarding seeder with six modules and local review accounts. Random credentials are private in backend/storage/app/private/local-access.json.
- Built lazy Angular login, registration, password recovery, dashboard and program details against the real API. Loading, error, empty and approval states are implemented.
- Replaced Bootstrap with Tailwind 4 at the user's request. Removed Bootstrap, Font Awesome and SCSS screen styles. Added CSS-first tokens, local brand fonts, responsive utility layouts and SVG icons. Filament retains its native Tailwind-based styling.
- Added architecture, requirements, data model ER, API, business rule, security, testing, deployment and roadmap documentation.

## Verification actually executed

- Backend: php artisan test — 12 passed, 36 assertions. Tests run on isolated in-memory SQLite. Covered safe registration, sessions, suspended login, enrollment isolation, demo idempotency, student admin denial, curriculum immutability and manager role boundaries.
- Backend: php vendor/bin/pint --test — passed. Migrations show Ran. API routes listed successfully. Composer reported no vulnerability advisories during installation.
- Frontend: npm test -- --watch=false — 9 passed. npm run build — passed without warnings after Tailwind migration. Initial bundle approximately 286 KB; global production CSS approximately 27 KB.
- Playwright: inspected desktop login and mobile 390px login; real MySQL demo student login, program list, six-module detail and logout; no horizontal overflow at 390px. Desktop program screenshot saved locally. Corrected logo aspect-ratio warning. Real super-administrator login to Filament succeeded.
- npm audit --omit=dev reported zero production findings. Full tooling audit still reports 11 findings in Angular CLI transitive dependencies; nonbreaking audit fix did not resolve them. No forced major upgrade performed.

## Running locally

Portal http://localhost:4200 and Filament http://localhost:8000/admin. Laravel and Angular development processes were started for browser verification. Use README.md commands if processes are no longer running.

## Remaining work

Phase 1: profile editing, complete applicant transition service, queued notifications and broader authentication/admin tests. Curriculum: richer publication validation, version cloning, instructor assignment scopes and broader content formats. Learning follow-ups: prerequisites, production DRM/provider integration, protected server-rendered documents and additional scale/accessibility work. Remaining domains: assessments, certification/PDF/QR/revocation, analytics, audit, i18n and full QA. OpenAPI is still pending. No production deployment or compliance claim.

Next recommended task: finish profile and applicant transitions, then build private materials and the learning workspace with server-owned progress. Preserve Tailwind and the current application structure.

## Professional UI/UX redesign — 2026-12-03

Implemented shared Evolvia tokens, redesigned authentication, direct Continue Learning dashboard, flat program outline, wide workspace with mobile contents/focus/previous-next navigation, and restrained Filament administration. Installed project-scoped Impeccable with telemetry disabled; reused Frontend Design and UI/UX Pro Max. See DESIGN_TOOLING.md, DESIGN_SYSTEM.md and design-review/REVIEW.md for versions, decisions and before/after evidence.

Validation: Angular build and 13 tests passed; backend 25 tests / 131 assertions and Pint passed; admin assets built. Browser matrix: 24 portal states, 18 administration states and six login sizes, plus invalid registration and real video resume/mobile document navigation. Remaining caption/native-control/manual accessibility review is recorded explicitly. No production deployment or DRM activation.

The learning workspace and private materials already exist; the older recommendation above to build them is superseded. Next product work remains profile/applicant transitions and the separately scoped academic domains.

## Repository synchronization — 2026-12-03

Initialized the project repository on main and configured origin as https://github.com/yoenispantoja/evolvia_academy.git with explicit user authorization. Initial publication includes application source, migrations, tests, lockfiles, design tooling configuration and review evidence. Environment secrets, local access credentials, private uploads, generated builds, dependencies, caches and database snapshots are excluded. Existing build/test results are recorded in design-review/REVIEW.md; this publication changes repository metadata and ignore rules only.

## Backend navigation and corporate icons — 2026-12-04

Reproduced /user and /admin/user returning 404 while the administrator could render /admin/users and edit a user. Added narrow redirects to canonical /admin/users and redirected the backend root to /admin. Existing role policies remain enforced. Reproduced a student session denied both admin pages and Filament's own logout route; added a CSRF-protected POST /switch-account endpoint outside Filament's panel-authorization middleware, invalidating the session and returning to staff login. Custom 403/404 pages provide explicit safe navigation rather than history-dependent recovery. The user's exact original account/URL is still unconfirmed; these are the reproduced cases.

Copied the corporate favicon ICO, PNG sizes, Apple icon and Android icons into both apps; added manifest/head links including the Filament login. Corporate originals are unchanged and ICO hashes match. Corrected an invalid literal-brace ignore pattern discovered by rg.

Validation: full backend suite 29 passed / 158 assertions; Pint passed; Angular production build passed. Chromium verified student denial, successful account switch/admin login, /user redirect to People, portal/admin icon URLs returning 200 and zero axe violations on the mobile 403. Shared error layout checked at all six prescribed viewport sizes without horizontal overflow (404 matrix, plus desktop/mobile 403). Existing placeholder root-response test updated for the intentional redirect. Earlier test runs caught the blocked Filament logout and old root-200 expectation before correction.

## Embedded material previews and developer credit — 2026-12-04

Library previews now open a native Filament modal rather than a new tab. Video pause-on-close was verified; PDF uses local PDF.js 6.5.438 with a bundled worker, page text alternatives, error reporting and the existing 100-page viewer limit. Lazy loading keeps the PDF renderer out of initial page execution. Private preview authorization remains server-enforced; previews do not update learning progress. Static Word/PowerPoint exports remain PDF-only; automated Office conversion is not implemented.

Added the requested Developed by ManinHood / copyright / automatic current year footer to the portal (including lessons), Filament authenticated/login pages and backend error pages. No unprovided developer URL or legal ownership details were invented.

Validation: real Chromium video playback, pause-on-close, three PDF pages, keyboard Enter/Escape and same-tab listing preservation succeeded. Six viewport PDF modal matrix states show no horizontal page overflow and zero axe violations after fixing material-table placeholder contrast and its empty Actions column heading. Footer copy verified in both apps. Regression test checks mounted private PDF modal, staff access and student denial. Before-state behavior was a new-tab link in MaterialsTable; no fresh before screenshot was captured for that behavior.

Final checks: backend 30 tests / 161 assertions and Pint passed; frontend 13 tests and production build passed; Filament build passed. Vite reports a >500 kB lazy PDF library chunk warning (PDF.js is loaded only when opening a PDF preview). No conversion service or paid dependency was activated.

## Portal color, illustration and password controls — 2026-12-04

Implemented the user's updated visual preference: alternating mint/plum/white dashboard sections, warm continuation action, local original educational SVG illustration in dashboard/authentication, icon-supported header navigation, dark program introduction and alternating module backgrounds. Existing progress, enrollments, links and authentication services are unchanged. Added independent accessible show/hide controls for password and confirmation in login/register/reset modes. Existing regression test now verifies visibility toggle preserves password, does not submit and leaves confirmation independently hidden. Mobile program rows stack to preserve readable titles.

Browser matrix covered dashboard, program, login and register at six prescribed sizes: 24 states, no horizontal overflow and zero axe WCAG-tag violations. Real browser show/hide and confirmation reveal succeeded. Before captures: portal-refresh-login/dashboard; final evidence uses refresh-* screenshots and a11y-portal-refresh.json. The initial browser toggle assertion ran before Angular updated the DOM; changed the harness to wait for the state and reran successfully. Two shell CSS writes initially used an incorrect working-directory prefix; writes were corrected before final validation. All illustration assets are local, with no external service or asset request.

Final frontend validation: 12 test files / 13 tests passed and production build passed. No backend code or academic tracking changed in this refresh.

## Margins and empty Module selector — 2026-12-04

Standardized the portal outer grid: header, dashboard, program, lesson workspace, authentication and footer share an 80rem maximum and responsive 20–32px gutter. Page vertical padding is 32px desktop / 24px mobile; module stripe padding is consistent. Removed the wider workspace exception. Browser assertions measured matching left edges, widths and padding across four routes at six viewport sizes (24 states), with no horizontal overflow. Initial screenshots captured loading skeletons; reran after waiting for actual lesson/program/dashboard content and replaced them.

Diagnosed the Module field: the database contained two published versions and zero editable modules. The existing filter intentionally excluded published curriculum. Retained that protection and added a field action to copy a published program into a new editable draft, including courses/modules/lessons and their material references. The service authorizes staff, serializes version allocation by locking the parent program, and creates the copy transactionally without copying assignments/progress. Module labels identify version/course and helper text explains draft-only selection. Verified the full modal flow in Chromium and created local ABA Professional Onboarding draft v2; all six modules now appear. Published v1 and student assignments remain intact. No new lesson was created during this UI verification.

Validation: backend 32 tests / 171 assertions; Pint passed. Frontend 13 tests and production build passed. New tests cover full curriculum cloning, editable copied modules, unchanged assignments, sequential version allocation and denied student access. Sources and published records are not unlocked.

## Integrated admin header and compact entry spacing — 2026-12-04

The administration topbar now shares the sidebar's plum surface; brand text is white with a pale secondary label and the corporate logo keeps a small white backing. Login branding is unaffected. Replaced stacked page/inner padding with one entry spacing rule, reducing topbar-to-breadcrumb distance from 56px to 20px on desktop. Breadcrumb/title gap is 6px; title/content spacing is 20px, with compact mobile adjustments. Native dropdown, account menu and sidebar behavior are retained.

Validation: Filament assets built successfully (existing lazy PDF size warning remains). Browser matrix covered lesson creation, People and overview at all six prescribed sizes: 18 states, zero axe WCAG-tag violations and no horizontal page overflow. Measured create-lesson heading top moved from 148px to 110px. Mobile sidebar expansion verified. CSS-only change; business tests were not repeated. Evidence in design-review/REVIEW.md.
