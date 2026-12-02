# Deliya Studio — Project Map

> Read only when you need to locate code. Rationale lives in the [dashboard design spec](superpowers/specs/2026-07-04-admin-dashboard-design.md).

## Directories
| Path | Responsibility |
|---|---|
| `deliya-studio/` | The WordPress theme (bind-mounted into the container) |
| `deliya-studio/*.php` | Templates: `header`/`footer`, `front-page`, `page-<slug>` page templates, archive/single for gallery & portfolio, `404` |
| `deliya-studio/template-parts/` | Reusable partials (`before-after.php` slider) |
| `deliya-studio/inc/` | Public-site logic (post types, customizer, booking, meta boxes, template helpers) |
| `deliya-studio/inc/dashboard/` | Staff reservation dashboard (wp-admin only) |
| `deliya-studio/assets/` | `css/main.css`, `js/main.js` (front end), `js/admin-reservations.js` (photo picker), images |
| `docs/` | Design spec, completed build plan, staff guide PDF |

## Entry points
- `deliya-studio/functions.php` — theme setup, asset enqueue, widget areas, and `require` of every `inc/` file.
- `deliya-studio/assets/js/main.js` — all front-end behaviour, initialised on `DOMContentLoaded`.

## Major modules
| Module | Responsibility |
|---|---|
| `inc/custom-post-types.php` | Gallery, portfolio, booking, testimonial, team, partner CPTs + `deliya_category` taxonomy |
| `inc/customizer.php` | Studio settings (phone, WhatsApp, email, socials, hero) |
| `inc/booking-handler.php` | Booking/contact form AJAX → email admin + store as booking |
| `inc/meta-boxes.php` | Meta boxes for public CPTs (`wp.media` picker pattern) |
| `inc/template-tags.php` | Helpers: `deliya_phone()`, `deliya_page_header()`, partner marquee, badges |
| `inc/dashboard/post-types.php` | `deliya_event`, `deliya_reservation` CPTs |
| `inc/dashboard/roles.php`, `access-control.php` | `deliya_staff` role; staff limited to assigned events |
| `inc/dashboard/admin-menu.php` | "Studio Dashboard" menu, staff login redirect |
| `inc/dashboard/event-meta-box.php` | Event university/dates/package prices, staff assignment |
| `inc/dashboard/reservation-numbering.php` | Per-event bill numbers, sheet/bill uniqueness |
| `inc/dashboard/reservation-meta-box.php` | Reservation fields, statuses, duplicate rejection |
| `inc/dashboard/photo-attach-meta-box.php` | Package-aware photo slots |
| `inc/dashboard/reservation-search.php`, `reservation-list-columns.php` | Unified search; list table columns |
| `inc/dashboard/review-page.php`, `cash-summary.php` | Missing-photo review page; staff daily cash total |

## How parts connect
- Visitor → page template → `inc/template-tags.php` helpers / customizer values → CPT queries.
- Booking form (`main.js`) → `admin-ajax.php` → `inc/booking-handler.php` → email + `deliya_booking` post.
- Staff → wp-admin → `deliya_reservation` meta boxes → post meta `_deliya_*`; `access-control.php` filters queries via `pre_get_posts`.

## Configuration
| File | Purpose |
|---|---|
| `docker-compose.yml` | Local MySQL + WordPress (port 8080); run with `-p deliyastudio` |
| `deliya-studio/style.css` | Theme header (name, version, requirements) |
| `.claude/settings.local.json` | Local Claude Code permissions |
