# MAISYS - Team Responsibilities

Set up with [CLAUDE.md](CLAUDE.md) and [TEAM.md](TEAM.md) on **2026-12-19**.

## Roles & Areas of Ownership

### Core developers — equal owners of the whole system
Fabio and Lawrence are the two who write code here. The areas below are **focus areas, not
boundaries**; either works anywhere in the codebase.

* **Fabio Tugonon (Core Developer — Backend & Database):** database schema, triggers, views and data
  rules; migration of legacy data; backend logic over the database; backup and recovery; GitHub repo admin.
  * Example branches: `fabio/db/*`, `fabio/backend/*`
* **Lawrence Go (Core Developer — Frontend & Backend):** frontend screens and interaction for every
  role; backend endpoints the frontend needs.
  * Example branches: `lawrence/frontend/*`, `lawrence/backend/*`

### Planning (`planning/`)
Both developers write plans and discussion notes in `planning/`. Architecture decisions (stack,
framework, database engine, folder structure) are agreed by **both** and written down there before
code in `frontend/` or `backend/` depends on them.

## Review and Merging Workflow
- **No pull requests.** The author pushes their feature branch, and the **other** developer looks at it
  (on GitHub's compare view or with `git diff`) and says OK. Only then does the author merge it into
  `develop` locally and push `develop`. See [GIT_WORKFLOW.md](GIT_WORKFLOW.md).
- **Docs-only changes** (`.claude/`, `planning/`, `documents/`) skip all of that. Either developer
  commits them directly on `develop` and pushes, with no branch and no OK needed. An *Agreed*
  decision in `planning/` still needs both names on its `Agreed by:` line.
- Any database structure change (tables, columns, keys, triggers, views) must be OK'd by **Fabio**,
  even when Lawrence drafts it.
- `main` only receives merges from `develop` at a release point (see [GIT_WORKFLOW.md](GIT_WORKFLOW.md)'s
  Release section) — it stays frozen otherwise.
