# Evolvia Academy

Read docs/MASTER_PROMPT.md, docs/PROGRESS.md, docs/DECISIONS.md and docs/ROADMAP.md before changes.
Build an internal LMS for Evolvia ABA Services. English UI; prepare Spanish translations.
Angular 21 standalone, strict TypeScript, signals, reactive forms, lazy routes. Laravel 12, Sanctum, Filament 4, Eloquent and local MySQL/MariaDB.
Keep frontend and backend independent in this monorepo. Modular monolith; services hold business rules, Form Requests validate, policies authorize, Resources serialize.
Corporate source D:/xampp2/htdocs/evolvia is READ ONLY. Reuse its purple #5B2F91, teal #00BBAE, orange #FF9B24, Poppins and Plus Jakarta Sans and supplied logo. User explicitly requires Tailwind CSS instead of Bootstrap. Use Tailwind 4, CSS-first @theme tokens, Angular components and lightweight SVG icons. Do not add Bootstrap or Font Awesome. Global theme is frontend/src/styles.css.
Never expose assessment answers before submission. Backend computes grades, progress and certificate eligibility. Version academic content and preserve attempt snapshots. Certificates are internal training completion documents, not professional licenses.
No patient data, external spending, deployments, commits, pushes or destructive database operations without authorization. Never commit secrets. Local .env is ignored.
Demo curriculum must be marked fictional and awaiting professional validation. Do not describe it as approved clinical training.
Install: backend composer install; frontend npm ci. Develop: backend php artisan serve; frontend npm start. Queue: php artisan queue:work. Migrate: php artisan migrate. Check: php artisan test, vendor/bin/pint --test; frontend npm test -- --watch=false and npm run build.
Update docs/PROGRESS.md after significant work. Record actual checks and failures. A feature is done only when integrated with real backend, authorized, validated, responsive, accessible, tested, built and documented. Never claim planned features are implemented.

## Mandatory UI/UX and Design Quality Standards

Before a visual feature, read AGENTS.md, docs/DESIGN_SYSTEM.md, docs/DESIGN_TOOLING.md, docs/UI_UX_AUDIT.md, docs/ARCHITECTURE.md and docs/PROGRESS.md. PRODUCT.md records product truth; DESIGN.md records the agreed visual direction.

Preserve Evolvia's corporate identity and use the shared design/tokens.css in both Angular and Filament. Reuse Tailwind, native Filament controls, SVG icons and existing shared patterns. Do not introduce a runtime UI library without a concrete justification.

Use the available Impeccable, Frontend Design and UI/UX Pro Max references where relevant. Impeccable is installed at .agents/skills/impeccable; keep telemetry disabled through .impeccable/config.json and never upload project source or credentials. Existing global Frontend Design/UI Pro Max skills are documented in DESIGN_TOOLING.md to avoid duplicate installations.

Use clear task hierarchy, readable type, restrained radii, real data and purposeful color. Avoid generic promotional banners, equal decorative card grids, nested cards, redundant badges, uppercase kickers, fake metrics and ornamental entrance animations. Continue Learning is the student's primary action. Never invent assessments, certificates or other screens that are not implemented.

Check keyboard use, focus, semantic labels, meaningful errors, contrast, disabled/loading/empty states and reduced motion against the applicable WCAG 2.2 AA criteria. Verify responsive behavior at 1920x1080, 1440x900, 1366x768, 1024x768, 768x1024 and 390x844 for significant layout work. Native table scrolling must stay inside the table container.

Significant UI work requires actual browser inspection and before/after screenshots in docs/design-review, with findings in REVIEW.md. Preserve auth, authorization, playback/resume and academic tracking; run relevant tests/builds. A successful compile alone never completes a screen. State the scope and limitations of automated accessibility checks; do not claim blanket WCAG conformance without appropriate review.
