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
