# MAISYS Rebuild — Architecture Proposal

**Status:** Draft — **plan only.** Nothing here is decided until it is written in `planning/decisions/`
with `Agreed by: Fabio, Lawrence (YYYY-MM-DD)`.
**Date:** 2026-12-27
**Owners:** Fabio, Lawrence
**Based on:** [requirements.md](requirements.md), the [client interview summary](../discussions/2026-12-27-client-interview-system-summary.md),
the Figma mockup (`documents/mockup/`) and the frontend prototype (branch `fabio/frontend/mockup-screens`).

> Phase 3 of the [architecture plan](architecture-plan.md). For each decision D1–D7 it gives the
> options, a recommendation and why. Requirement IDs (F…, N…) refer to [requirements.md](requirements.md).

---

## 1. Summary

| ID | Decision | Proposal | Input so far |
|---|---|---|---|
| D1 | Hosting | Frontend on **Cloudflare Workers** (like AgrisureGIS); backend + database on the **university server**, reached through a **Cloudflare Tunnel**. Fallback: a club computer with the same setup. | Client preference (N5). University IT not asked yet. |
| D2 | Database | **PostgreSQL**. Scanned PDFs as **files on disk**; the database keeps the path, page count and checksum. Nightly backups. | Fabio chose PostgreSQL and files on disk. |
| D3 | Backend | **Node.js + TypeScript** (Fastify), a JSON API. PHP/Laravel as the fallback if the university server can't run Node. | To compare — see section 4. |
| D4 | Frontend | **React + Vite PWA** (as the prototype), moved to TypeScript. Online-only data; the app shell is cached. | Prototype built; not decided. |
| D5 | Business rules | In **backend code**, with **database constraints** for integrity (keys, uniqueness, checks). No triggers for business logic. | Fabio chose this. |
| D6 | Auth and roles | Email + password (argon2id), server-side sessions in an httpOnly cookie, password reset by email, three roles. | From the interview (F1–F5). |
| D7 | Migration | **None.** The old system was never used. Seed the catalog structure from the Master List. | Client (N11). |

**Overall shape:** shape **B** from the architecture plan — a separate frontend and API — with the
frontend and API served from **one domain** so cookies and requests stay simple (section 3).

---

## 2. System overview

```mermaid
flowchart LR
  subgraph Laptop["Laptop (school or home)"]
    PWA["MAISYS PWA<br/>React + Vite<br/>(installed or in browser)"]
  end

  subgraph CF["Cloudflare"]
    W["Worker<br/>static frontend files<br/>+ /api proxy"]
  end

  subgraph Uni["University server"]
    T["cloudflared<br/>(tunnel, outbound only)"]
    API["MAISYS API<br/>Node.js + TypeScript"]
    DB[("PostgreSQL")]
    FS[["Scan storage<br/>/srv/maisys/scans"]]
    BK["Nightly backup job"]
  end

  MAIL["Email (SMTP)<br/>password reset"]

  PWA -- "HTTPS" --> W
  W -- "/api/*" --> T --> API
  API --> DB
  API --> FS
  API --> MAIL
  BK --> DB
  BK --> FS
```

- The browser only ever talks to **one origin**, for example `maisys.<club-domain>`: pages come from the
  Worker, and `/api/*` is forwarded by the Worker through the tunnel to the API.
- The university server needs **no open inbound port**: `cloudflared` connects out to Cloudflare. This
  is usually easier for university IT to allow than a public server, but it still needs their OK.

---

## 3. D1 — Hosting and deployment

| Option | How | For | Against |
|---|---|---|---|
| **A. Worker + tunnel to university server** *(proposed)* | Worker serves the frontend and proxies `/api`; API + PostgreSQL + files on the university server behind `cloudflared`. | Matches the client's preference (N5). One origin: no CORS, simple cookies. No inbound firewall rule. Data stays on university hardware. | Needs IT to allow the tunnel and a long-running service. Needs a domain on Cloudflare. |
| B. University server exposes HTTPS itself | IT gives a public hostname and TLS; frontend on Cloudflare calls it. | No tunnel. | Two origins → CORS and cross-site cookies (must be the same registrable domain). Needs an inbound port and a certificate. |
| C. Everything on the university server | One server serves the frontend and the API. | Simplest network. | Not the client's preferred setup; no Cloudflare caching of the app. |
| D. Club computer (fallback) | Same as A, on a club-owned machine. | Fully under the club's control. | Must stay on; backups and power are the club's job. |

**Proposal: A**, with D as the fallback if the university says no.

**Ask university IT (first step):**
1. Can we run a long-running service (Node.js, or Docker) on the server?
2. Can we run PostgreSQL there (or is a university database available)?
3. Is an outbound tunnel (`cloudflared`) allowed? If not, can they publish an HTTPS hostname (option B)?
4. Disk space for scans (plan for 10 GB to start), and who restarts the server after power cuts.

**Domain:** the Worker needs a domain on Cloudflare (a `*.workers.dev` address works for testing,
as AgrisureGIS does). A club or university subdomain is better for production.

---

## 4. D3 — Backend language and framework

| Criterion | **Node.js + TypeScript** (Fastify) | **PHP** (Laravel) | **Python** (Django / FastAPI) |
|---|---|---|---|
| Same language as the frontend | **Yes** — one language for Lawrence, shared types and validation | No | No |
| Team background | New for the backend; frontend is already JS | Closest to the legacy PHP | New |
| PDF stamping (F32–F34) | `pdf-lib` — draws the tag onto page 1, merges copies | FPDI + TCPDF/FPDF | `pypdf` + `reportlab` |
| PostgreSQL | `pg` + Kysely (type-safe SQL, close to plain SQL) | Eloquent | Django ORM / SQLAlchemy |
| University server | Needs Node (or Docker) | PHP is the most likely to be available already | Needs Python (or Docker) |
| Maintenance by us (N6) | One language across the repo | Two languages | Two languages |

**Proposal: Node.js + TypeScript with Fastify.**
- Libraries: **Fastify** (HTTP), **Kysely** + SQL migrations (database), **Zod** (validation, shared with
  the frontend), **pdf-lib** (tag stamping), **argon2** (passwords), **Nodemailer** (email), **Vitest** (tests).
- Kysely keeps queries close to SQL, which suits Fabio's database work; migrations are plain `.sql` files
  he can review.
- **Fallback:** if IT only allows PHP, use **Laravel** with the same API design. Nothing in the frontend changes.

---

## 5. D4 — Frontend and PWA

- **React + Vite**, as in the prototype, moved to **TypeScript** when the real build starts.
- **React Router** for screens; **TanStack Query** for calling the API (loading, errors, refetch).
- Styles stay as in the prototype: `tokens.css` + legacy-named classes. No CSS framework.
- **PWA** (`vite-plugin-pwa`): installable, the app shell is cached so it opens fast. **Data is online-only**
  (N4); when offline the app shows a banner instead of stale data.
- Every write sends an **`Idempotency-Key`** (a UUID made when the form opens), so a double click or a
  retry can't create a duplicate (F53).

---

## 6. D2 — Database and file storage

### 6.1 PostgreSQL

Chosen for its strict constraints (checks, partial unique indexes), `citext` for case-insensitive
emails, `jsonb` for log details, and solid backup tools (`pg_dump`). It is new for the team, so the
plan includes a short learning spike (section 13).

### 6.2 Scanned PDFs — files on disk, path in the database

- Stored at `/srv/maisys/scans/<song_id>/<sha256>.pdf`, **outside any public folder**.
- The `scan_file` row keeps: storage key, original name, size, **page count**, **SHA-256**, who uploaded, when.
- Files are served **only through the API**, after the session and role are checked.
- **Print copies, receipts and reports are generated when needed**, not stored. Only originals use disk.
- Upload checks: real PDF (by content, not just the extension), size limit (for example 50 MB), page count read on upload.

### 6.3 Data model (first draft — schema changes need Fabio's OK)

```mermaid
erDiagram
  section ||--o{ genre : has
  genre ||--o{ box : has
  box ||--o{ song : holds
  song ||--o{ scan_file : "has (one current)"
  semester ||--o{ roster_entry : lists
  member ||--o{ roster_entry : "is listed"
  voice_part ||--o{ roster_entry : sings
  song ||--o{ print_job : printed
  semester ||--o{ print_job : in
  print_job ||--o{ copy : produces
  roster_entry ||--o{ copy : holds
  copy ||--o| loss_case : "may be lost"
  loss_case ||--o| payment : "paid by"
  copy ||--o| damage_report : "may be damaged"
  song ||--o{ courtesy_release : "master copy to"
  account ||--o{ audit_log : did
```

| Table | Main columns | Key constraints |
|---|---|---|
| `account` | full_name, email (citext), password_hash, role (`conductor` / `assistant_conductor` / `custodian`), status, last_sign_in_at | `email` unique |
| `session`, `password_reset` | token hash, account, expires_at, used_at | tokens stored hashed |
| `section` | code (`A`–`D`), name | `code` unique |
| `genre` | section, no, name | unique (section, no) |
| `box` | genre, no, name, language (set for language boxes) | unique (genre, no) |
| `language` | name (Latin, English, Filipino, Bisaya, …, Multilanguage) | `name` unique |
| `song` | box, no, title, lyricist?, composer?, arranger?, language, page_count, tag_x, tag_y | unique (box, no); language NOT NULL |
| `scan_file` | song, storage_key, original_name, size_bytes, page_count, sha256, uploaded_by, is_current | one current scan per song (partial unique) |
| `semester` | name, starts_on, ends_on, roster_status (`draft` / `submitted` / `approved`), approved_by | — |
| `member` | full_name (a person across semesters) | — |
| `voice_part` | code, label, sort_order (Conductor 1 … Bass 2, Accompanist) | — |
| `roster_entry` | semester, member, voice_part, copy_no, status (`active` / `inactive`), late_joiner, remarks | unique (semester, copy_no); unique (semester, member) |
| `print_job` | song, semester, kind (`release` / `reprint_lost` / `reprint_damaged` / `courtesy`), status (`requested` / `approved` / `rejected` / `printed`), copies, requested_by, approved_by, idempotency_key | idempotency_key unique |
| `copy` | song, semester, copy_no, roster_entry, print_job, status (`out` / `lost` / `damaged` / `replaced`) | one live copy per (song, semester, copy_no) — partial unique |
| `loss_case` | copy, roster_entry, pages, rate, amount, status (`open` / `returned` / `paid`), opened_by, closed_by | one open case per copy; `amount = pages × rate` (check) |
| `payment` | loss_case, receipt_no, amount, recorded_by, paid_at | `receipt_no` unique; one payment per case |
| `damage_report` | copy, recorded_by, reprint print_job | — |
| `courtesy_release` | song, organisation, copies, kept_or_returned, approved_by | — |
| `setting` | key, value (for example `penalty_per_page = 20`) | — |
| `audit_log` | at, account, action, entity, entity_id, details (jsonb), request_id | append-only (the app's DB user has INSERT only) |

---

## 7. D5 — Business rules (backend code + database constraints)

| Rule (requirement) | Backend | Database |
|---|---|---|
| Copy numbers unique per semester (F22) | numbering service assigns them | unique (semester, copy_no) |
| Numbering order: 1, 2, Soprano 1 … Bass 2 alphabetical, accompanists, late joiners last (F22–F23) | numbering service | — |
| Only conductor/assistant approve lists, prints and reprints (F21, F31) | role check | status check constraints |
| One copy per member per song (F30) | print service | partial unique on live copies |
| Language required; auto-filled in language boxes (F13–F14) | song service | language NOT NULL |
| Only active members can lose a copy (F42) | loss service | — |
| ₱20 per page, amount stored at the time (F41) | loss service reads `setting` | check `amount = pages × rate` |
| Case closes on return or payment; reprint only after payment (F43, F45) | loss + print services | one open case per copy |
| Receipt on payment (F44) | payment service, PDF | unique receipt_no |
| Unpaid stays with its semester; blocks clearance (F46) | report "not cleared" | — |
| Custodian can't add genres/boxes (F5) | role check | — |
| No duplicates from repeats (F53) | `Idempotency-Key` handling | unique idempotency keys |
| Everything logged (F50) | each write logs in the **same transaction** | append-only `audit_log` |

Each rule lives in **one service module**, with unit tests. Every write runs inside one database transaction.

---

## 8. D6 — Authentication and roles

- **Sign-in:** email + password; passwords hashed with **argon2id**. Login rate-limited per email and IP.
- **Sessions:** a random session ID in an **httpOnly, Secure, SameSite=Lax** cookie, stored hashed in the
  `session` table. Works simply because frontend and API share one origin (section 3).
- **Password reset (F3):** a one-time token by email, stored hashed, valid 1 hour.
- **Email:** the university's SMTP server if IT allows it, otherwise a transactional email service.
  Low volume (only resets).
- **Roles (F1, F4, F5):**

| Action | Conductor | Assistant | Custodian |
|---|:-:|:-:|:-:|
| Create/disable accounts | ✓ | ✓ | — |
| Add genres and boxes | ✓ | ✓ | — |
| Add/edit songs, upload scans | ✓ | ✓ | ✓ |
| Enter the member list | ✓ | ✓ | ✓ |
| Approve the member list and numbering | ✓ | ✓ | — |
| Request a print/reprint | ✓ | ✓ | ✓ |
| Approve a print/reprint | ✓ | ✓ | — |
| Mark lost/damaged/returned, record payment | ✓ | ✓ | ✓ |
| Reports, logs | ✓ | ✓ | ✓ |

- **CSRF:** SameSite cookies plus an `Origin` header check on every write.

---

## 9. API outline (JSON, `/api/v1`)

| Area | Endpoints |
|---|---|
| Auth | `POST /auth/login`, `POST /auth/logout`, `POST /auth/forgot`, `POST /auth/reset`, `GET /me` |
| Accounts | `GET/POST /accounts`, `PATCH /accounts/:id` |
| Catalog | `GET /sections`, `GET/POST /genres`, `GET/POST /boxes`, `GET/POST/PATCH /songs`, `POST /songs/:id/scan` (upload), `GET /songs/:id/scan` (download), `PATCH /songs/:id/tag-position` |
| Semesters & members | `GET/POST /semesters`, `GET/POST/PATCH /semesters/:id/roster`, `POST /semesters/:id/roster/import`, `GET /semesters/:id/roster/numbering` (preview), `POST /semesters/:id/roster/submit`, `POST /semesters/:id/roster/approve` |
| Prints | `POST /prints`, `POST /prints/:id/approve`, `POST /prints/:id/reject`, `GET /prints/:id/pdf` (tagged copies), `GET /songs/:id/tag-preview?copy=05` |
| Copies & cases | `POST /copies/:id/lost`, `POST /copies/:id/damaged`, `POST /loss-cases/:id/returned`, `POST /loss-cases/:id/payment`, `GET /payments/:id/receipt.pdf` |
| Courtesy | `POST /courtesy-releases`, `PATCH /courtesy-releases/:id` |
| Reports | `GET /reports/{catalog,members,releases,penalties}?semester=…` (JSON), same with `.pdf` |
| Logs | `GET /logs?type=&q=&page=` |

Every `POST`/`PATCH` accepts an `Idempotency-Key` header.

---

## 10. PDF pipeline

1. **Upload:** check it is a PDF, count pages, compute SHA-256, save to disk, record `scan_file`, update `song.page_count`.
2. **Tag preview:** render page 1 with the tag at the saved position (`tag_x`, `tag_y`, default top centre)
   so the custodian can move it (F33).
3. **Print (after approval):** for each copy number, copy the scan, **draw the tag on page 1** (logo image,
   Section · Genre · Box · Song · Copy boxes, caption) with `pdf-lib`, and merge everything into one file to
   print. 48 copies × 4 pages ≈ 192 pages — fine to do in the API process.
4. **Master copy / courtesy:** the same tag with COPY empty, plus the line "Courtesy of Capitol University Glee Club" (F34).
5. **Receipts and reports:** generated as PDF on request, never stored.

Needed from the client: the **logo as an image file** (PNG or SVG) for the tag.

---

## 11. Backups, records and environments

- **Backups (N7):** a nightly job runs `pg_dump` and archives the scans folder into one dated, encrypted
  file. The **conductor** keeps a copy off the server (for example a weekly download). Keep 30 daily
  and 12 monthly copies. Test a restore **once a semester**.
- **Semester records (N8):** nothing is deleted. A closed semester becomes read-only; its unpaid cases
  stay open until paid.
- **Environments:** local development (PostgreSQL in Docker or installed, on Linux and Windows) and
  production. A staging copy is optional.
- **Configuration (N9, N10):** `.env` files, never committed; a committed `.env.example`. Base URLs come
  from configuration.

---

## 12. Repository layout (proposed)

```
frontend/            React + Vite PWA (TypeScript)
  src/api/           API client, shared Zod schemas
  src/pages/ …       as in the prototype
backend/             Node.js + TypeScript API
  src/modules/       auth, accounts, catalog, roster, prints, cases, reports, logs
  src/pdf/           tag stamping, receipts, reports
  migrations/        plain .sql files (reviewed by Fabio)
  seeds/             Master List Section A structure, voice parts, languages
infra/
  worker/            Cloudflare Worker: static files + /api proxy
  server/            docker-compose or systemd units, cloudflared config, backup script
```

---

## 13. Risks and next steps

**Risks**
- **University server rules** are unknown — they decide D1 and maybe D3. Ask first.
- **PostgreSQL and a Node backend are new to the team** — plan a short spike before building.
- **Print layout** — scans differ in size and margins; the tag must not cover music. Prove it with a sample scan early.
- **Logo image** not yet received.
- **Handover** — we maintain it (N6), so keep the stack small and documented.

**Next steps**
- [ ] Lawrence reviews this proposal and [requirements.md](requirements.md).
- [ ] Ask university IT the four questions in section 3.
- [ ] Confirm the requirements with the Glee Club.
- [ ] Spike: stamp the tag onto a sample scan with `pdf-lib`, and run PostgreSQL locally on Linux and Windows.
- [ ] Fabio reviews the data model (section 6.3).
- [ ] Write the agreed decisions as `planning/decisions/001-hosting.md` … `007-migration.md`.
