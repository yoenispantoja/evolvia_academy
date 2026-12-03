# Business rules

Registration accepts only name, email and password. It cannot grant roles, approval or verification. A registered applicant receives the student role and pending_approval status. Verified, active students may be enrolled only in published program versions. A user/version pair is unique.

Managers can edit student accounts but cannot edit privileged staff accounts. Only super administrators create accounts or assign roles through the user administration form. Students cannot access Filament. Instructors have only assigned-content permission placeholders; assignment-specific management is pending and therefore not exposed through current generic curriculum resources.

Published versions and their curriculum are immutable through model writes. Create a draft version to revise training. Version cloning and complete publication validation are pending. Enrollment completion, qualification and certificate eligibility must eventually be derived by services, never arbitrary client percentages.

Video lesson completion uses a configurable percentage of consolidated, server-validated intervals. Last playback position is independent from completion. Reading requires configured active time and scroll, followed by explicit confirmation. These are activity indicators and do not establish comprehension. A single learning session is active per enrollment; opening another lesson replaces the previous session. Learning completion does not imply assessment success, qualification or certification.

Status transition service, full publication validation, backend assessment grading, certification, revocation and audit recording remain pending. Current applicant status management is administrative; it does not yet enforce a full transition graph. Private local media access is not DRM; production anti-redistribution requirements are documented in LEARNING.md.
