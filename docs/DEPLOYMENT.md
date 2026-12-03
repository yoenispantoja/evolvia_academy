# Deployment

No production deployment has been performed or authorized. Production preparation remains Phase 8.

Deploy only after completing the critical journey, security review and acceptance tests. Build the Angular frontend, install Composer production dependencies, point the web root exclusively at backend/public, provision a dedicated database user, configure HTTPS/cookies/origins/SMTP/private storage, run backed-up migrations, start a supervised queue worker and schedule Laravel tasks.

Never ship .env, local-access.json, demonstration credentials, logs, vendor development tools or development servers. Exclude all patient data. Confirm the deployment domain before configuring DNS. Preserve versioned academic records and back up the database and private files before schema changes.
