# MAISYS — Function & Model Changelog

This file tracks granular, function-level modifications made in the codebase: what changed and why, per commit/update.

Format for each entry — newest entries at the bottom:

## [YYYY-MM-DD] - <short milestone/commit description>

### N. File: `path/to/file.ext`
* **Changes to Functions/Classes/Structures:**
  * Added/Updated/Removed **`functionOrClassName()`**: what changed and why.

---

## [2026-12-19] - Add `.claude/` governance layer

### 1. File: `.claude/CLAUDE.md`
* **Changes to Functions/Classes/Structures:**
  * Added: Claude context guide (stack summary, core rules, git/runtime/DB command hand-off rules, changelog requirement, required pre-task summary). No application code changed.

### 2. File: `.claude/GIT_WORKFLOW.md`
* **Changes to Functions/Classes/Structures:**
  * Added: branch model (`main` + `<username>/<area>/<slug>` feature branches, no `develop`), pre-push checklist, PR template, manual compare-URL flow since `gh` isn't installed.

### 3. File: `.claude/CHANGELOG.md`
* **Changes to Functions/Classes/Structures:**
  * Added: this changelog and its entry format.

## [2026-12-19] - Move original system into `legacy/`; add `frontend/` and `backend/`

### 1. Folders: `assets/`, `auth/`, `config/`, `maisys/`, `db_maisys.sql`, `db_maisys_portal_features.sql`, `pass_hash.php` → `legacy/`
* **Changes to Functions/Classes/Structures:**
  * Moved (`git mv`, history kept): the whole original PHP system now lives under `legacy/` as the sample/reference for the rebuild. Relative `require`/`include` paths are unchanged since the tree moved as one unit.

### 2. Files: 13 PHP/JS files under `legacy/auth/` and `legacy/maisys/`
* **Changes to Functions/Classes/Structures:**
  * Updated: all 66 hardcoded absolute URLs `/MAI_System/{assets,auth,maisys}/...` → `/MAI_System/legacy/{assets,auth,maisys}/...` (redirect `Location:` headers, asset/script links, fetch/form targets), so the legacy system still runs from its new location.
  * Updated **`$base`** in `legacy/maisys/sidebar.php`: `/MAI_System/maisys` → `/MAI_System/legacy/maisys` (sidebar nav links).

### 3. Folders: `frontend/`, `backend/`
* **Changes to Functions/Classes/Structures:**
  * Added: empty folders for the new system, kept in git with `.gitkeep`.

### 4. File: `.claude/CLAUDE.md`
* **Changes to Functions/Classes/Structures:**
  * Updated: "Stack at a Glance" replaced by "Repository Layout" + "Legacy System" sections reflecting the new structure and the `/MAI_System/legacy/` URL prefix.

## [2026-12-19] - Add `planning/` folder

### 1. Folder: `planning/`
* **Changes to Functions/Classes/Structures:**
  * Added: empty folder for rebuild planning material (plans, notes, decisions), kept in git with `.gitkeep`.

### 2. File: `.claude/CLAUDE.md`
* **Changes to Functions/Classes/Structures:**
  * Updated: "Repository Layout" lists `planning/` and asks Claude to read it before working on `frontend/` or `backend/`.

## [2026-12-19] - Introduce `develop` integration branch

### 1. File: `.claude/GIT_WORKFLOW.md`
* **Changes to Functions/Classes/Structures:**
  * Updated: branch model is now `main` (release only) → `develop` (integration, protected) → `<username>/<area>/<slug>` feature branches cut from `develop`. "Before Coding", "During Development" and "Pull Request" steps now use `develop`; feature PRs target `develop`; merges use `--no-ff`; release is a `develop` → `main` PR.

### 2. File: `.claude/CLAUDE.md`
* **Changes to Functions/Classes/Structures:**
  * Updated: hand-built compare URL in "Git Command Execution" now targets `develop`.

## [2026-12-19] - Team, project context, and onboarding for Lawrence

### 1. File: `.claude/CLAUDE.md`
* **Changes to Functions/Classes/Structures:**
  * Added: "Who You're Working With" — Fabio Tugonon (backend & database) and Lawrence Go (frontend & backend); the developer running the session is the user; Fabio owns schema, DB credentials and GitHub admin; Lawrence is new, so explain git steps and point to `onboarding/`.
  * Added: reading order, "Current Status" (rebuild planning; architecture not chosen), `planning/` as the home for all plans and discussions, note that legacy business logic lives in DB triggers.
  * Updated: execution rules (git, local runtime, DB) now hand commands to "the developer" instead of Fabio by name; `gh` check is per-machine; local DB vs. schema-change rule.

### 2. Files: `.claude/TEAM.md`, `.claude/TEAM_RESPONSIBILITIES.md` (new)
* **Changes to Functions/Classes/Structures:**
  * Added: roster and focus areas (equal owners, focus areas not boundaries), branch prefixes `fabio/*` and `lawrence/*`, review rule (the other developer approves every PR; DB structure changes go to Fabio), architecture decisions agreed by both in `planning/`.

### 3. File: `.claude/PROJECT_CONTEXT.md` (new)
* **Changes to Functions/Classes/Structures:**
  * Added: what MAISYS/MUSIKArch is, legacy stack, the five roles and their areas, the Section → Genre → Box → Song → Copy data model, copy slots, dispensing, copy requests, saved scores, audit log, the trigger-enforced business rules, reporting views, and known legacy issues not to carry over.

### 4. Files: `.claude/onboarding/README.md`, `GIT_BASICS.md`, `CLAUDE_CODE_BASICS.md` (new)
* **Changes to Functions/Classes/Structures:**
  * Added: beginner onboarding for Lawrence (Windows, no prior Git) — concepts first, then commands. Setup checklist, running legacy on XAMPP, Git ideas and our `develop` loop, a practice PR, recovery table; how Claude Code works, how our `CLAUDE.md` shapes it, Windows install, permission prompts and modes, first-session prompts, do's and don'ts.

### 5. File: `planning/README.md` (new)
* **Changes to Functions/Classes/Structures:**
  * Added: purpose of `planning/` and its layout (`plans/`, `discussions/`, `decisions/`), naming and status conventions, "Agreed" means both developers signed off via PR review.

### 6. File: `.claude/GIT_WORKFLOW.md`
* **Changes to Functions/Classes/Structures:**
  * Updated: `lawrence/*` branch examples, link to onboarding, review rule (other developer approves; DB changes to Fabio), "One-time GitHub Setup" checklist for Fabio (collaborator, default branch, branch protection).

## [2026-12-19] - Remove pull requests from the workflow; new branch per feature

### 1. File: `.claude/GIT_WORKFLOW.md`
* **Changes to Functions/Classes/Structures:**
  * Removed: "Pull Request" section, PR template, "Code Review & Merge", PR-based release, and "require one approving review" branch protection.
  * Added: "Share the Branch for a Look" (push the branch; the other developer reads it on GitHub's compare view or with `git diff`, without creating a PR; merge only after their OK), "Merge into `develop`" (`git merge --no-ff` locally, then `git push origin develop`), "Clean Up" (delete branch locally and on GitHub), local `develop` → `main` release. Branch protection is now optional and limited to blocking force pushes and deletion.

### 2. File: `.claude/CLAUDE.md`
* **Changes to Functions/Classes/Structures:**
  * Added: every new feature gets a new branch off up-to-date `develop` unless the developer says otherwise; ask if unsure whether a task is a new feature.
  * Added: no pull requests — don't open/suggest one or use `gh pr`; don't merge into `develop` until the developer confirms the other developer's OK.
  * Removed: compare-URL PR rule; "PR descriptions" from the no-co-author rule; "PRs" from the reading list.

### 3. File: `.claude/TEAM_RESPONSIBILITIES.md`
* **Changes to Functions/Classes/Structures:**
  * Updated: "Review and Merging Workflow" — no PRs; the other developer looks at the pushed branch and says OK; the author merges locally and pushes `develop`; schema changes need Fabio's OK.

### 4. Files: `.claude/onboarding/GIT_BASICS.md`, `README.md`, `CLAUDE_CODE_BASICS.md`
* **Changes to Functions/Classes/Structures:**
  * Updated: PR glossary entry replaced with "Diff"; branch section and daily routine steps f–h now "ask Fabio to look → merge with `--no-ff --no-edit` and push → delete branch locally and on GitHub"; "Reviewing Fabio's pull requests" became "Looking at Fabio's branches"; practice PR became a practice merge; added "one feature, one new branch"; `git merge --abort` in the recovery table; merge/delete commands in the cheat sheet. README and Claude Code guide wording updated to match.

### 5. File: `planning/README.md`
* **Changes to Functions/Classes/Structures:**
  * Updated: a decision is Agreed when both have said yes and the file carries `Agreed by: Fabio, Lawrence (YYYY-MM-DD)` (was: via PR review).

## [2026-12-19] - Add `documents/` folder

### 1. Folder: `documents/`
* **Changes to Functions/Classes/Structures:**
  * Added: folder for data gathered to shape the rebuild (requirements, survey/interview notes, forms, sample data), kept in git with `.gitkeep`. Features and the planned app are tentative until this data is in. (Committed in `65907cb`; this entry was added afterwards.)

## [2026-12-19] - Docs-only changes go straight to `develop`

### 1. File: `.claude/GIT_WORKFLOW.md`
* **Changes to Functions/Classes/Structures:**
  * Added: "Docs-Only Changes" section. Anything that isn't code (`.claude/`, `planning/`, `documents/`) is committed directly on `develop` and pushed by either developer, with no branch and no OK needed. The CHANGELOG entry is still required. A commit that touches code is not docs-only.
  * Updated: `develop` takes feature-branch merges plus direct docs commits; feature branches are for new code. Removed the `fabio/docs/…` and `lawrence/docs/…` branch examples.

### 2. File: `.claude/CLAUDE.md`
* **Changes to Functions/Classes/Structures:**
  * Added: Git rule "Docs-only changes go straight to `develop`" (both developers; mixed docs+code counts as code).
  * Added: `documents/` to "Repository Layout".

### 3. File: `.claude/TEAM_RESPONSIBILITIES.md`
* **Changes to Functions/Classes/Structures:**
  * Removed: `fabio/docs/*` and `lawrence/docs/*` from example branches.
  * Added: docs-only exception to "Review and Merging Workflow"; an Agreed decision still needs both names on its `Agreed by:` line.

### 4. Files: `.claude/onboarding/GIT_BASICS.md`, `.claude/onboarding/CLAUDE_CODE_BASICS.md`
* **Changes to Functions/Classes/Structures:**
  * Updated: section 4 (branches) explains the docs exception; the practice merge branch is renamed `lawrence/docs/hello` → `lawrence/practice/hello`, noting it uses a branch only for practice. Claude Code basics item 6 mentions that docs commits go straight to `develop`.

## [2026-12-19] - Draft architecture planning document

### 1. File: `planning/plans/architecture-plan.md`
* **Changes to Functions/Classes/Structures:**
  * Added: first draft (Status: Draft) of the rebuild's architecture plan. No stack is chosen: the architecture will follow the CUGC glee club's requirements. Covers the legacy baseline, known constraints, requirement questions for the client (R1–R21) mapped to the decisions they feed, the process from requirements gathering to agreed decisions, the decisions to be made (D1–D7: hosting, database, backend, frontend, where business rules live, auth/roles, legacy data migration), illustrative architecture shapes, open questions for the team, and next steps.
  * Added: `planning/plans/` folder (first file in it).

## [2026-12-27] - Client interview summary, Music Archives Tags design, `.gitignore`

### 1. File: `planning/discussions/2026-12-27-client-interview-system-summary.md`
* **Changes to Functions/Classes/Structures:**
  * Added: draft summary (Status: Draft, for the Glee Club to confirm) of the system as understood from the client interview, the *A- CUGC Music Archives Master List* and the *Music Archives Tags* design: what the system is, the accounts (Conductor, Assistant Conductor, Custodian; members don't log in), and the workflows and data it covers.
  * Added: `planning/discussions/` folder (first file in it).

### 2. Files: `documents/MUSIC ARCHIVES TAGS.docx`, `documents/MUSIC ARCHIVES TAGS.pdf`
* **Changes to Functions/Classes/Structures:**
  * Added: the client's Music Archives Tags design (Word original and PDF), used as a source for the summary above.

### 3. File: `.gitignore`
* **Changes to Functions/Classes/Structures:**
  * Added: keeps client files with sensitive or licensed content local and out of git: `documents/bayan umawit.pdf` and `documents/A- CUGC Music Archives Master List.*`.

## [2026-12-27] - Figma mockup of the new system (exports), PWA requirement

### 1. Folder: `documents/mockup/`
* **Changes to Functions/Classes/Structures:**
  * Added: PNG exports of the 9 screens from the Figma file *MAISYS – New System Mockup* (Login, Dashboard, Music Catalog, Member List, Print & Release, Lost & Penalties, Reports & Summaries, Logs, Accounts). Built in the legacy visual style; names, page counts and totals are sample data, and the logo is a placeholder.

### 2. File: `documents/text.txt`
* **Changes to Functions/Classes/Structures:**
  * Added: Figma "Copy as CSS" export of the same 9 screens (sizes, colours, typography, text), used as the reference for the frontend prototype.

### 3. File: `planning/discussions/2026-12-27-client-interview-system-summary.md`
* **Changes to Functions/Classes/Structures:**
  * Updated: section 11 (Using the System) — the system is built as a Progressive Web App (PWA), installable on a laptop.

## [2026-12-27] - Frontend prototype: 9 mockup screens in React + Vite, installable as a PWA

> Prototype only: sample data, no backend, no real sign-in. Using React + Vite here does not settle decision D4 (frontend approach); that needs a file in `planning/decisions/` agreed by Fabio and Lawrence.

### 1. Files: `frontend/package.json`, `frontend/vite.config.js`, `frontend/index.html`, `frontend/README.md`
* **Changes to Functions/Classes/Structures:**
  * Added: Vite + React project (`react`, `react-dom`, `react-router-dom`; dev: `vite`, `@vitejs/plugin-react`, `vite-plugin-pwa`) with `dev`, `build` and `preview` scripts.
  * Added: **`VitePWA()`** config — web app manifest (name *MUSIKArch — CUGC Music Archive*, theme `#7b171a`, standalone), auto-updating service worker, SPA navigation fallback, Google Fonts runtime caching, service worker enabled in dev.
  * Added: README explaining that this is a prototype, the routes, the folder layout and how to run it.

### 2. Files: `frontend/public/favicon.svg`, `frontend/public/icons/*.png`
* **Changes to Functions/Classes/Structures:**
  * Added: favicon and PWA icons (192, 512, maskable 512, Apple touch 180) based on the sidebar brand mark (gold mark, burgundy music note). The Glee Club crest is not used yet.

### 3. Files: `frontend/src/styles/tokens.css`, `frontend/src/styles/app.css`
* **Changes to Functions/Classes/Structures:**
  * Added: design tokens from the Figma "MAISYS Color" variables and effect styles (`documents/text.txt`).
  * Added: component classes named after the legacy stylesheets (`.sidebar`, `.sidebar-nav a.active`, `.main-content`, `.page-head`, `.card-panel`, `.panel-title`, `.stat-grid`/`.stat-card`, `.quick-grid`, `.activity-item`, `.quick-actions`, `.crud-toolbar`/`.icon-action`, `.btn-gold`, `.table`, `.table-pagination`, login `.login-modal`/`.modal-visual`/`.modal-form`), plus new ones for the catalog tree, tag preview (`.archive-tag`, `.score-page`) and key/value rows. Legacy breakpoints (1100, 992, 820, 640px), including the slide-in sidebar.

### 4. Files: `frontend/src/main.jsx`, `frontend/src/App.jsx`, `frontend/src/components/*.jsx`
* **Changes to Functions/Classes/Structures:**
  * Added **`App()`**: routes `/login`, then `/dashboard`, `/catalog`, `/members`, `/print`, `/lost`, `/reports`, `/logs`, `/accounts` inside **`AppLayout()`** (sidebar + content, mobile menu).
  * Added **`Sidebar()`** (`NAV_ITEMS`), **`Icon()`** (the 34 mockup icons), and `ui.jsx`: **`Button`**, **`IconAction`**, **`Badge`**, **`StatCard`**/**`StatGrid`**, **`Card`**, **`PageHead`**, **`Tabs`**, **`Field`**, **`ActivityItem`**, **`QuickAction`**, **`KeyValue`**, **`DataTable`**.

### 5. Files: `frontend/src/pages/*.jsx`, `frontend/src/data/sample.js`
* **Changes to Functions/Classes/Structures:**
  * Added: one page per mockup screen — **`Login`**, **`Dashboard`**, **`MusicCatalog`** (section tabs, genre/box tree, songs table), **`MemberList`** (voice filters, approve), **`PrintRelease`** (approve/reject, tag position Left/Centre/Right with saved position, copy preview with **`ArchiveTag`**), **`LostPenalties`** (Paid/Returned actions, ₱20 per page, receipt panel, Damaged tab), **`Reports`** (four summaries, PDF export via print), **`Logs`** (search and type filters), **`Accounts`** (create custodian account).
  * Added: sample data from the mockup (song titles and codes from Section A of the Master List; member names, page counts, totals and dates are made up).

### 6. File: `.gitignore`
* **Changes to Functions/Classes/Structures:**
  * Updated: ignores `frontend/node_modules/`, `frontend/dist/` and `frontend/dev-dist/`.

## [2026-12-27] - Frontend prototype: lock dependency versions

### 1. File: `frontend/package-lock.json`
* **Changes to Functions/Classes/Structures:**
  * Added: the lockfile from the first `npm install`, so builds and the Cloudflare Pages deploy for the client review use the exact package versions that were tested.

## [2026-12-27] - Ignore Wrangler's local folder

### 1. File: `.gitignore`
* **Changes to Functions/Classes/Structures:**
  * Updated: ignores `frontend/.wrangler/`, the local cache Wrangler creates when deploying the prototype to Cloudflare Pages.
