# Security

Implemented: Sanctum first-party sessions, CSRF, password hashing, strong registration/reset validation, auth throttling, backend role permissions, resource policies, verified/approved access checks, no answer keys in current API, restricted foreign keys and private local credentials. Registration whitelists safe fields. Public password recovery uses a generic response. Curriculum is escaped in portal templates.

Local .env and storage credentials are ignored. Default local MySQL root access is development-only. Production requires a dedicated least-privilege database user, HTTPS, secure cookies, verified SMTP, explicit allowed origins, backups and private object storage. Do not expose XAMPP directly to the internet.

Pending security work includes full status transitions, audit trail, production headers/CORS review, upload authorization and validation, learning event limits, assessment/certificate controls and an end-to-end security review. No HIPAA compliance claim is made. Do not store identifiable patient information.

Frontend production dependencies reported zero findings in npm audit --omit=dev on 2026-12-03. Development tooling currently reports 11 findings through Angular CLI transitive packages; npm audit fix did not resolve them within the selected major version. Do not run a forced major upgrade without compatibility testing.
