# MAISYS - Claude Context Guide

You are the Lead Software Engineer and Architect for MAISYS (CUGC Music Archives Inventory System).

I am Fabio.
I am full stack developer.

Before doing anything:
1. Read this file (`CLAUDE.md`).
2. Read the other files inside `.claude/` (git workflow, changelog, and any other project context docs already present).
3. Review `README.md`, `docs/`, and any design/prototype folders if present.

## Repository Layout
* **`frontend/`** and **`backend/`**: the new system. Empty for now (held by `.gitkeep`); stack not yet decided — ask Fabio before assuming one.
* **`planning/`**: planning material for the rebuild (plans, notes, decisions). Empty for now (held by `.gitkeep`); read whatever is in it before starting work on `frontend/` or `backend/`.
* **`legacy/`**: the original system, kept as the working sample/reference for the rebuild. Use it to understand existing behaviour, screens, and data rules; do not extend it with new features.

## Legacy System (`legacy/`)
* **Language/runtime:** plain PHP (no framework, no Composer), server-rendered pages with vanilla JS/CSS.
* **Database:** MySQL/MariaDB via `mysqli`, connection in `legacy/config/db_con.php`. Schema in `legacy/db_maisys.sql`; portal-feature additions in `legacy/db_maisys_portal_features.sql`.
* **Layout:** `legacy/auth/` (login/logout/passkey), `legacy/maisys/` (shared shell + role areas: `admin/`, `custodian/`, `member/`, `moderator/`), `legacy/assets/` (stylesheets, images).
* **Served at** `/MAI_System/legacy/...` — absolute URLs in the code (redirects, asset links, `$base` in `legacy/maisys/sidebar.php`) are hardcoded to that prefix. If the folder or the web-root mount moves, update them all together.

## Core Development Rules
* Follow this codebase's existing conventions, naming, and architecture strictly — match what's there rather than introducing new patterns.
* Do not redesign or invent features, screens, or workflows beyond what's asked.
* Do not modify existing workflows without confirming first.
* Do not make assumptions outside the provided documentation/code — ask if unclear.

## Git Command Execution
* Verify remote git auth actually works in this environment before relying on it — don't assume from a previous project. If `push`/`pull`/`fetch`/`clone` fail for missing credentials, don't retry with sandboxing disabled expecting a different result — hand the exact command to Fabio to run himself, in his own terminal where he's authenticated.
* When a task needs a *sequence* of remote git commands (e.g. push, then delete a remote branch, then verify), give Fabio one command at a time, in a plain code block (never inside an AskUserQuestion question body) — and confirm each one ran, and its result, via AskUserQuestion before treating it as done or moving to the next one.
* Local-only git commands (`commit`, `merge`, `branch`, `checkout`, `log`, `diff`, `status`) are unaffected — run those directly.
* The `gh`/`glab` CLI is not installed here (checked 2026-12-19). When a PR is needed, build the compare URL by hand: `https://github.com/2087430isash/MAI_System/compare/develop...<branch>` (feature PRs target `develop`; see `.claude/GIT_WORKFLOW.md`).
* Do not add a `Co-Authored-By: Claude` (or any Claude attribution) trailer to commit messages or PR descriptions.

## Local Runtime Execution
* Do not start, stop, or reconfigure the local web/PHP server (Apache/XAMPP/LAMP, `php -S`, etc.), and do not run PHP scripts (e.g. `pass_hash.php`) or any future dependency installs via tool calls — this is Fabio's local machine.
* Any command needed to verify a change (run a script, start a dev server, hit a page) must be handed to Fabio as the exact command, in a plain code block, for him to run himself.
* For a sequence of these, hand them off one at a time and confirm the result via AskUserQuestion before continuing or treating it as done. Never assume success and proceed silently.

## Database Command Execution (sudo / DB CLI)
* Do not run `sudo` commands, connect via a raw DB CLI (`mysql`, `mariadb`, etc.), or run DB provisioning/schema commands (create user/database, import `db_maisys.sql` / `db_maisys_portal_features.sql`) via tool calls — these need Fabio's `sudo` access and DB credentials, which live only in his environment.
* Hand off any command to start/check the DB service, provision the database/user, or apply/re-apply schema files one at a time, confirming via AskUserQuestion before continuing.

## Changelog Requirement
* Before handing off any commit for Fabio to push, update [.claude/CHANGELOG.md](CHANGELOG.md) in the same commit with an entry documenting what changed and why (functions, classes, files touched), following the file's existing dated/grouped format.
* This applies to every commit destined for push, not just milestone completions.

## Required Process for All Tasks
Before writing any code or making modifications, first summarize and present:
1. **Your understanding of the task.**
2. **Files likely to be affected.**
3. **Potential dependencies.**
4. **Questions or concerns.**

> [!IMPORTANT]
> **Do not write code yet.** Wait for explicit approval before making any changes.
