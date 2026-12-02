# Deliya Studio — Claude instructions

## Identity
Website for Deliya Studio (photography: graduation/batch, events, weddings, portraits, commercial), plus a
protected wp-admin dashboard where studio staff record university batch reservations and match edited photos to them.

## Stack
Custom WordPress theme `deliya-studio/` · PHP 8.3 (theme declares 7.4+) · vanilla JS + plain CSS, no build step,
no plugins · MySQL 8 · local dev via Docker Compose (`docker-compose.yml`). Production hosting: unknown.

## Read order
1. This file + [PROGRESS.md](PROGRESS.md) — every task.
2. [docs/IMPLEMENTATION_PLAN.md](docs/IMPLEMENTATION_PLAN.md) — only the current task's entry.
3. [docs/PROJECT_MAP.md](docs/PROJECT_MAP.md) — only when you need to locate code.
4. [deliya-studio/README.md](deliya-studio/README.md) — only for wp-admin site setup (pages, menus, customizer).
5. [Dashboard design spec](docs/superpowers/specs/2026-07-04-admin-dashboard-design.md) — only for dashboard rules/rationale.
6. [Old dashboard build plan](docs/superpowers/plans/2026-07-04-admin-dashboard.md) — history only (tasks 1–13 done), 65 KB. Read only a section a current task links to.

## Commands
| Purpose | Command |
|---|---|
| Start local site (existing data) | `docker compose -p deliyastudio up -d` → http://localhost:8080 |
| Stop | `docker compose -p deliyastudio down` |
| PHP lint (whole theme) | `docker exec deliyastudio-wordpress-1 sh -c 'find /var/www/html/wp-content/themes/deliya-studio -name "*.php" -exec php -l {} \; \| grep -v "No syntax errors"'` (no output = pass) |
| PHP errors log | `docker logs deliyastudio-wordpress-1 --since 10m 2>&1 \| grep -iE "error\|warning\|notice"` |
| WP-CLI (throwaway sidecar, site must be running) | `docker run --rm --volumes-from deliyastudio-wordpress-1 --network deliyastudio_default --user 33:33 -e WORDPRESS_DB_HOST=db:3306 -e WORDPRESS_DB_NAME=deliya -e WORDPRESS_DB_USER=deliya -e WORDPRESS_DB_PASSWORD=deliya_pw -e HOME=/tmp wordpress:cli-php8.3 wp …` |

- Always use `-p deliyastudio`: without it Compose uses the empty `deliyastudiocom_*` volumes (fresh install screen).
- WP-CLI is not inside the WordPress container (lost when it is recreated); use the sidecar above. `--user 33:33` matches the WP container's www-data.
- The theme is bind-mounted, so edits show on refresh. No automated test suite exists.

## Conventions
- New theme PHP goes in `deliya-studio/inc/` (dashboard code in `inc/dashboard/`), one concern per file, `require`d from `functions.php`.
- Prefix everything `deliya_` (functions, post types, meta keys `_deliya_*`, nonces). Escape output, verify nonces + capabilities on save.
- No new PHP/JS dependencies; JS stays vanilla (`assets/js/main.js` pattern; `wp.media` picker as in `inc/meta-boxes.php`).
- Dashboard rules: sheet and bill numbers unique **per event**; bill number and `collected_by` are auto-set, never typed;
  `deliya_staff` sees only assigned events and their reservations. Packages: 1 = Single, 2 = +Family, 3 = +Couple; every package also needs a Stage photo.
- Brand colours/fonts: `:root` variables in `assets/css/main.css` (light/dark via `data-theme` on `<html>`).

## Restrictions
- Don't touch WordPress core, the Docker volumes' data, or `.claude/settings.local.json`.
- Don't delete local test data you didn't create.

## Git & deployment
- Default branch `main` (remote `origin`). No commit / push / merge / branch switch / deploy without approval.
- Deploy process: unknown.

Workflow: plan → one task per fresh conversation → handover — `~/Harsha/Project initial docs/templates/NEW_TASK_WORKFLOW.md`.
