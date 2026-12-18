# Start Here — Onboarding for MAISYS

Welcome, Lawrence. This folder gets you from zero to your first pull request.

You'll learn two tools:

- **Git**: keeps the history of every change to the project and lets two people work on it at the same
  time without overwriting each other.
- **Claude Code**: an AI assistant that works inside the project with you. It reads the code, explains it,
  and makes changes after you approve them.

Read them in this order. Each guide explains **how the thing works first**, then the commands.

1. [GIT_BASICS.md](GIT_BASICS.md): the ideas behind Git, then our team's daily routine.
2. [CLAUDE_CODE_BASICS.md](CLAUDE_CODE_BASICS.md): what Claude Code does, how our project's rules shape
   it, and how to work with it safely.

Then skim these, which describe the project itself:

- [../PROJECT_CONTEXT.md](../PROJECT_CONTEXT.md): what MAISYS is, its roles, and how the old system works.
- [../TEAM.md](../TEAM.md) and [../TEAM_RESPONSIBILITIES.md](../TEAM_RESPONSIBILITIES.md): who does what and how reviews work.
- [../GIT_WORKFLOW.md](../GIT_WORKFLOW.md): the short, official version of our Git rules.

---

## Setup checklist (Windows)

Work through these once. Each step is explained in the guides above.

- [ ] **GitHub account.** Create one at https://github.com if you don't have one, and send Fabio your username.
- [ ] **Accept the invite.** Fabio adds you to `2087430isash/MAI_System`. GitHub emails you an invitation; accept it.
- [ ] **Install Git for Windows.** See [GIT_BASICS.md → One-time setup](GIT_BASICS.md#5-one-time-setup-windows).
- [ ] **Install VS Code** from https://code.visualstudio.com (the code editor we use).
- [ ] **Install XAMPP** from https://www.apachefriends.org. This is only needed to run the old system (`legacy/`) on your PC.
- [ ] **Clone the project** into `C:\xampp\htdocs\MAI_System`. See [GIT_BASICS.md → Getting the project](GIT_BASICS.md#6-getting-the-project-onto-your-pc).
- [ ] **Install Claude Code** and sign in. See [CLAUDE_CODE_BASICS.md → Install](CLAUDE_CODE_BASICS.md#4-install-on-windows).
- [ ] **Make your first practice pull request.** See [GIT_BASICS.md → Your first PR](GIT_BASICS.md#9-your-first-pull-request-practice).

## Running the legacy system (optional, but useful)

Seeing the old system run makes the rebuild much easier to understand.

1. Open the **XAMPP Control Panel** and click **Start** next to **Apache** and **MySQL**.
2. Go to http://localhost/phpmyadmin, click **Import**, and import `legacy/db_maisys.sql`.
3. Open `legacy/config/db_con.php`. XAMPP's database user `root` has **no password** by default, so
   set `$password = "";` on your PC.
   > ⚠️ This is a local-only change. **Never commit this file.** When you run `git status` it will show
   > as modified. Leave it out of every `git add`. (If you're unsure, ask Claude or Fabio before committing.)
4. Open http://localhost/MAI_System/legacy/maisys/index.php.

For login accounts, ask Fabio. The schema creates no users by itself.

## Where things go

| Folder | What goes there |
|---|---|
| `planning/` | All plans and discussions for the rebuild. Write down decisions here. |
| `frontend/`, `backend/` | The new system (empty until the architecture is agreed). |
| `legacy/` | The old system. Read it, run it, but don't add features to it. |
| `.claude/` | Rules and context for Claude, plus this onboarding folder. |
