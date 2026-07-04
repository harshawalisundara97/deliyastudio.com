# Admin Dashboard — University Batch Photo Reservations

## Context

Deliya Studio staff currently travel to universities for 3-4 days per graduation batch, set up a stall, and take walk-up reservations from students. Today this is entirely paper-based: staff write down name, mobile number, registration number, package, and a mark sheet number (assigned by the university, used to identify each student's stage photo in a large group shoot), collect cash, and later manually cross-reference bills, sheet numbers, and registration numbers against the edited photos before delivery. This is slow and error-prone — mismatches between paper records and photos are the main pain point.

This dashboard digitizes that entire chain of custody — reservation → photo capture → edit → verified match → delivery — while staying inside the same WordPress install the public Deliya Studio site already runs on.

## Goals

- Replace the paper reservation form with a fast, mobile-friendly digital form usable at a stall.
- Let editing staff attach finished photos to the correct student record by searching on whichever number they have on hand (registration number, sheet number, or bill number).
- Make it impossible for a reservation to look "complete" while missing a photo its package requires.
- Keep cash handling simple with auto-generated, unique-per-event bill numbers.

## Non-goals (out of scope for this spec)

- Offline support — staff confirmed reliable internet access (mobile data / campus WiFi) is available at stalls; the dashboard is online-only.
- Auto-matching photos to reservations by filename — editing staff do not rename files during editing, so photo attachment is a manual, search-then-attach action per reservation.
- Client-facing photo delivery/galleries — a valuable future addition, but a separate spec once this internal workflow is in place.
- Per-task staff permission tiers (e.g. separating cash-handling from photo-editing staff) — v1 uses one shared Staff role; can be split later if needed.
- Online/card payments — cash-only at the stall for v1.

## Architecture

Built as a protected admin-only section of the existing Deliya Studio WordPress site (same install, same Docker/hosting setup), not a separate application:

- Reuses the theme's existing patterns: custom post types (`inc/custom-post-types.php`), meta boxes with `wp.media()` uploader JS (`inc/meta-boxes.php`), and the same server/deployment already running the public site.
- No new infrastructure, no new codebase, no new login system to secure — the trade-off (WordPress's admin UI look-and-feel rather than a fully custom branded interface) is acceptable since this tool is used only by studio staff, never clients.
- Two other approaches were considered and rejected: a standalone app (more secure separation but a second codebase/deploy/auth system to maintain, with no functional gain given the confirmed requirements) and a no-code tool like Airtable (fastest to set up, but cannot do photo-to-record attachment with sheet/bill matching — the exact workflow this project exists to fix).

## Data model

Three custom post types, following the existing `deliya_gallery`/`deliya_portfolio` registration pattern in `inc/custom-post-types.php`:

### `deliya_event`
One per university visit.
- Title: event name (e.g. "NSBM — Batch 2026")
- University name
- Visit start date / end date
- Package prices for this event (packages can be priced differently per university)
- Assigned staff (list of Staff users who can create reservations under this event)

### `deliya_reservation`
One per student booking, linked to a parent `deliya_event`.
- Student name
- Mobile number
- University registration number
- Package: one of 3 fixed options —
  1. Single photo
  2. Single photo + family photo
  3. Single + family + couple photo
- Sheet number — free text, provided by the student (university-issued, tied to their stage seating/order); may be entered after the initial reservation if not available yet at signup
- Bill number — auto-generated, sequential and unique **within its parent event** (not globally, since sheet numbers and bill sequences restart per university visit)
- Cash amount collected
- `collected_by` — auto-captured from the logged-in staff member's account at save time (no manual entry)
- Status: `Reserved` → `Photos Attached` → `Verified` → `Delivered`

### Photos
Stored as standard WordPress media attachments, linked to a reservation via post meta fields scoped to package type — only the slots relevant to the chosen package are shown/required:
- `_stage_photo_id`
- `_single_photo_id`
- `_family_photo_id`
- `_couple_photo_id`

This meta-based attachment mirrors the `_deliya_after_image` field already built for the portfolio before/after slider, so the media-picker UI code is largely reusable.

## Roles & capabilities

Two custom WordPress roles replace default Administrator-only access to this data:

- **Studio Admin** — full access: create/edit university events, view all reservations across all events, see cash totals and reports, manage staff accounts, delete records.
- **Studio Staff** (shared role) — can create reservations, search, and attach photos, but only within events they are assigned to. Cannot delete reservations. Cannot see site-wide financial reports. Can see a running total of cash they personally collected that day (for end-of-shift handover), scoped to their own entries only — not the full event's financials.

Staff log in through the normal WordPress login screen and land directly on the reservation dashboard; they never see posts, themes, or plugin settings, keeping the tool simple for non-technical stall staff working from a phone.

## Screens

1. **Events list** (Admin only) — create a new university event, view all past/upcoming events, assign staff per event.
2. **New Reservation** (the stall form) — mobile-first layout with large touch targets: name, mobile, reg number, package (dropdown, auto-fills price from the event), sheet number, cash amount. On save, the bill number auto-generates and a confirmation (name + bill number) can be shown to the student as their receipt.
3. **Reservation Search & List** — the unified search bar described below, results shown as cards with current status.
4. **Photo Attach view** — opened from a search result; shows exactly which photo slots this reservation's package requires, with drag-and-drop upload per slot.
5. **Review / Unmatched dashboard** — flags any reservation still missing a required photo for its package, catching gaps before delivery instead of during a manual paper cross-check.

## Search behavior

One search input, fallback order: **registration number (exact) → sheet number (exact) → bill number (exact) → name (fuzzy)**. Staff never need to pick a search "mode" — they just type whatever number or name they currently have in front of them.

## Validation & error handling

- **Duplicate protection**: sheet numbers and bill numbers are checked for uniqueness within their parent event (not globally — sheet numbers restart per university visit). A duplicate sheet number triggers an immediate warning at entry time.
- **Required fields to save a reservation**: name, mobile, registration number, package. Sheet number may be added later if not yet available at the moment of reservation (common during a busy stall rush); the Review dashboard flags any reservation still missing one as the event date approaches.
- **Photo completeness check**: the Review dashboard verifies every reservation has every photo type its package requires (e.g. a package-3 reservation missing its couple photo is clearly flagged, rather than silently appearing "done").

## Open questions for a future phase

- Should students get an automatic SMS/WhatsApp notification with a private gallery link once their photos are marked `Delivered`? (Builds on the client-gallery idea discussed earlier, deliberately deferred.)
- Reporting/analytics (revenue per university, per package, per staff member) — not required for the core workflow fix, can be added once the base system is in daily use.
