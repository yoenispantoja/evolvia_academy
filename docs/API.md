# API

Prefix /api/v1. Accept application/json. Successful resources use {data: ...}; Laravel validation errors use {message, errors}. The first-party API explicitly starts web sessions and enforces CSRF on state-changing requests, regardless of Origin/Referer headers. Fetch /sanctum/csrf-cookie before login/registration and send X-XSRF-TOKEN. Sanctum authenticates the resulting session. Serve through the same-site development proxy; separately hosted clients require an explicit CORS and cookie configuration.

| Method | Path | Access |
| --- | --- | --- |
| POST | /auth/register | Public, throttled; always student and pending approval |
| POST | /auth/login | Public, throttled; rejects suspended accounts |
| POST | /auth/logout | Authenticated session |
| POST | /auth/forgot-password | Public, generic response, throttled |
| POST | /auth/reset-password | Valid reset token and confirmed strong password |
| GET | /profile | Own authenticated identity |
| POST | /auth/email/verification-notification | Own session, throttled |
| GET | /enrollments | Own records, verified and approved account, paginated |
| GET | /enrollments/{id} | Owner or enrollment manager; active verified account |

Signed email verification endpoint: GET /api/email/verify/{id}/{hash}, requiring the corresponding authenticated session. Redirects to the configured frontend dashboard.

Other requested domains and OpenAPI specification are pending. Filament manages administrative records directly; avoid duplicating its entire CRUD surface in the public API.

Learning endpoints require an authenticated, verified, approved student who owns the enrollment, and the lesson must belong to its assigned program version:

- GET /enrollments/{enrollment}/lessons/{lesson}: lesson, material metadata, rules and persisted progress.
- GET /enrollments/{enrollment}/lessons/{lesson}/content: private binary delivery, including video byte ranges.
- POST /enrollments/{enrollment}/lessons/{lesson}/sessions: open a session and invalidate prior sessions in that enrollment.
- POST /enrollments/{enrollment}/lessons/{lesson}/sessions/{session}: ordered activity event; sequence, position, state, document scroll and optional read confirmation. Completion is returned from the server. Duplicate sequence numbers are idempotent; gaps/replaced sessions return 409.
- GET /materials/{material}/preview: staff preview authorized by MaterialPolicy, not a public file link.

Enrollment details now include lesson progress and required-learning totals. Original media delivery is not DRM; see LEARNING.md.
