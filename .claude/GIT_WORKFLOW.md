# MAISYS - Git Workflow

## Branches
- `main`: Frozen until final, release-ready code. Protected — never commit directly.
- `<username>/<area>/<slug>`: Individual feature branches, branched off `main`. `area` is the part of the system being touched. Examples:
  - `fabio/db/copy-requests-table`
  - `fabio/admin/audit-log-filters`
  - `fabio/auth/passkey-reset`
  - `fabio/custodian/dispense-flow`

  This repo has no `develop` branch; feature branches merge straight into `main` via PR.

## Before Coding
1. Update your local `main`:
   ```bash
   git checkout main
   git pull origin main
   ```
2. Branch off it:
   ```bash
   git checkout -b <username>/<area>/<slug>
   ```

## During Development
- Work only inside your own branch.
- Commit frequently with descriptive messages (`feat:`, `fix:`, `chore:`, `docs:` prefixes). Never stage `.env` or secrets.
- No `Co-Authored-By: Claude` trailers on commits.
- If `main` moves while you're working, merge it into your branch periodically:
  ```bash
  git checkout main
  git pull origin main
  git checkout <username>/<area>/<slug>
  git merge main
  ```

## Before Pushing
- [ ] Project runs locally (pages load, login works)
- [ ] Schema changes are reflected in `db_maisys.sql` (or a dedicated `.sql` file)
- [ ] No secrets or `.env` files committed
- [ ] No unnecessary/generated files committed
- [ ] `.claude/CHANGELOG.md` updated for this change

## Pull Request
Push your branch and open a PR into `main`. `gh`/`glab` aren't installed, so build the compare URL by hand:

```
https://github.com/2087430isash/MAI_System/compare/main...<username>/<area>/<slug>
```

PR template:
```
Title: <short description>

Completed:
- ...

Tested:
- ...

Known issues:
- ...
```

## Code Review & Merge
- At least one reviewer approves before merging.
- Delete the feature branch after merge.

## Release
- `main` only moves when the team agrees the current state is release-ready — not on every merge.
