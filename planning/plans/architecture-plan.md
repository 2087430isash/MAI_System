# MAISYS Rebuild — Architecture Planning

**Status:** Draft
**Started:** 2026-12-19
**Owners:** Fabio, Lawrence

> This plan does **not** choose a stack. The architecture for `frontend/` and `backend/` depends on what
> the client — the **CUGC glee club** — needs. This document lays out how we get from their requirements
> to an agreed architecture, and which requirements drive which decision.

---

## 1. Principle

**Requirements first, architecture second.** No framework, language, database engine or hosting option
is picked until:

1. the glee club's requirements are gathered and saved in [`documents/`](../../documents/),
2. they are summarized into a requirements list (section 5, phase 2), and
3. the options are compared against that list and the decision is written in `planning/decisions/`
   with `Agreed by: Fabio, Lawrence (YYYY-MM-DD)`.

The legacy system ([`legacy/`](../../legacy/)) is the starting point for *what the system does*. It is not
a requirement in itself. The client confirms which parts still match how they work.

---

## 2. Where We Start: the Legacy Baseline

What exists today, from [PROJECT_CONTEXT.md](../../.claude/PROJECT_CONTEXT.md) and the code:

| Area | Legacy today |
|---|---|
| Purpose | Track the club's physical music scores: where each song is filed, copies, who holds which copy, returns. |
| Roles | Administrator, Moderator, Conductor (share the admin area), Custodian, Member. |
| Screens | ~20 pages: admin (dashboard, users, archive catalog, settings, reports, audit logs), custodian (dispense, receive, records, inventory, requests), member (catalog, issued copies, history, saved scores, requests). |
| Data model | Section → Genre → Box → Song → Copy; copy slot rules by voice part; dispensing + items; copy requests; favorites; audit log. 11 tables, 6 views. |
| Business rules | ~40 triggers: dispensing validation, copy status changes, auto-closing dispensings, full audit logging. |
| Stack | Plain PHP + mysqli, MariaDB, Bootstrap 5 via CDN, PHP sessions, name + passkey login. |
| Known problems | Hardcoded DB secrets, prefilled default passkey, hardcoded `/MAI_System/legacy/` URLs, unreachable Moderator page. |

Whatever architecture we choose has to be able to carry this scope, unless the client tells us
some of it is no longer needed.

---

## 3. Constraints We Already Know

These hold no matter what the client says:

- **Team of two.** Fabio (backend & database) and Lawrence (frontend & backend, new to Git). The stack has
  to be learnable and workable by both.
- **Mixed dev machines.** Fabio on Linux, Lawrence on Windows. Local setup must work on both.
- **Business rules must be kept** (PROJECT_CONTEXT.md, "Business Rules Enforced in the Database"),
  either in the database or in the backend. Where they live is a decision of its own (D5 below).
- **No secrets in the repo.** Config comes from environment files that aren't committed.
- **No hardcoded base URLs.** The app must not break when its path or host changes.
- **Legacy data may need migrating.** The schema uses MariaDB-specific syntax (`PERSISTENT` generated
  columns), so the target database affects how hard migration is.

---

## 4. Requirements That Drive the Architecture

These are the questions for the glee club. Each one is listed with the decision it feeds. Answers go
into `documents/` (interview notes, survey results, sample data), and get summarized back here or in a
requirements file.

> Phrase these as questions to the client. Don't propose new features to them. Anything beyond legacy
> only enters scope if **they** ask for it.

### 4.1 Users and access

| # | Question for the client | Why it matters | Feeds |
|---|---|---|---|
| R1 | How many members, custodians and admins/officers use the system? How many at the same time (e.g. during rehearsal)? | Sizing, hosting tier, whether a simple single server is enough. | D1, D2 |
| R2 | Where do people use it: in the archive room, at rehearsal, at home, off campus? | Whether it must be reachable over the internet or only on a local network. | D1 |
| R3 | Which devices: desktop/laptop, phones, tablets? | Responsive web vs. a mobile app; frontend approach. | D4 |
| R4 | Is there reliable internet where scores are dispensed and returned? | Whether offline use is needed (a big architecture driver if yes). | D1, D3, D4 |
| R5 | How should people log in: name + passkey as today, university email, university accounts/SSO? | Auth design, possible integration with the school's systems. | D6 |

### 4.2 Hosting, budget and handover

| # | Question for the client | Why it matters | Feeds |
|---|---|---|---|
| R6 | Where can the system run: a university server, a club-owned computer, a cloud service? Does the university have rules about hosting? | Decides the deployment model and narrows the stack to what the host supports. | D1, D2 |
| R7 | Is there a budget for hosting, a domain, or paid services? Who pays, and for how long? | Free-tier vs. paid hosting; managed services vs. self-hosted. | D1 |
| R8 | **Who maintains the system after us?** What technical skill will they have? | Strongest push toward simple, widely known, low-maintenance technology. | D1–D4 |
| R9 | Who does backups today, and how much data loss is acceptable? | Backup/restore approach, managed vs. self-run database. | D2 |

### 4.3 Workflows (confirm legacy, capture gaps)

| # | Question for the client | Why it matters | Feeds |
|---|---|---|---|
| R10 | Walk through dispensing and returning copies today. Does the legacy flow match? What's missing or wrong? | Confirms the core workflow and its rules before we port them. | D5 |
| R11 | Are the five roles right? What actually differs between Administrator, Moderator and Conductor? | Permission model; the unused Moderator area. | D6 |
| R12 | Are copy slot ranges per voice part (Conductor, Assistant, Soprano, Alto, Others) still how copies are assigned? Tenor/Bass? | Data model for slots and voice parts. | Schema |
| R13 | Copy requests: should a request reserve a copy? (Legacy: it doesn't.) | Inventory rules. | D5 |
| R14 | Which reports and audit views are actually used? Do they need exports (PDF, Excel, print)? | Reporting layer, export libraries. | D3 |
| R15 | Do they need anything legacy doesn't do? Only record what *they* raise. Examples to listen for: storing digital copies of scores, notifications for overdue copies, labels or codes on physical copies. | Each of these, if wanted, changes the architecture: file storage, email/SMS, scanning. | D1, D3, D4 |

### 4.4 Data and privacy

| # | Question for the client | Why it matters | Feeds |
|---|---|---|---|
| R16 | Is the legacy system in use with real data? Is other data kept elsewhere (spreadsheets, paper logs)? | Size and shape of the migration. | D7 |
| R17 | Roughly how many songs, boxes and copies are in the archive? | Data volume (expected small, but confirm). | D2 |
| R18 | What personal data about members is stored, and are there university or legal privacy rules to follow? | Data handling, access control, retention, hosting location. | D1, D6 |
| R19 | How long must records (dispensing history, audit logs) be kept? | Retention and archiving. | D2 |

### 4.5 Timeline

| # | Question for the client | Why it matters | Feeds |
|---|---|---|---|
| R20 | When do they need it? Is there a fixed date (term, season, event)? | Scope of the first release; how ambitious the stack can be. | All |
| R21 | Can legacy keep running in parallel until the new system is ready? | Cutover and migration plan. | D7 |

---

## 5. Process

| Phase | What happens | Output | Where |
|---|---|---|---|
| **0. Prep** *(now)* | This plan. Review the legacy baseline. Prepare the interview questions (section 4). | This file | `planning/plans/` |
| **1. Gather** | Meet the glee club: the conductor, custodian(s)/librarian, officers, and a few members. Interview them, walk through the legacy screens with them, look at the physical archive, collect sample data. | Interview notes, survey results, sample data | `documents/` |
| **2. Analyse** | Turn the notes into a requirements list: functional (must / should / could) and non-functional (access, hosting, maintenance, privacy, timeline). Confirm it with the client. | `requirements.md` | `planning/plans/` |
| **3. Options** | Draft 2–3 architecture options and score each against the requirements. | `architecture-options.md` | `planning/plans/` |
| **4. Decide** | Fabio and Lawrence agree on one option per decision (section 6). | `001-…`, `002-…` decision files | `planning/decisions/` |
| **5. Prepare to build** | Legacy-data migration plan, folder structure for `frontend/` and `backend/`, local setup guide for Linux and Windows. | Migration plan, setup docs | `planning/plans/`, `.claude/` |

Meeting notes from each step go in `planning/discussions/YYYY-MM-DD-topic.md`.

---

## 6. Decisions This Plan Will Produce

Each becomes one numbered file in `planning/decisions/` once agreed. The order matters: hosting
limits the rest.

| ID | Decision | Depends mostly on |
|---|---|---|
| D1 | Deployment and hosting model (where it runs, who operates it) | R2, R4, R6, R7, R8, R18 |
| D2 | Database engine (stay on MySQL/MariaDB or move) and backup approach | R6, R9, R16, R17, R19 |
| D3 | Backend: language, framework, API style | R8, R14, R15, team skills |
| D4 | Frontend approach: server-rendered pages vs. a client-side app, responsive vs. mobile | R3, R4, R8 |
| D5 | Where business rules live: database triggers (as legacy) vs. backend code vs. both | R10, R13, D2, D3 |
| D6 | Authentication and roles/permissions | R5, R11, R18 |
| D7 | Legacy data migration and cutover | R16, R21, D2 |

---

## 7. Architecture Shapes to Compare (illustrative only)

These are **not proposals**. They show how the answers above push toward different shapes. The real
options go in `architecture-options.md` after phase 2.

| Shape | What it is | Favoured if the client says… |
|---|---|---|
| **A. Server-rendered web app** | One application renders the pages and talks to the database. Closest to legacy, but structured, with config and no hardcoded URLs. | Simple hosting (R6), low budget (R7), successors with modest skills (R8), mostly desktop use (R3). |
| **B. Separate frontend + API** | A client-side frontend talks to a backend API. | Heavy phone use or a later mobile app (R3), richer interaction, offline needs (R4). |
| **C. Managed backend service** | A hosted database, auth and storage service, with a thin frontend. | No server to run (R6), nobody to maintain servers (R8), and a fitting budget or free tier (R7). Watch for lock-in and privacy (R18). |

Scoring criteria for phase 3: fit to requirements, hosting cost, ease of maintenance after handover,
learning curve for both of us, how well business rules and audit logging carry over, migration effort.

---

## 8. Open Questions for the Team

1. Who is our contact at the glee club, and who should we interview (conductor, custodian, officers, members)?
2. When can we schedule the first meeting?
3. Is this rebuild tied to a school requirement (e.g. a capstone or course) that sets deliverables,
   documents or deadlines of its own?
4. Interviews only, or a short survey for members too?
5. Is the legacy system in use by the club right now? (Affects R16 and R21.)

---

## 9. Next Steps

- [ ] Fabio and Lawrence review this draft and answer section 8.
- [ ] Turn section 4 into an interview guide (and a member survey if wanted).
- [x] Meet the glee club; save notes and sample data in `documents/`. *(2026-12-27: see
  [the interview summary](../discussions/2026-12-27-client-interview-system-summary.md).)*
- [ ] Write `requirements.md` and confirm it with the client. *(Drafted 2026-12-27: [requirements.md](requirements.md); not yet confirmed.)*
- [ ] Draft `architecture-options.md`. *(Drafted 2026-12-27 as [architecture-proposal.md](architecture-proposal.md): options and a recommendation for D1–D7; plan only.)*
