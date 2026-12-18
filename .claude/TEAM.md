# MAISYS - Development Team

Set up on **2026-12-19**. [CLAUDE.md](CLAUDE.md)'s "Who You're Working With" is the authority; this file
is the expanded roster.

## Core developers — equal owners of the whole system

Fabio and Lawrence are the two who write code in this repository. They own the system equally: the
areas below are **focus areas, not boundaries**, and either may work anywhere in the codebase.

### Fabio Tugonon
* **Role:** Core Developer — Backend & Database
* **Focus areas:**
  - Database schema design, creation, and maintenance (the legacy MySQL/MariaDB schema, and whatever
    the rebuild settles on in `planning/`).
  - Triggers, views, data rules, and migration of legacy data into the new system.
  - Backend logic over the database.
  - Backup and recovery.
* **Owns the shared setup:** the team's DB credentials, and GitHub repo admin — adding collaborators,
  branch protection for `main` and `develop`, and the repo's default branch.
* **Tooling:** Claude Code as an AI pair-programming assistant for implementation, documentation and
  workflow tasks.

### Lawrence Go
* **Role:** Core Developer — Frontend & Backend
* **Focus areas:**
  - Frontend of the new system: screens, layouts and interaction for each role (Administrator,
    Moderator, Conductor, Custodian, Member) — using `legacy/` as the reference for what exists.
  - Backend endpoints/logic that the frontend needs.
* **Getting started:** new to Git and Claude Code. Start with [onboarding/README.md](onboarding/README.md).
* **Tooling:** Claude Code on Windows.
