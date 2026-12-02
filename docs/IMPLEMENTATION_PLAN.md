# Deliya Studio — Implementation Plan

> Pending work after the dashboard build (old plan tasks 1–13: [history](superpowers/plans/2026-07-04-admin-dashboard.md)).
> One task per fresh conversation; handover at the end of each — `~/Harsha/Project initial docs/templates/NEW_TASK_WORKFLOW.md`.

## Task list
| ID | Task | Depends on | Size | Status |
|---|---|---|---|---|
| T-01 | Restore WP-CLI for verification | — | S | ☑ |
| T-02 | Dashboard end-to-end check + test-data cleanup | T-01 | M | ☑ |
| T-03 | Decide: "Studio Admin" role vs WordPress `administrator` | — (owner decision) | S | ☐ |
| T-04 | `.gitignore` / `.DS_Store` housekeeping | — (owner decision) | S | ☐ |

Order: T-02 → T-04 → T-03. T-03 and T-04 are independent but wait on the owner's answer; ask before starting them.
Status: ☐ todo · ◐ in progress / partial · ⛔ blocked · ☑ completed (verified) · ✖ dropped — commit state in Notes
Later, not planned: SMS/WhatsApp delivery notice with private gallery link; reporting per university/package/staff (spec "Open questions").

## Definition of done (every task)
- Completion criteria verified; PHP lint passes if PHP changed (command in CLAUDE.md); no new PHP errors in the log.
- PROGRESS.md and this plan updated; handover given; committed only after approval.

## Tasks

### T-01 — Restore WP-CLI for verification
- **Objective:** WP-CLI was lost when the WordPress container was recreated; dashboard checks need it.
- **Scope:** in — a way to run `wp` against the local site; out — `docker-compose.yml` changes, installing into the container.
- **Depends on:** —
- **Completion criteria:**
  - [x] `wp` runs against the running site without changing `docker-compose.yml`
  - [x] Reads and writes work; theme post types and `deliya_staff` role visible
- **Verification:** sidecar command in CLAUDE.md: `wp --version`, `wp option get siteurl`, `wp post-type list`, transient set/get/delete.
- **Status:** ☑ — uncommitted (docs only)
- **Notes:** `wordpress:cli-php8.3` run with `docker run --rm --volumes-from deliyastudio-wordpress-1 --network deliyastudio_default --user 33:33` + DB env vars. `--user 33:33` because the CLI image's www-data is uid 82.

### T-02 — Dashboard end-to-end check + test-data cleanup
- **Objective:** Confirm the full reservation chain works together (old plan Task 14, never done).
- **Scope:** in — run the walkthrough with WP-CLI, check logs, lint, remove the test data this task creates; out — code changes
  (log any bug found as a new task instead of fixing it here), deleting data the task didn't create without the owner's OK.
- **Depends on:** T-01
- **Completion criteria:**
  - [x] New event + reservation (package 1, sheet `E2E-SHEET-1`, cash 2500) → `bill=1 status=Reserved`
  - [x] `deliya_reservation_missing_slots()` lists Stage + Single before photos are attached, empty after
  - [x] Status set to `Delivered` reads back `Delivered`
  - [x] No PHP warnings/errors from `inc/dashboard/*.php` in the container log
  - [x] PHP lint of the whole theme passes
  - [x] E2E records deleted; older test data (tasks 1–13) listed for the owner, deleted only on their OK
- **Verification:** commands and expected output in [old plan Task 14](superpowers/plans/2026-07-04-admin-dashboard.md)
  (search "### Task 14"); replace `docker exec deliyastudio-wordpress-1 wp --allow-root` with the CLAUDE.md sidecar command.
- **Status:** ☑ completed 2026-11-19 (no code changes; nothing to commit)
- **Notes:** Task 14 hard-codes attachment IDs 33 and 34; on 2026-11-19 only 33 exists — pick another existing attachment for the Single slot (`wp post list --post_type=attachment`). Skip its "commit" step unless the owner approves.
  Result: event 123 + reservation 124 → `bill=1 status=Reserved`; missing slots Stage+Single → empty after attaching 33 (Stage) + 35 (Single); `Delivered` read back; container log + WP-CLI stderr clean; lint clean (37 files); 123/124 deleted, 0 leftover meta. Task 14's eval creates the nonce before `wp_set_current_user(1)` — must set the user first or the nonce check fails. Remaining older data: event 122 "University of Moratuwa" (2026-07-05, no reservations, no staff) — kept, owner to decide. `teststaff` user and other Task 1–13 records already gone.

### T-03 — Decide: "Studio Admin" role vs WordPress `administrator`
- **Objective:** The design spec names a "Studio Admin" role; the build uses `administrator`. Owner decides which stays.
- **Scope:** in — record the decision; if a new role is chosen, plan it as a new task; out — implementing it here.
- **Depends on:** — (owner decision)
- **Completion criteria:** [ ] decision recorded in PROGRESS.md "Decisions" and this plan
- **Verification:** owner confirms the recorded decision.
- **Status:** ☐

### T-04 — `.gitignore` / `.DS_Store` housekeeping
- **Objective:** `.gitignore` and `.DS_Store` files are untracked.
- **Scope:** in — add `.DS_Store` to `.gitignore` if the owner agrees; out — deleting other untracked files.
- **Depends on:** — (owner decision)
- **Completion criteria:** [ ] `git status` no longer lists `.DS_Store`; `.gitignore` ready to commit on approval
- **Verification:** `git status --short`
- **Status:** ☐

## Open decisions
- T-03: keep `administrator` or add a "Studio Admin" role?
- T-04: commit `.gitignore` and ignore `.DS_Store`?
