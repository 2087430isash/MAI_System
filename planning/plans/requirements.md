# MAISYS Rebuild — Requirements

**Status:** Draft (plan only — not yet confirmed with the Glee Club)
**Date:** 2026-12-27
**Owners:** Fabio, Lawrence
**Sources:** [client interview summary](../discussions/2026-12-27-client-interview-system-summary.md),
the official Master List and Music Archives Tags (`documents/`), the Figma mockup (`documents/mockup/`).

> Phase 2 of the [architecture plan](architecture-plan.md): the interview answers turned into a
> requirements list. **Must** = the system is not usable without it. **Should** = expected, but the
> first release could work without it. **Could** = nice to have. Every line comes from the client or the
> team; nothing here is new scope.

---

## 1. Functional requirements

### 1.1 Accounts and sign-in

| ID | Requirement | Priority |
|---|---|---|
| F1 | Three account roles: **Conductor**, **Assistant Conductor** (same rights as the conductor) and **Custodian**. Members do not log in. | Must |
| F2 | Sign in with **email and password**. A university edu.ph email is preferred; other emails are allowed. | Must |
| F3 | **Forgotten-password reset** by email. | Must |
| F4 | The conductor or assistant creates the custodian's account. | Must |
| F5 | The custodian cannot add genres or boxes. | Must |

### 1.2 Music catalog

| ID | Requirement | Priority |
|---|---|---|
| F10 | Sections **A Sacred, B Secular, C Commissioned, D Theory**. A song belongs to one section only. | Must |
| F11 | Section → Genre → Box → Song, following the Master List. Box numbers start at 01 in each genre; song numbers start at 01 in each box and continue. | Must |
| F12 | The conductor or assistant sets up Sections B–D and adds genres and boxes. | Must |
| F13 | Per song: title (plain text), lyricist, composer and arranger (separate, each optional), **language (required)**, page count. | Must |
| F14 | In a language box (Marian Songs, Sacred Music, Traditional-Spiritual) the language is filled in automatically; elsewhere the custodian chooses it. *Amen* and *Alleluia* default to English. A song in several languages is "Multilanguage". | Must |
| F15 | The custodian enters the song number by hand, following the Master List. | Must |
| F16 | Upload the **scanned PDF** of each score. The **page count is recorded on upload**. | Must |

### 1.3 Members and copy numbers

| ID | Requirement | Priority |
|---|---|---|
| F20 | A **new member list every semester**: name and voice classification. Typed in (preferred) or uploaded. | Must |
| F21 | Anyone with an account can enter the list; only the **conductor or assistant approves** it. | Must |
| F22 | The system **assigns copy numbers**: 1 Conductor, 2 Assistant, then Soprano 1 → Soprano 2 → Alto 1 → Alto 2 → Tenor 1 → Tenor 2 → Bass 1 → Bass 2 (alphabetical within each), then accompanists, then late joiners at the end. | Must |
| F23 | Late joiners keep the next free number, with a remark that it moves with the next semester's list. | Must |
| F24 | A member who leaves is marked **inactive**; their number stays empty and they are left out of later prints. | Must |
| F25 | Accompanist names are typed; the system suggests names used before. | Should |
| F26 | The custodian is a member too and gets a copy number. | Must |

### 1.4 Printing and releasing

| ID | Requirement | Priority |
|---|---|---|
| F30 | One copy per person: conductor, assistant, every active singer, each accompanist. No extras. | Must |
| F31 | Every print and reprint needs **approval by the conductor or assistant**. | Must |
| F32 | The system **puts the archive tag on page 1** of each copy (Section · Genre · Box · Song · Copy, logo, caption), in colour. | Must |
| F33 | The tag starts at **top centre**; the custodian can move it with a **preview**; the position is **saved per song** for reprints. | Must |
| F34 | The **master copy** is tagged with the COPY box empty. It can be released to **other organisations** with "Courtesy of Capitol University Glee Club"; the release is recorded, kept or returned. | Must |
| F35 | Every print and reprint is recorded: what, who, when. The system counts **how many copies were released**. | Must |

### 1.5 Returns, lost and damaged copies

| ID | Requirement | Priority |
|---|---|---|
| F40 | Copies are collected every practice. Only **lost** and **damaged** copies are recorded; every other copy counts as returned. | Must |
| F41 | **Penalty ₱20 per page**, fixed, the same for every section. | Must |
| F42 | Only an **active** member can be marked as having lost a copy. | Must |
| F43 | A lost copy stays open until **returned** (no penalty, no reprint) or **paid** (case closes, reprint allowed). Reprint only after payment. | Must |
| F44 | The custodian records the payment and the **system generates the receipt**. | Must |
| F45 | Once paid, finding the old copy changes nothing in the system. | Must |
| F46 | Unpaid penalties **do not carry over**: they stay with their semester, the member cannot be cleared for that semester, and the system keeps them until paid. | Must |
| F47 | Damaged copies: condition recorded, **reprinted with approval**, no penalty. | Must |

### 1.6 Records and reports

| ID | Requirement | Priority |
|---|---|---|
| F50 | **Logs** of who did what, and when. | Must |
| F51 | Reports, **exported to PDF**: copies released in the semester and how many; the penalty list. | Must |
| F52 | **List summaries** (catalog, member list, releases and copies, penalties), on screen and PDF. *(Added by the team; to confirm.)* | Should |
| F53 | **No duplicate records** from double clicks or repeated submits (idempotent writes). | Must |

---

## 2. Non-functional requirements

| ID | Requirement | Priority |
|---|---|---|
| N1 | **Web application**, used on **laptops**; built as an installable **PWA**. | Must |
| N2 | Used at school and **at home** (to prepare), so it must be reachable from the internet over HTTPS. | Must |
| N3 | Several people may use it at the same time. Small scale: one choir, about 50 members a semester. | Must |
| N4 | Internet at school is reliable — **offline use is not required**. | — |
| N5 | Hosting: **1st choice the university server**, 2nd a club computer. Preferred setup: backend on the school server, frontend on a cloud host (as AgrisureGIS, which runs on Cloudflare Workers). | Must |
| N6 | **Maintained by us** (the contributors); changes come back to us. | Must |
| N7 | **Backups** kept by the conductor. | Must |
| N8 | Records kept for the whole semester; they change after the semester or summer break. Unpaid penalties are kept until paid. | Must |
| N9 | No secrets in the repository; config from environment files that aren't committed. | Must |
| N10 | No hardcoded base URLs (the legacy system's known issue). | Must |
| N11 | Starts fresh: the old system was never used, and copies already out are ignored. | — |
| N12 | Starts when the conductor gives the go signal (no fixed date). | — |

## 3. Still open

- What the **university server** allows (operating system, runtimes, PostgreSQL, Docker, outbound connections). Feeds D1.
- The real **Glee Club logo** image for the tag and the app icon.
- The client's **song-numbering** files.
- Whether the Glee Club confirms the list summaries (F52).
