# MAISYS - Git Workflow

We don't use pull requests. Feature branches (code) are pushed so the other developer can look at
them, then merged into `develop` **locally** and `develop` is pushed. Docs-only changes skip the
branch and go straight to `develop` (see Docs-Only Changes).

## Branches
- `main`: Frozen until final, release-ready code. Never commit directly; it only moves on a release (see Release).
- `develop`: Integration branch — the current, shared state of development. It receives merges of feature branches, plus docs-only commits made directly on it. Never commit code directly.
- `<username>/<area>/<slug>`: Individual feature branches for **new code**, branched off `develop`. `area` is the part of the system being touched. The prefix is the owner's, per [TEAM_RESPONSIBILITIES.md](TEAM_RESPONSIBILITIES.md). Examples:
  - `fabio/db/copy-requests-table`
  - `fabio/backend/auth-api`
  - `lawrence/frontend/custodian-dispense-screen`
  - `lawrence/backend/catalog-endpoints`

New to Git? Read [onboarding/GIT_BASICS.md](onboarding/GIT_BASICS.md) first. It explains every step below.

## Docs-Only Changes
Docs are everything that isn't code: `.claude/` files, `planning/`, and `documents/`. Either developer
commits them **directly on `develop`** and pushes. No branch, and no need to wait for the other
developer's OK.
```bash
git checkout develop
git pull origin develop
# edit the docs, and add an entry to .claude/CHANGELOG.md
git add <files> .claude/CHANGELOG.md
git commit -m "docs: <what changed>"
git push origin develop
```
- A commit that touches any code (anything in `frontend/`, `backend/`, `legacy/`, or the `.sql` schema files) is **not** docs-only. It goes on a feature branch.
- The CHANGELOG entry is still required.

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

## Share the Branch for a Look
1. Push your branch:
   ```bash
   git push -u origin <username>/<area>/<slug>
   ```
2. Tell the other developer it's ready. They can see the changes either way — **neither creates a PR**:
   - **In the browser:** `https://github.com/2087430isash/MAI_System/compare/develop...<username>/<area>/<slug>` shows the diff. Just read it; don't click "Create pull request".
   - **In the terminal:**
     ```bash
     git fetch origin
     git diff develop...origin/<username>/<area>/<slug>
     ```
3. Fix anything they raise on the same branch, commit, and `git push` again.
4. Merge only once they say **OK**.
- Any database structure change must also be OK'd by Fabio (see [TEAM_RESPONSIBILITIES.md](TEAM_RESPONSIBILITIES.md)).

## Merge into `develop`
The branch's author merges it, after the OK:
```bash
git checkout develop
git pull origin develop
git merge --no-ff <username>/<area>/<slug>
git push origin develop
```
- `--no-ff` keeps a merge commit, so each feature branch stays visible in history.
- If the merge stops on a conflict, resolve it, `git add` the files, `git commit`, then push.

## Clean Up
Delete the feature branch locally and on GitHub:
```bash
git branch -d <username>/<area>/<slug>
git push origin --delete <username>/<area>/<slug>
```

## One-time GitHub Setup (Fabio)
These are GitHub settings, not git commands:
- Add Lawrence as a collaborator (Settings → Collaborators).
- Set the default branch to `develop` (Settings → Branches).
- Optional safety net for `main` and `develop` (Settings → Branches → branch protection): **block force pushes and branch deletion**. Don't require pull requests or reviews — direct pushes of merges are how we work.

## Release
`main` only moves when both developers agree `develop` is release-ready — not on every merge:
```bash
git checkout main
git pull origin main
git merge --no-ff develop
git push origin main
git checkout develop
```
