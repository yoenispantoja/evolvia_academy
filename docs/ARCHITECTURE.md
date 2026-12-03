# Architecture

Angular student portal and Laravel REST API /api/v1 share a repository. Filament is the server-rendered administrative panel. Laravel is the source of truth for authorization and academic records. MySQL-compatible MariaDB runs locally through XAMPP on 127.0.0.1:3306, database evolvia_academy.

Domains: Identity, Curriculum, Enrollment, Learning Progress, Assessments, Certification, Notifications and Audit. Use Eloquent models, resource policies, Form Requests, API Resources and focused services. Database queues handle mail and certificate generation. Private local storage is the development default; video and object storage adapters remain replaceable.

Sanctum first-party cookie authentication uses CSRF protection. Development proxy forwards API and Sanctum routes to Laravel. Production must serve HTTPS and configure trusted origins explicitly.

Publish immutable program versions. Enrollments target a specific version. Attempts snapshot question text, choices and grading rules; answer keys stay server-side. Certificates have unique enrollment keys and unpredictable public IDs. Progress is derived from validated video intervals and material completion records.
