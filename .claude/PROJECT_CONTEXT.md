# MAISYS - Project Context

*Written 2026-12-19 from the code in `legacy/`. Where this file and the code disagree, the code wins —
fix this file.*

## Overview
MAISYS (CUGC Music Archives Inventory System; the UI brands itself **MUSIKArch — Music Archive**) keeps
track of a choir's physical music scores: where each song is filed, how many printed copies exist, who
has which copy, and when it comes back.

The original system lives in [legacy/](../legacy/). The team is **rebuilding it with a new
architecture** in `frontend/` and `backend/`. The new stack is not decided yet — plans and discussions
for it go in [planning/](../planning/).

## Legacy Technology Stack
- **Backend/pages:** plain PHP, server-rendered, `mysqli`. No framework, no Composer.
- **Frontend:** HTML + vanilla JS + CSS, Bootstrap 5.3 and Font Awesome from CDNs.
- **Database:** MySQL/MariaDB (`legacy/db_maisys.sql`). Uses `PERSISTENT` generated columns, which is
  MariaDB syntax. Heavy use of **triggers** for business rules and audit logging, and **views** for reports.
- **Auth:** name + passkey login (`password_hash`/`password_verify`), PHP sessions, forced passkey change
  on first login (`change_passkey` flag).

## User Roles
Stored in `tbl_users.position`. Login sends each role to its area (`legacy/auth/login_process.php`).

| Role | Area | What they do |
|---|---|---|
| **Administrator** | `maisys/admin/` | Dashboard, user management, Archive Catalog, Settings (copy slot ranges), Reports, Audit Logs. |
| **Moderator** | `maisys/admin/` | Same admin area. *(A separate `maisys/moderator/html/dashboard.php` exists but login never sends anyone there.)* |
| **Conductor** | `maisys/admin/` | Same admin area. |
| **Custodian** | `maisys/custodian/` | Dispense copies, receive returns, issuance records, inventory lookup, review copy requests, browse catalog. |
| **Member** | `maisys/member/` | Overview, browse catalog, my issued copies, issuance history, saved scores, request copies. |

## Data Model (legacy)
The archive is a physical filing hierarchy:

```
Section (A, B, …)  →  Genre (numbered within a section)  →  Box (numbered within a genre)
  →  Song (numbered within a box; title, composer, arranger, lyricist)
    →  Copy (numbered within a song; voice part, condition, status)
```

- **Copy condition:** Excellent / Good / Damaged. **Copy status:** Available / Dispensed / Reserved / Missing / Lost.
- **Copy slots (`tbl_copy_slot_rules`):** copy numbers are assigned by range to voice classifications —
  default 1 = Conductor, 2 = Assistant Conductor, 3–10 = Soprano, 11–20 = Alto, 21+ = Others. Editable in
  Settings. Each active Member/Custodian can hold one unique `copy_slot_no`.
- **Dispensing (`tbl_dispensing` + `tbl_dispensing_items`):** one issuance to a recipient (optionally a
  system user) with purpose, expected return date and several copies. Status: Dispensed / Returned /
  Partially Returned / Overdue.
- **Copy requests (`tbl_copy_requests`):** a Member asks for a song; Custodian approves or declines;
  fulfilled when dispensed. Requests **do not reserve** inventory. One pending request per member per song.
- **Saved scores (`tbl_member_favorites`):** a Member's bookmarked songs.
- **Audit log (`tbl_audit_logs`):** every insert/update/delete on the main tables plus login/logout, with
  old/new values as JSON. The acting user is passed to triggers through the `@mai_audit_user_id`
  session variable set in `legacy/config/db_con.php`.
- **Users:** soft-deleted (`status = 'Deleted'`, `deleted_at`), can be restored.

## Business Rules Enforced in the Database
These live in triggers in `legacy/db_maisys.sql`. The rebuild must keep them, in the DB or the backend —
decide which in `planning/`.

1. A dispensing can only be issued by an **Active** user; expected return can't be before the dispense date.
2. Items can't be added to a dispensing that is already **Returned**.
3. Only **Available**, non-**Damaged** copies can be dispensed.
4. Dispensing a copy sets it to **Dispensed**; returning it sets it back to **Available** and stamps `returned_at`.
5. A dispensing closes itself (Returned / Partially Returned) as its items come back or are removed.
6. All changes to the main tables are written to the audit log.

Reporting views: `vw_song_catalog`, `vw_active_dispensing`, `vw_overdue_dispensing`, `vw_copy_inventory`,
`vw_borrower_history`, `vw_recent_audit`.

## Known Issues in Legacy (don't copy into the rebuild)
- `legacy/config/db_con.php` has the DB password hardcoded and committed; `legacy/pass_hash.php` has a
  plain-text passkey. The rebuild should read secrets from environment config that isn't committed.
- Default passkey for new users is prefilled in the Create User form (`users.php`).
- Absolute URLs are hardcoded to `/MAI_System/legacy/...`.
- The Moderator dashboard page is unreachable (see the roles table).
