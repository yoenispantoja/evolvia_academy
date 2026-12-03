# Decisions

2026-12-03: Learning telemetry uses server-owned progress with consolidated video intervals and separate resume position. Session sequences, enrollment-wide single active session, millisecond heartbeat timestamps, bounded server-time budgets and maximum gaps prevent duplicate/seek inflation while tolerating network jitter. Client events remain activity evidence, not proof of attention or comprehension. Documents use PDF.js/text with focused consultation, scroll indicators and explicit reading confirmation. No academic certification is issued by these controls alone.

2026-12-03: Original private media delivery is development functionality and does not satisfy the user's production anti-redistribution requirement. Evaluate DRM streaming plus licensed playback and watermarked document page delivery. S3/CloudFront signed delivery is an access-control option, not DRM. Provider and budget have not been approved; no external service was activated.

2026-12-03: Admin uses its own compiled Filament/Tailwind theme at backend/resources/css/filament/admin/theme.css. Keep native Filament controls and authorization while customizing density, colors, navigation, branding and resource presentation. Fonts and logo are local assets. Dashboard counts come from persisted records, without invented trends or analytics. Build with npm ci and npm run build in backend.

2026-12-03: The first-party cookie API explicitly uses the web middleware group for consistent session startup and CSRF enforcement. Removed conditional Sanctum stateful middleware from the API group to avoid depending on browser Origin/Referer headers. Sanctum remains the authentication guard. This is a same-site session API; independently hosted cross-origin clients require an explicit CORS/cookie design.

2026-12-03: User explicitly prefers Tailwind and modern UI rather than Bootstrap. Migrated the student frontend to Tailwind 4 with the official PostCSS integration, CSS-first design tokens, local brand fonts and small SVG icon components. Removed Bootstrap and Font Awesome dependencies and SCSS-based screen styles. Filament uses its native Tailwind-based styling separately. This overrides the initial reuse decision for the corporate UI framework.

2026-12-03: Corporate reference is D:/xampp2/htdocs/evolvia. Inspected package.json, shared component inventory, SCSS tokens and breakpoints. Angular 21, Bootstrap 5.3, Font Awesome 7, Poppins and Plus Jakarta Sans are present. Original files remain untouched.

PHP CLI is 8.2.35. Select Laravel 12 and Filament 4 for compatibility with the installed runtime rather than require a machine-wide PHP upgrade. Composer resolves exact versions into its lockfile. Angular 21 preserves the corporate major version.

Local server identifies itself as MariaDB 10.4.32. Database evolvia_academy uses utf8mb4_unicode_ci. No containers or paid services required.

The requested corporate URL https://evolviaabba.com could not resolve from this environment. Local source remains the verified visual reference. Source metadata also mentions evolviaaba.com; do not silently change the intended deployment domain.

2026-12-03 UI redesign: share design/tokens.css across Angular and Filament. Preserve corporate fonts/logo/purple; use darker teal for readable semantic text. Use direct learning continuation and flat outlines rather than decorative card grids. Preserve API contracts, access checks and progress semantics. Keep project tooling opt-out and no paid services. Evidence and limits: design-review/REVIEW.md.
