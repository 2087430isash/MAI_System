# Git Basics — How It Works, Then How We Use It

This guide assumes you've never used Git. Read sections 1–4 slowly; they're the ideas. Everything after
that is commands, and the commands only make sense once the ideas click.

---

## 1. What problem Git solves

Without Git, sharing code looks like this: `project_final.zip`, `project_final_v2.zip`,
`project_final_v2_FABIO_FIXED.zip`. Nobody knows which is newest, and two people editing the same file
overwrite each other.

Git fixes this by keeping a **history of save points** for the whole project. You can see what changed,
who changed it and why, go back to any earlier point, and let two people work side by side, then
combine their work safely.

## 2. The key ideas

| Word | What it means |
|---|---|
| **Repository (repo)** | The project folder plus its full history. The history lives in a hidden `.git` folder inside it. |
| **Commit** | A save point: a snapshot of the project, with a message saying what changed and why. Commits are permanent and stack up into the history. |
| **Staging** | Choosing *which* changes go into the next commit. You edit files, then `git add` the ones you want, then commit. Think of it as packing a box before sealing it. |
| **Branch** | A separate line of commits. You make your own branch to work on something without touching anyone else's work. |
| **Merge** | Combining one branch's commits into another. |
| **Remote / `origin`** | The copy of the repo on GitHub. Your PC has its own full copy; `origin` is the shared one. |
| **Clone** | Downloading the repo from GitHub to your PC, once. |
| **Push** | Sending your new commits from your PC up to GitHub. |
| **Pull** | Bringing other people's new commits down from GitHub to your PC. |
| **Pull Request (PR)** | A request on GitHub that says "please review my branch and merge it in." This is where the other developer checks your work. |
| **Conflict** | When two branches changed the *same lines* of the same file, Git can't decide which to keep, so it asks you. |

## 3. The three places your changes live

```
  Your working folder  --git add-->  Staging area  --git commit-->  Your local history  --git push-->  GitHub (origin)
   (files you edit)                  (packed box)                  (sealed save points)              (shared copy)
                                                                          ^                                |
                                                                          +-------- git pull --------------+
```

Nothing reaches GitHub until you **push**, and nothing from GitHub reaches you until you **pull**.
That's why "I committed it" and "Fabio can see it" are not the same thing.

## 4. How our team uses branches

We have three kinds of branch:

```
main      ●─────────────────────────────────────────●   (release-ready only, frozen)
           \                                        /
develop     ●──────●───────────────●───────────────●     (shared, current work)
                    \             / \             /
lawrence/frontend/…  ●──●──●─────●   \           /       (your branch)
                                      ●──●──●───●        (fabio/db/… — his branch)
```

- **`main`**: the finished, release-ready version. Nobody works on it directly.
- **`develop`**: where everyone's finished work comes together. Nobody commits to it directly either.
  Work arrives only through reviewed pull requests.
- **Your branch**, named `lawrence/<area>/<short-description>` (e.g. `lawrence/frontend/login-screen`):
  where you actually work. Create it from `develop`, then open a PR back into `develop` when you're done.
  Fabio reviews it, it gets merged, and the branch is deleted.

Why bother? Your half-finished work never breaks the shared version, and every change gets a second
pair of eyes.

---

## 5. One-time setup (Windows)

1. **Install Git for Windows** from https://git-scm.com/download/win. The default options are fine. It
   gives you **Git Bash**, a terminal where all the commands in this guide work exactly as written.
   It also installs **Git Credential Manager**, which handles signing in to GitHub for you.
2. **Tell Git who you are.** Open Git Bash and run (use the email on your GitHub account):
   ```bash
   git config --global user.name "Lawrence Go"
   git config --global user.email "you@example.com"
   ```
   Every commit you make is labelled with this name and email.
3. **Check it worked:**
   ```bash
   git --version
   git config --global --list
   ```

## 6. Getting the project onto your PC

You do this **once**. We clone into XAMPP's web folder so the legacy system can run at
`http://localhost/MAI_System/legacy/...`.

```bash
cd /c/xampp/htdocs
git clone https://github.com/2087430isash/MAI_System.git
cd MAI_System
git checkout develop
```

- `cd` moves into a folder. In Git Bash, `C:\xampp\htdocs` is written `/c/xampp/htdocs`.
- `git clone` downloads the repo and its whole history into a new `MAI_System` folder.
- `git checkout develop` switches to the `develop` branch. You always start work from here.

The first time Git talks to GitHub, a browser window asks you to sign in. That's Git Credential
Manager, and after that it remembers you.

## 7. Your daily routine

Every piece of work follows the same loop. Here's each step and what it does.

### a. Start from the latest `develop`
```bash
git checkout develop
git pull origin develop
```
This switches to `develop` and downloads anything Fabio merged since you last looked. **Always do this
before starting new work**, so you begin from the current state.

### b. Make your branch
```bash
git checkout -b lawrence/frontend/login-screen
```
`-b` means "create a new branch and switch to it." Your branch starts as an exact copy of `develop`.

### c. Work, then check what changed
Edit files in VS Code as usual. Then:
```bash
git status
```
This is the command you'll run most. It tells you which branch you're on, which files changed, and
which are staged. **Read it before every `add` and `commit`.**

To see the exact lines you changed:
```bash
git diff
```

### d. Stage and commit
```bash
git add frontend/login.html frontend/login.css
git commit -m "feat: add login screen layout"
```
- Add files **by name**. Avoid `git add .` until you're comfortable, because it grabs everything,
  including files you didn't mean to commit (like your local `db_con.php` password change).
- Start the message with a prefix: `feat:` new feature, `fix:` bug fix, `docs:` documentation,
  `chore:` housekeeping. Then say *what* changed in plain words.
- Commit small and often. Five small commits are easier to review than one giant one.
- Our rule: every change also gets an entry in `.claude/CHANGELOG.md` before you push. Claude will do
  this for you if it made the change.

### e. Push your branch to GitHub
The first time you push a new branch:
```bash
git push -u origin lawrence/frontend/login-screen
```
`-u` links your local branch to the GitHub one, so after this you only need:
```bash
git push
```

### f. Open a pull request
Open this link in your browser (put your branch name at the end):
```
https://github.com/2087430isash/MAI_System/compare/develop...lawrence/frontend/login-screen
```
Check that it says **base: develop ← compare: your-branch**, then click **Create pull request**. Fill it in:
```
Title: Add login screen layout

Completed:
- ...

Tested:
- ...

Known issues:
- ...
```

### g. Review and merge
Fabio reviews it. If he asks for changes, make them on the **same branch**, then commit and push again.
The PR updates by itself. Once he approves, it's merged into `develop`.

### h. Clean up
```bash
git checkout develop
git pull origin develop
git branch -d lawrence/frontend/login-screen
```
This brings the merged work down and deletes your old branch locally. `-d` refuses if the branch isn't
merged, so it's safe. Then start the loop again for the next task.

## 8. Reviewing Fabio's pull requests

You're the reviewer for his work, just as he is for yours. On the PR page on GitHub:
1. Open **Files changed**. Green lines were added and red lines were removed.
2. Click a line's **+** to leave a question or comment. "I don't understand this part" is a good review comment.
3. When you're satisfied, click **Review changes → Approve**.

You don't need to be an expert to review. Reading other people's code is one of the fastest ways to learn.

## 9. Your first pull request (practice)

Do this once to practise the whole loop on something harmless:

1. `git checkout develop` then `git pull origin develop`
2. `git checkout -b lawrence/docs/hello`
3. Create `planning/discussions/2026-12-xx-lawrence-hello.md` (put in today's date) and write a few
   lines: what you've read so far and any questions.
4. `git status`, then `git add planning/discussions/2026-12-xx-lawrence-hello.md`
5. `git commit -m "docs: add Lawrence's first planning note"`
6. `git push -u origin lawrence/docs/hello`
7. Open the compare link, create the PR, and tell Fabio.

## 10. When things go wrong

| Situation | What to do |
|---|---|
| "I edited a file and want to throw away my changes" | `git restore <file>`. ⚠️ The changes are gone for good. |
| "I staged a file by mistake" | `git restore --staged <file>`. This unstages it and keeps your edits. |
| "I'm on the wrong branch but haven't committed" | `git checkout -b <new-branch-name>`. Your edits move with you. |
| `git pull` or a merge says **CONFLICT** | Don't panic. Open the file in VS Code; it highlights the clashing parts with *Accept Current / Accept Incoming / Accept Both*. Pick the right version, save, then `git add <file>` and `git commit`. If unsure, stop and ask. |
| `git push` is **rejected** | Someone pushed to your branch first. Run `git pull`, then `git push`. |
| Anything else | Run `git status`, copy the output, and ask Fabio or Claude. Don't guess. |

**Never run these unless Fabio tells you to:** `git push --force`, `git reset --hard`, `git clean -fd`.
They delete work and can't be undone.

## 11. Cheat sheet

```bash
git status                         # where am I, what changed?  (run it constantly)
git checkout develop               # switch to develop
git pull origin develop            # get the latest develop
git checkout -b lawrence/<area>/<slug>   # start a new branch
git diff                           # see exact line changes
git add <file>                     # stage a file
git commit -m "feat: ..."          # save a snapshot
git push -u origin <branch>        # first push of a branch
git push                           # later pushes
git log --oneline -10              # last 10 commits
git branch -a                      # list all branches
```
