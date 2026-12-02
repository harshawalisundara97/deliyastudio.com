# Deliya Studio — Progress

> Current state only — not a diary. One line per item; detail lives in Git or the linked docs.
> **Last updated:** 2026-11-19 · **Branch:** `main` (= `origin/main`) · **Last commit:** `76a2cf9`

## Status
Public theme (home, services, gallery, portfolio, pricing, FAQ, about, contact, booking) and the staff reservation
dashboard are built and committed. Runs locally at http://localhost:8080 (`docker compose -p deliyastudio up -d`).
Production hosting/deploy: unknown. Dashboard end-to-end chain verified via WP-CLI (T-02). WP-CLI runs via a `wordpress:cli-php8.3` sidecar (command in CLAUDE.md).
Plan: [docs/IMPLEMENTATION_PLAN.md](docs/IMPLEMENTATION_PLAN.md)

## Current task
- none — T-02 completed; T-04 awaits owner decision

## Completed
- Dashboard plan tasks 1–13 (post types, staff role, admin menu, event + staff assignment, access control, bill/sheet numbering, reservation + photo-attach meta boxes, unified search, list columns, review page, cash summary) — committed, not re-verified (`11f767f`…`bee3127`)
- Fix: unified search overwrote staff visibility for zero-event staff — committed (`bd84dae`)
- Staff management guide PDF — committed (`2b83359`)
- Light/dark theme toggle — committed (`76a2cf9`)
- T-01 Restore WP-CLI — verified, uncommitted (sidecar; no `docker-compose.yml` change)
- T-02 Dashboard E2E check — verified; no code changes; E2E records deleted

## Pending
- T-03, T-04 — see the plan (both need owner decisions).
- Owner: keep or delete event 122 "University of Moratuwa" (2026-07-05 test-era event, no reservations)?

## Blockers / known issues
- Old build plan's Docker path points to `Projects/Deliya studio`; correct command is in CLAUDE.md.
- Empty `deliyastudiocom_*` Docker volumes exist from a plain `docker compose up` — harmless, unused.

## Decisions
- 2026-07-04 — Dashboard inside the same WordPress install, not a separate app — see design spec.
- 2026-11-19 — Adopted plan → one task per conversation → handover workflow; pending work tracked in docs/IMPLEMENTATION_PLAN.md.
- 2026-11-19 — WP-CLI as an ad-hoc `docker run` sidecar rather than a compose service or installing into the container (survives container recreation, no compose change).

## Last verification
2026-11-19 — T-02 E2E via WP-CLI sidecar: new event + package-1 reservation → `bill=1 status=Reserved`; missing slots Stage+Single → empty after photos 33/35; status `Delivered`; container log + CLI stderr clean; theme lint clean (37 files); E2E posts 123/124 deleted — pass.

## Next task
T-04 — `.gitignore` / `.DS_Store` housekeeping — needs owner OK to add `.DS_Store` to `.gitignore` (then T-03, also an owner decision).
