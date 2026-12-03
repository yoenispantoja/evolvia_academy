# Database

Local application database: evolvia_academy, MariaDB 10.4.32 at 127.0.0.1:3306, utf8mb4_unicode_ci. Laravel migrations are the source of schema changes. Existing tables are never rebuilt as a routine update.

Implemented domain relationships:

```mermaid
erDiagram
    users ||--o{ training_programs : creates
    training_programs ||--o{ program_versions : versions
    program_versions ||--o{ courses : contains
    courses ||--o{ modules : contains
    modules ||--o{ lessons : contains
    materials ||--o{ lessons : provides
    enrollments ||--o{ lesson_progress : tracks
    lessons ||--o{ lesson_progress : records
    lesson_progress ||--o{ learning_sessions : opens
    lesson_progress ||--o{ video_watch_intervals : consolidates
    users ||--o{ enrollments : learns
    program_versions ||--o{ enrollments : assigned
    users ||--o{ enrollments : assigns
    roles ||--o{ model_has_roles : grants
    permissions ||--o{ role_has_permissions : permits
    roles ||--o{ role_has_permissions : has
```

All domain tables use bigint primary keys and timestamps. Unique keys protect program slugs, program/version pairs and user/version enrollments. Restrictive foreign keys preserve curriculum and enrollment records. Published program versions and their course/module/lesson hierarchy reject Eloquent changes. Draft versions are editable. A direct DBA write bypasses application rules and is outside this guarantee.

Infrastructure tables cover users, password reset tokens, sessions, cache, jobs, failed jobs, job batches, Sanctum tokens, roles and permissions.

Materials contain inspected MIME, file size and video duration. Lessons reference reusable private material and hold completion thresholds. lesson_progress is unique per enrollment/lesson and separates last video position, unique media coverage, active consultation time, document scroll and completion. learning_sessions uses UUID keys, ordered sequences, millisecond heartbeats, closed-session state and server playback budgets. video_watch_intervals stores consolidated nonoverlapping ranges. Foreign keys preserve history; progress is managed only by the tracking service.

Pending migrations: profiles, assessments and attempt snapshots, certification rules/certificates, notifications and audit history. These remain designed requirements rather than implemented tables.
