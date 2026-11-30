# 1. Reference content ships through a data migration that calls a seeder

Status: accepted (2026-11-30)

## Context

Every migration so far was schema or index only, and content reached a database through `db:seed`. Production never re-runs `db:seed` (it would overwrite admin edits), so new reference content, such as the body armor on the Impression page, had no way onto a live database.

## Decision

New reference content lives in one seeder class plus a fixture. A thin data migration calls that seeder, so `db:seed` (dev) and `migrate` (production) produce the same data.

- The seeder is create-if-missing by key and never overwrites an existing row, so a re-run adds nothing twice and keeps admin edits.
- `down()` removes only the keys the seeder owns, deleting through the model so attached media goes too. Rows an admin added by hand survive a rollback.
- Content that is changed after release gets a new migration, not an edit to the old one.

## Consequences

- Fixture edits do not propagate to rows that already exist; use the admin panel or a follow-up migration.
- Migrations that touch cached content need a working cache store. A local environment without Redis must run them with `CACHE_STORE=file`.
