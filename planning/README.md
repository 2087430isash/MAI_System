# Planning

All plans and discussions for rebuilding MAISYS live here. The old system is in `../legacy/`; the new
one will be built in `../frontend/` and `../backend/`.

**If it was decided, it's written here.** Claude reads this folder before working on the rebuild, and
anything not written down doesn't exist for the next person (or the next Claude session).

## Layout

| Folder | What goes in it | Example file name |
|---|---|---|
| `plans/` | Proposals and plans: architecture options, feature breakdowns, migration plans, task lists. | `architecture-options.md`, `migration-from-legacy.md` |
| `discussions/` | Meeting notes, chat summaries, open questions, and the decisions that came out of them. | `2026-12-20-stack-discussion.md` |
| `decisions/` | One short file per **agreed** decision: what was decided, why, and what was rejected. | `001-frontend-framework.md` |

Create a folder the first time you need it.

## Conventions

- Markdown (`.md`) files, lowercase-with-dashes names.
- Discussion notes start with the date (`YYYY-MM-DD-topic.md`). Decisions are numbered (`001-`, `002-`, …).
- Put the status at the top of a plan: **Draft**, **Under discussion**, **Agreed**, or **Superseded by …**.
- A decision is **Agreed** only when both Fabio and Lawrence have said yes, and the file carries the
  line `Agreed by: Fabio, Lawrence (YYYY-MM-DD)`. Add the line only after both have agreed.
- Don't delete superseded plans. Mark them superseded, so the history of *why* stays.
