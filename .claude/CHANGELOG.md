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
