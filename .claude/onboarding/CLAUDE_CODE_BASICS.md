# Claude Code Basics — How It Works, Then How We Use It

Read [GIT_BASICS.md](GIT_BASICS.md) first. Claude Code works inside a Git repo, and its rules here
lean on Git ideas.

---

## 1. What Claude Code is

Claude Code is an AI assistant that runs **inside your project folder**. Unlike a chat website, it can:

- **read** any file in the project,
- **search** the code,
- **edit and create** files,
- **run commands** in a terminal,

and it asks your permission for anything that changes files or runs commands (more in section 5).

Think of it as a capable pair programmer who has read every file but **can still be wrong**. You stay
the one responsible for what gets committed.

## 2. How it knows about our project

Each session starts fresh, with no memory of yesterday's conversation. What it knows comes from
files it reads automatically:

- **`.claude/CLAUDE.md`**: the project's rulebook. Claude loads it at the start of every session.
  It tells Claude who's on the team, what MAISYS is, and how it must behave.
- The other files in **`.claude/`** (project context, team, git workflow, changelog), which `CLAUDE.md`
  tells it to read.
- **`planning/`**, where our decisions are written down. If a decision isn't written there, Claude
  doesn't know it was made.

So **writing things down is how you teach Claude.** If you correct it on something that will come up
again, add it to `planning/` or ask Claude to suggest a line for `CLAUDE.md`.

## 3. The rules our `CLAUDE.md` gives it

You'll see these behaviours every time, and they're on purpose:

1. **It plans before it changes anything.** For each task it first tells you its understanding of the
   task, the files it expects to touch, any dependencies, and its questions. Then it **waits for your
   "yes."** Read the plan. This is your best chance to catch a misunderstanding.
2. **It won't push, start servers, or touch the database itself.** For `git push`, starting XAMPP or
   importing SQL, it gives you the exact command to run in your own terminal, one at a time, and
   asks whether it worked. Local Git commands (`status`, `commit`, `branch`) it can run itself.
3. **It updates `.claude/CHANGELOG.md`** with every change it hands you to push.
4. **It doesn't invent features.** For the rebuild, what exists is what's in `legacy/` plus what's
   agreed in `planning/`.
5. **It explains Git steps to you** before asking you to run them (`CLAUDE.md` tells it you're new).
6. **It starts a new branch for every new code feature** (unless you tell it not to), and it won't merge
   into `develop` until you confirm Fabio said OK. We don't use pull requests, so it won't open one.
   Docs-only changes (`.claude/`, `planning/`, `documents/`) are the exception: it commits those
   straight on `develop` and gives you the push command.

## 4. Install on Windows

You need **Git for Windows** installed first (see [GIT_BASICS.md](GIT_BASICS.md#5-one-time-setup-windows)),
because Claude Code uses Git Bash to run commands.

1. Open **PowerShell** and run the installer from the official docs:
   https://docs.claude.com/en/docs/claude-code/setup. At the time of writing it's
   ```powershell
   irm https://claude.ai/install.ps1 | iex
   ```
   If the docs show a different command, follow the docs.
2. Close and reopen your terminal, then check it installed: `claude --version`
3. **Sign in.** Run `claude` in any folder. It opens a browser to log in with your Claude account (ask
   Fabio which account or plan the team is using).
4. **(Optional) VS Code extension.** In VS Code, open Extensions, search **"Claude Code"** (by
   Anthropic), and install it. You get the same assistant in a side panel next to your code.

## 5. Permission prompts: read them

When Claude wants to edit a file or run a command, it stops and shows you exactly what it wants to do:

```
Claude wants to run:  git commit -m "feat: add login screen layout"
  1. Yes
  2. Yes, and don't ask again for this command
  3. No, and tell Claude what to do differently
```

- **Read the command or the diff before choosing.** This is the safety net.
- Choose **No** and type what you want instead. Saying no is normal and doesn't break anything.
- Be careful with **"don't ask again."** Only use it for harmless read-only commands like `git status`
  or `ls`.
- **Never approve** without understanding: `git push --force`, `git reset --hard`, anything with `rm`
  or `del`, or anything touching passwords or `.env` files. If unsure, choose No and ask *"what does
  this do?"*

**Modes** (press **Shift+Tab** to cycle them; the current mode shows at the bottom of the screen):
- **Default**: asks before every edit and command. **Use this while you're learning.**
- **Accept edits**: edits files without asking, still asks before commands.
- **Plan mode**: reads and plans only and changes nothing. Great for "help me understand X."

Don't turn on any "bypass permissions" setting. We deliberately don't use it in this repo.

## 6. Your first session

1. Open Git Bash (or the VS Code terminal) in the project:
   ```bash
   cd /c/xampp/htdocs/MAI_System
   claude
   ```
2. Try questions first. They change nothing and teach you the project:
   - *"Explain how dispensing a copy works in the legacy system, from the custodian's screen down to the database triggers."*
   - *"What can a Member do that a Custodian can't?"*
   - *"Walk me through what `git status` is telling me right now."*
3. Then a small real task, and watch the plan-then-approve loop:
   - *"Create my practice planning note in `planning/discussions/` and walk me through committing it on a new branch."*

## 7. Working well with it

- **Be specific.** "Fix the form" is vague. "On the dispense screen, the expected-return date accepts a
  date before today; it shouldn't" gives Claude something to work with.
- **One task per conversation.** Type **`/clear`** when you switch to something unrelated, so old
  context doesn't confuse it.
- **Point at files** with `@`, e.g. *"look at @legacy/maisys/custodian/html/dispense.php"*.
- **Stop it anytime** with **Esc**. If it's heading the wrong way, stop it and redirect.
- **Check its work.** Read the diff it shows, run the page yourself, and run `git diff` before committing.
  If it says "done," verify.
- **Ask it to explain.** "Why did you do it that way?" and "What would break if…?" are great prompts
  while you're learning.

## 8. Don'ts

- Don't paste passwords, API keys or the team's DB password into the chat.
- Don't let it commit `legacy/config/db_con.php` with your local change, or any `.env` file.
- Don't accept a change you don't understand. Ask first.
- Don't use it to skip the look-before-merge step. Its work still goes on its own branch, Fabio looks
  at it, and you merge only after his OK.

## 9. Handy commands inside Claude Code

| Type | What it does |
|---|---|
| `/help` | Lists commands. |
| `/clear` | Starts a fresh conversation (same project). |
| `/permissions` | Shows which commands you've allowed without asking. |
| `!` + command | Runs a shell command yourself, e.g. `!git status`, without leaving Claude. |
| `@` + path | Points Claude at a file or folder. |
| **Esc** | Stops what Claude is doing. |
| **Shift+Tab** | Cycles Default → Accept edits → Plan mode. |

More: https://docs.claude.com/en/docs/claude-code/overview
