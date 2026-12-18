# MAISYS - Git Workflow

## Branches
- `main`: Frozen until final, release-ready code. Protected — never commit directly, and only merged into on a release (see Release).
- `develop`: Integration branch. All feature branches merge here first via PR. Represents the current, shared state of development. Also protected — never commit directly.
- `<username>/<area>/<slug>`: Individual feature branches, branched off `develop`. `area` is the part of the system being touched. The prefix is the owner's, per [TEAM_RESPONSIBILITIES.md](TEAM_RESPONSIBILITIES.md). Examples:
  - `fabio/db/copy-requests-table`
  - `fabio/backend/auth-api`
  - `fabio/docs/rebuild-plan`
  - `lawrence/frontend/custodian-dispense-screen`
  - `lawrence/backend/catalog-endpoints`
  - `lawrence/docs/stack-discussion`

New to Git? Read [onboarding/GIT_BASICS.md](onboarding/GIT_BASICS.md) first. It explains every step below.

## Before Coding
1. Update your local `develop`:
   ```bash
   git checkout develop
   git pull origin develop
   ```
2. Branch off it:
   ```bash
   git checkout -b <username>/<area>/<slug>
   ```

## During Development
- Work only inside your own branch.
- Commit frequently with descriptive messages (`feat:`, `fix:`, `chore:`, `docs:` prefixes). Never stage `.env` or secrets.
- No `Co-Authored-By: Claude` trailers on commits.
- If `develop` moves while you're working, merge it into your branch periodically:
  ```bash
  git checkout develop
  git pull origin develop
  git checkout <username>/<area>/<slug>
  git merge develop
  ```

## Before Pushing
- [ ] Project runs locally (pages load, login works)
- [ ] Schema changes are reflected in the schema `.sql` file(s)
- [ ] No secrets or `.env` files committed
- [ ] No unnecessary/generated files committed
- [ ] `.claude/CHANGELOG.md` updated for this change

## Pull Request
Push your branch and open a PR into `develop`. `gh`/`glab` aren't installed, so build the compare URL by hand:

```
https://github.com/2087430isash/MAI_System/compare/develop...<username>/<area>/<slug>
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
- The **other** developer reviews and approves before merging into `develop`. Nobody merges their own PR unreviewed.
- Any database structure change must be proposed to Fabio (see [TEAM_RESPONSIBILITIES.md](TEAM_RESPONSIBILITIES.md)).
- Merge with a merge commit (`--no-ff`) so each feature branch stays visible in history.
- Delete the feature branch (locally and on the remote) after merge.

## One-time GitHub Setup (Fabio)
These are GitHub settings, not git commands:
- Add Lawrence as a collaborator (Settings → Collaborators).
- Set the default branch to `develop` (Settings → Branches).
- Add branch protection for `main` and `develop`: block direct pushes, require one approving review.

## Release
- `main` only moves when the team agrees `develop` is release-ready — not on every merge. Release by opening a PR from `develop` into `main`:
  ```
  https://github.com/2087430isash/MAI_System/compare/main...develop
  ```
