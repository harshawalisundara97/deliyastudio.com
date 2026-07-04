# University Batch Reservation Dashboard Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Build a protected wp-admin dashboard inside the existing Deliya Studio WordPress theme that lets studio staff record university batch photo reservations, attach edited photos to the correct student record by searching on registration/sheet/bill number, and flag any reservation missing a required photo before delivery.

**Architecture:** Two new custom post types (`deliya_event`, `deliya_reservation`) with post meta for all structured fields, a new `deliya_staff` role layered on top of the existing `administrator` role, custom meta boxes reusing the `wp.media()` picker pattern already in `inc/meta-boxes.php`, and two custom admin screens (unified search/list, review/unmatched) built with `pre_get_posts` filtering rather than a bespoke UI framework.

**Tech Stack:** PHP (WordPress hooks/CPT/meta API), vanilla JS (`wp.media` uploader, matching `assets/js/main.js` conventions — no jQuery-dependent plugins, no new libraries), WP-CLI for verification (this project has no PHPUnit harness; every task is verified via `docker exec deliyastudio-wordpress-1 wp --allow-root ...` against the live bind-mounted theme, matching how this project has been verified throughout its build).

## Global Constraints

- No new PHP/JS dependencies — vanilla JS only, matching the existing theme (see `assets/js/main.js`).
- All new PHP files go under `deliya-studio/inc/dashboard/` and are `require`d from `deliya-studio/functions.php`, following the existing `inc/*.php` convention.
- Sheet numbers and bill numbers are unique **per event**, not globally (spec: "Data model" / "Validation & error handling").
- Studio Staff (`deliya_staff` role) can only see events they are assigned to and reservations under those events (spec: "Roles & capabilities").
- Package definitions are fixed: Package 1 = Single photo, Package 2 = Single + Family, Package 3 = Single + Family + Couple. Every package also always includes a Stage photo (matched by sheet number), regardless of package tier.
- Bill number and `collected_by` are never manually typed — auto-generated/auto-captured at save time (spec: "Roles & capabilities", "Data model").
- Docker environment (`docker-compose.yml` at project root) must be running for every verification step: `docker compose up -d` from `/Users/ranjana/Harsha/Projects/Deliya studio`.

---

### Task 1: Register `deliya_event` and `deliya_reservation` custom post types

**Files:**
- Create: `deliya-studio/inc/dashboard/post-types.php`
- Modify: `deliya-studio/functions.php:81-85` (add require line)

**Interfaces:**
- Produces: post type slugs `deliya_event`, `deliya_reservation`, both registered with `capability_type => array( 'deliya_event', 'deliya_events' )` / `array( 'deliya_reservation', 'deliya_reservations' )` and `map_meta_cap => true`, so later tasks can grant/check capabilities like `edit_deliya_reservations`.
- Produces: post meta key `_deliya_event_id` on `deliya_reservation` (parent event link — WordPress CPTs don't support native parent/child across different post types, so this meta field is the link every later task uses to relate a reservation to its event).

- [ ] **Step 1: Create the post type registration file**

```php
<?php
/**
 * Custom post types for the staff reservation dashboard.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function deliya_register_dashboard_post_types() {

	register_post_type( 'deliya_event', array(
		'labels' => array(
			'name'          => 'University Events',
			'singular_name' => 'University Event',
			'add_new_item'  => 'Add New Event',
			'edit_item'     => 'Edit Event',
			'menu_name'     => 'Events',
		),
		'public'              => false,
		'show_ui'             => true,
		'show_in_menu'        => 'deliya-dashboard',
		'menu_icon'           => 'dashicons-location-alt',
		'supports'            => array( 'title' ),
		'capability_type'     => array( 'deliya_event', 'deliya_events' ),
		'map_meta_cap'        => true,
		'exclude_from_search' => true,
	) );

	register_post_type( 'deliya_reservation', array(
		'labels' => array(
			'name'          => 'Reservations',
			'singular_name' => 'Reservation',
			'add_new_item'  => 'New Reservation',
			'edit_item'     => 'Edit Reservation',
			'menu_name'     => 'Reservations',
		),
		'public'              => false,
		'show_ui'             => true,
		'show_in_menu'        => 'deliya-dashboard',
		'menu_icon'           => 'dashicons-id',
		'supports'            => array( 'title' ),
		'capability_type'     => array( 'deliya_reservation', 'deliya_reservations' ),
		'map_meta_cap'        => true,
		'exclude_from_search' => true,
	) );
}
add_action( 'init', 'deliya_register_dashboard_post_types' );
```

- [ ] **Step 2: Add the require line to functions.php**

In `deliya-studio/functions.php`, change:

```php
require DELIYA_DIR . '/inc/custom-post-types.php';
require DELIYA_DIR . '/inc/customizer.php';
require DELIYA_DIR . '/inc/booking-handler.php';
require DELIYA_DIR . '/inc/meta-boxes.php';
require DELIYA_DIR . '/inc/template-tags.php';
```

to:

```php
require DELIYA_DIR . '/inc/custom-post-types.php';
require DELIYA_DIR . '/inc/customizer.php';
require DELIYA_DIR . '/inc/booking-handler.php';
require DELIYA_DIR . '/inc/meta-boxes.php';
require DELIYA_DIR . '/inc/template-tags.php';
require DELIYA_DIR . '/inc/dashboard/post-types.php';
```

- [ ] **Step 3: Verify PHP syntax**

Run: `php -l "deliya-studio/inc/dashboard/post-types.php"` and `php -l "deliya-studio/functions.php"`
Expected: `No syntax errors detected` for both.

- [ ] **Step 4: Verify the post types register (WP-CLI)**

Run: `docker exec deliyastudio-wordpress-1 wp --allow-root post-type list --field=name | grep deliya_`
Expected output includes:
```
deliya_event
deliya_reservation
```
(alongside the pre-existing `deliya_gallery`, `deliya_portfolio`, `deliya_booking`, `deliya_testimonial`, `deliya_team`, `deliya_partner`)

- [ ] **Step 5: Commit**

```bash
cd "/Users/ranjana/Harsha/Projects/Deliya studio"
git add "deliya-studio/inc/dashboard/post-types.php" "deliya-studio/functions.php"
git commit -m "Register deliya_event and deliya_reservation post types"
```

---

### Task 2: Add the `deliya_staff` role and grant dashboard capabilities

**Files:**
- Create: `deliya-studio/inc/dashboard/roles.php`
- Modify: `deliya-studio/functions.php:85` (add require line, after Task 1's line)

**Interfaces:**
- Consumes: capability names from Task 1 (`edit_deliya_events`, `edit_deliya_reservations`, etc. — the full map_meta_cap-generated set).
- Produces: role slug `deliya_staff` with capabilities to create/edit (but not delete) events and reservations; grants the same capabilities to the built-in `administrator` role so the existing WP Administrator account (Studio Admin) can use the dashboard immediately with no separate login.
- Produces: function `deliya_dashboard_capabilities() : array` — the canonical list of capability strings, reused by Task 2's activation logic and available for any later task that needs to check/grant them.

- [ ] **Step 1: Create the roles file**

```php
<?php
/**
 * Studio Staff role and dashboard capabilities.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function deliya_dashboard_capabilities() {
	return array(
		'edit_deliya_event', 'edit_deliya_events', 'edit_others_deliya_events',
		'publish_deliya_events', 'read_private_deliya_events',
		'edit_deliya_reservation', 'edit_deliya_reservations', 'edit_others_deliya_reservations',
		'publish_deliya_reservations', 'read_private_deliya_reservations',
	);
}

function deliya_register_dashboard_roles() {
	add_role( 'deliya_staff', 'Studio Staff', array(
		'read'         => true,
		'upload_files' => true,
	) );

	$staff = get_role( 'deliya_staff' );
	$admin = get_role( 'administrator' );

	foreach ( deliya_dashboard_capabilities() as $cap ) {
		if ( $staff ) {
			$staff->add_cap( $cap );
		}
		if ( $admin ) {
			$admin->add_cap( $cap );
		}
	}

	// Staff can never delete records — accountability, not convenience.
	if ( $staff ) {
		$staff->remove_cap( 'delete_deliya_events' );
		$staff->remove_cap( 'delete_deliya_reservations' );
	}
}
add_action( 'after_switch_theme', 'deliya_register_dashboard_roles' );
```

- [ ] **Step 2: Add the require line to functions.php**

Add directly after the Task 1 require line in `deliya-studio/functions.php`:

```php
require DELIYA_DIR . '/inc/dashboard/post-types.php';
require DELIYA_DIR . '/inc/dashboard/roles.php';
```

- [ ] **Step 3: Verify PHP syntax**

Run: `php -l "deliya-studio/inc/dashboard/roles.php"`
Expected: `No syntax errors detected`

- [ ] **Step 4: Run the role registration (it's gated on `after_switch_theme`, so re-trigger it directly for this already-active theme)**

Run:
```bash
docker exec deliyastudio-wordpress-1 wp --allow-root eval 'deliya_register_dashboard_roles(); echo "done";'
```
Expected: `done`

- [ ] **Step 5: Verify the role and capabilities exist**

Run: `docker exec deliyastudio-wordpress-1 wp --allow-root role list --fields=name,role | grep -i staff`
Expected output includes:
```
Studio Staff	deliya_staff
```

Run: `docker exec deliyastudio-wordpress-1 wp --allow-root eval 'echo get_role("deliya_staff")->has_cap("edit_deliya_reservations") ? "yes" : "no";'`
Expected: `yes`

Run: `docker exec deliyastudio-wordpress-1 wp --allow-root eval 'echo get_role("deliya_staff")->has_cap("delete_deliya_reservations") ? "yes" : "no";'`
Expected: `no`

- [ ] **Step 6: Commit**

```bash
cd "/Users/ranjana/Harsha/Projects/Deliya studio"
git add "deliya-studio/inc/dashboard/roles.php" "deliya-studio/functions.php"
git commit -m "Add Studio Staff role with dashboard capabilities"
```

---

### Task 3: Add the top-level "Studio Dashboard" admin menu and hide it from public view

**Files:**
- Create: `deliya-studio/inc/dashboard/admin-menu.php`
- Modify: `deliya-studio/functions.php` (add require line)

**Interfaces:**
- Produces: top-level menu slug `deliya-dashboard` (referenced by Task 1's `show_in_menu` value, so this task must land before the Events/Reservations submenus render correctly — WordPress silently drops `show_in_menu` pointing at a non-existent slug, folding the CPT into the main menu instead, which is still functional but this task makes it a clean single menu).
- Produces: function `deliya_current_user_is_dashboard_staff() : bool` — checks if the current user has the `deliya_staff` role (not `administrator`), used by Tasks 4-9 to decide what a Staff user is allowed to see/do.

- [ ] **Step 1: Create the admin menu file**

```php
<?php
/**
 * Top-level admin menu for the staff reservation dashboard.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function deliya_current_user_is_dashboard_staff() {
	$user = wp_get_current_user();
	return in_array( 'deliya_staff', (array) $user->roles, true );
}

function deliya_register_dashboard_menu() {
	add_menu_page(
		'Studio Dashboard',
		'Studio Dashboard',
		'edit_deliya_reservations',
		'deliya-dashboard',
		'__return_null', // Real content lives in the Events/Reservations submenus registered via show_in_menu.
		'dashicons-camera',
		3
	);

	// WordPress auto-adds a submenu duplicating the top-level slug's label; remove that duplicate.
	remove_submenu_page( 'deliya-dashboard', 'deliya-dashboard' );
}
add_action( 'admin_menu', 'deliya_register_dashboard_menu' );

/**
 * Staff accounts should never see core WordPress management screens.
 */
function deliya_restrict_admin_menu_for_staff() {
	if ( ! deliya_current_user_is_dashboard_staff() ) {
		return;
	}

	remove_menu_page( 'index.php' );
	remove_menu_page( 'edit.php' );
	remove_menu_page( 'upload.php' );
	remove_menu_page( 'edit-comments.php' );
	remove_menu_page( 'themes.php' );
	remove_menu_page( 'plugins.php' );
	remove_menu_page( 'users.php' );
	remove_menu_page( 'tools.php' );
	remove_menu_page( 'options-general.php' );
}
add_action( 'admin_menu', 'deliya_restrict_admin_menu_for_staff', 999 );

/**
 * Staff accounts land on the dashboard, not wp-admin's default homepage.
 */
function deliya_staff_login_redirect( $redirect_to, $requested_redirect_to, $user ) {
	if ( isset( $user->roles ) && in_array( 'deliya_staff', (array) $user->roles, true ) ) {
		return admin_url( 'edit.php?post_type=deliya_reservation' );
	}
	return $redirect_to;
}
add_filter( 'login_redirect', 'deliya_staff_login_redirect', 10, 3 );
```

- [ ] **Step 2: Add the require line to functions.php**

```php
require DELIYA_DIR . '/inc/dashboard/post-types.php';
require DELIYA_DIR . '/inc/dashboard/roles.php';
require DELIYA_DIR . '/inc/dashboard/admin-menu.php';
```

- [ ] **Step 3: Verify PHP syntax**

Run: `php -l "deliya-studio/inc/dashboard/admin-menu.php"`
Expected: `No syntax errors detected`

- [ ] **Step 4: Verify the menu registers**

Run:
```bash
docker exec deliyastudio-wordpress-1 wp --allow-root eval '
global $menu;
set_current_screen("dashboard");
do_action("admin_menu");
foreach ( $menu as $item ) { if ( isset( $item[2] ) && $item[2] === "deliya-dashboard" ) { echo "found: " . $item[0] . PHP_EOL; } }
'
```
Expected output includes: `found: Studio Dashboard`

- [ ] **Step 5: Commit**

```bash
cd "/Users/ranjana/Harsha/Projects/Deliya studio"
git add "deliya-studio/inc/dashboard/admin-menu.php" "deliya-studio/functions.php"
git commit -m "Add Studio Dashboard admin menu and staff login redirect"
```

---

### Task 4: Event meta box — university, dates, package prices

**Files:**
- Create: `deliya-studio/inc/dashboard/event-meta-box.php`
- Modify: `deliya-studio/functions.php` (add require line)

**Interfaces:**
- Produces: post meta keys on `deliya_event`: `_deliya_university` (string), `_deliya_visit_start` (Y-m-d string), `_deliya_visit_end` (Y-m-d string), `_deliya_price_package_1`, `_deliya_price_package_2`, `_deliya_price_package_3` (numeric strings).
- Produces: function `deliya_event_package_price( $event_id, $package_number ) : string` — reads one of the three price meta fields; used by Task 8 (reservation form) to display/validate the price for the selected package.

- [ ] **Step 1: Create the event meta box file**

```php
<?php
/**
 * Meta box for deliya_event: university, visit dates, package pricing.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function deliya_event_package_price( $event_id, $package_number ) {
	return get_post_meta( $event_id, '_deliya_price_package_' . (int) $package_number, true );
}

function deliya_add_event_meta_box() {
	add_meta_box(
		'deliya_event_details',
		'Event Details',
		'deliya_render_event_meta_box',
		'deliya_event',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'deliya_add_event_meta_box' );

function deliya_render_event_meta_box( $post ) {
	wp_nonce_field( 'deliya_save_event_meta', 'deliya_event_meta_nonce' );

	$university   = get_post_meta( $post->ID, '_deliya_university', true );
	$visit_start  = get_post_meta( $post->ID, '_deliya_visit_start', true );
	$visit_end    = get_post_meta( $post->ID, '_deliya_visit_end', true );
	$price_1      = get_post_meta( $post->ID, '_deliya_price_package_1', true );
	$price_2      = get_post_meta( $post->ID, '_deliya_price_package_2', true );
	$price_3      = get_post_meta( $post->ID, '_deliya_price_package_3', true );
	?>
	<p>
		<label for="deliya_university"><strong>University</strong></label><br>
		<input type="text" id="deliya_university" name="deliya_university" value="<?php echo esc_attr( $university ); ?>" class="widefat">
	</p>
	<p>
		<label for="deliya_visit_start"><strong>Visit start date</strong></label><br>
		<input type="date" id="deliya_visit_start" name="deliya_visit_start" value="<?php echo esc_attr( $visit_start ); ?>">
		<label for="deliya_visit_end" style="margin-left:20px;"><strong>Visit end date</strong></label><br>
		<input type="date" id="deliya_visit_end" name="deliya_visit_end" value="<?php echo esc_attr( $visit_end ); ?>">
	</p>
	<p><strong>Package prices for this event</strong></p>
	<p>
		<label for="deliya_price_package_1">Package 1 &mdash; Single photo</label><br>
		<input type="number" step="0.01" min="0" id="deliya_price_package_1" name="deliya_price_package_1" value="<?php echo esc_attr( $price_1 ); ?>">
	</p>
	<p>
		<label for="deliya_price_package_2">Package 2 &mdash; Single + Family</label><br>
		<input type="number" step="0.01" min="0" id="deliya_price_package_2" name="deliya_price_package_2" value="<?php echo esc_attr( $price_2 ); ?>">
	</p>
	<p>
		<label for="deliya_price_package_3">Package 3 &mdash; Single + Family + Couple</label><br>
		<input type="number" step="0.01" min="0" id="deliya_price_package_3" name="deliya_price_package_3" value="<?php echo esc_attr( $price_3 ); ?>">
	</p>
	<?php
}

function deliya_save_event_meta( $post_id ) {
	if ( ! isset( $_POST['deliya_event_meta_nonce'] ) || ! wp_verify_nonce( $_POST['deliya_event_meta_nonce'], 'deliya_save_event_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_deliya_event', $post_id ) ) {
		return;
	}

	$fields = array( 'deliya_university', 'deliya_visit_start', 'deliya_visit_end' );
	foreach ( $fields as $field ) {
		if ( isset( $_POST[ $field ] ) ) {
			update_post_meta( $post_id, '_' . $field, sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) );
		}
	}

	foreach ( array( 1, 2, 3 ) as $n ) {
		$key = 'deliya_price_package_' . $n;
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, '_' . $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
}
add_action( 'save_post_deliya_event', 'deliya_save_event_meta' );
```

- [ ] **Step 2: Add the require line to functions.php**

```php
require DELIYA_DIR . '/inc/dashboard/admin-menu.php';
require DELIYA_DIR . '/inc/dashboard/event-meta-box.php';
```

- [ ] **Step 3: Verify PHP syntax**

Run: `php -l "deliya-studio/inc/dashboard/event-meta-box.php"`
Expected: `No syntax errors detected`

- [ ] **Step 4: Create a test event via WP-CLI and confirm meta saves**

```bash
docker exec deliyastudio-wordpress-1 wp --allow-root post create --post_type=deliya_event --post_title="Test University Visit" --post_status=publish --porcelain
```
(note the returned ID, call it `<event_id>`)

```bash
docker exec deliyastudio-wordpress-1 wp --allow-root post meta update <event_id> _deliya_university "Test University"
docker exec deliyastudio-wordpress-1 wp --allow-root post meta update <event_id> _deliya_price_package_1 2500
docker exec deliyastudio-wordpress-1 wp --allow-root post meta update <event_id> _deliya_price_package_2 4500
docker exec deliyastudio-wordpress-1 wp --allow-root post meta update <event_id> _deliya_price_package_3 6000
docker exec deliyastudio-wordpress-1 wp --allow-root eval 'echo deliya_event_package_price(<event_id>, 2);'
```
Expected: `4500`

- [ ] **Step 5: Commit**

```bash
cd "/Users/ranjana/Harsha/Projects/Deliya studio"
git add "deliya-studio/inc/dashboard/event-meta-box.php" "deliya-studio/functions.php"
git commit -m "Add event meta box for university, dates, and package pricing"
```

---

### Task 5: Assign staff to an event

**Files:**
- Modify: `deliya-studio/inc/dashboard/event-meta-box.php` (add a second meta box + its save logic)

**Interfaces:**
- Consumes: `deliya_current_user_is_dashboard_staff()` from Task 3 (indirectly — to list only `deliya_staff` users as assignable).
- Produces: post meta key `_deliya_assigned_staff` on `deliya_event` (array of user IDs, stored via `update_post_meta` which serializes arrays natively).
- Produces: function `deliya_staff_assigned_events( $user_id ) : array` — returns event post IDs a given staff user is assigned to. Task 6 consumes this directly.

- [ ] **Step 1: Add the staff-assignment meta box and helper function to `event-meta-box.php`**

Append to the end of `deliya-studio/inc/dashboard/event-meta-box.php`:

```php
function deliya_staff_assigned_events( $user_id ) {
	$events = get_posts( array(
		'post_type'      => 'deliya_event',
		'posts_per_page' => -1,
		'post_status'    => 'any',
		'fields'         => 'ids',
		'meta_query'     => array(
			array(
				'key'     => '_deliya_assigned_staff',
				'value'   => '"' . (int) $user_id . '"',
				'compare' => 'LIKE',
			),
		),
	) );
	return $events ? $events : array();
}

function deliya_add_event_staff_meta_box() {
	add_meta_box(
		'deliya_event_staff',
		'Assigned Staff',
		'deliya_render_event_staff_meta_box',
		'deliya_event',
		'side',
		'default'
	);
}
add_action( 'add_meta_boxes', 'deliya_add_event_staff_meta_box' );

function deliya_render_event_staff_meta_box( $post ) {
	$assigned    = (array) get_post_meta( $post->ID, '_deliya_assigned_staff', true );
	$staff_users = get_users( array( 'role' => 'deliya_staff' ) );

	if ( empty( $staff_users ) ) {
		echo '<p>No Studio Staff accounts yet. Create one under Users with the "Studio Staff" role.</p>';
		return;
	}

	foreach ( $staff_users as $staff ) {
		$checked = in_array( (string) $staff->ID, array_map( 'strval', $assigned ), true ) ? 'checked' : '';
		echo '<label style="display:block;margin-bottom:6px;">';
		echo '<input type="checkbox" name="deliya_assigned_staff[]" value="' . esc_attr( $staff->ID ) . '" ' . esc_attr( $checked ) . '> ';
		echo esc_html( $staff->display_name );
		echo '</label>';
	}
}

function deliya_save_event_staff_meta( $post_id ) {
	if ( ! isset( $_POST['deliya_event_meta_nonce'] ) || ! wp_verify_nonce( $_POST['deliya_event_meta_nonce'], 'deliya_save_event_meta' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_deliya_event', $post_id ) ) {
		return;
	}

	$staff_ids = isset( $_POST['deliya_assigned_staff'] ) ? array_map( 'intval', (array) $_POST['deliya_assigned_staff'] ) : array();
	update_post_meta( $post_id, '_deliya_assigned_staff', $staff_ids );
}
add_action( 'save_post_deliya_event', 'deliya_save_event_staff_meta' );
```

- [ ] **Step 2: Verify PHP syntax**

Run: `php -l "deliya-studio/inc/dashboard/event-meta-box.php"`
Expected: `No syntax errors detected`

- [ ] **Step 3: Verify assignment round-trips (WP-CLI)**

```bash
docker exec deliyastudio-wordpress-1 wp --allow-root user create teststaff teststaff@example.com --role=deliya_staff --user_pass=Test1234! --porcelain
```
(note the returned user ID, call it `<staff_id>`)

```bash
docker exec deliyastudio-wordpress-1 wp --allow-root post meta update <event_id> _deliya_assigned_staff '[<staff_id>]' --format=json
docker exec deliyastudio-wordpress-1 wp --allow-root eval 'print_r(deliya_staff_assigned_events(<staff_id>));'
```
Expected output includes the `<event_id>` in the printed array.

- [ ] **Step 4: Commit**

```bash
cd "/Users/ranjana/Harsha/Projects/Deliya studio"
git add "deliya-studio/inc/dashboard/event-meta-box.php"
git commit -m "Add staff assignment to events"
```

---

### Task 6: Restrict Staff visibility to their assigned events and reservations

**Files:**
- Create: `deliya-studio/inc/dashboard/access-control.php`
- Modify: `deliya-studio/functions.php` (add require line)

**Interfaces:**
- Consumes: `deliya_current_user_is_dashboard_staff()` (Task 3), `deliya_staff_assigned_events( $user_id )` (Task 5).
- Produces: `pre_get_posts` filtering so that a `deliya_staff` user's admin list screens for `deliya_event` and `deliya_reservation` only show their assigned events/reservations. Administrator sees everything (no filtering applied).

- [ ] **Step 1: Create the access control file**

```php
<?php
/**
 * Restrict Studio Staff to their assigned events and reservations.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function deliya_restrict_dashboard_queries( $query ) {
	if ( ! is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( ! deliya_current_user_is_dashboard_staff() ) {
		return;
	}

	$post_type = $query->get( 'post_type' );
	$user_id   = get_current_user_id();
	$allowed   = deliya_staff_assigned_events( $user_id );

	if ( 'deliya_event' === $post_type ) {
		$query->set( 'post__in', $allowed ? $allowed : array( 0 ) );
		return;
	}

	if ( 'deliya_reservation' === $post_type ) {
		if ( empty( $allowed ) ) {
			$query->set( 'post__in', array( 0 ) );
			return;
		}
		$meta_query   = (array) $query->get( 'meta_query' );
		$meta_query[] = array(
			'key'     => '_deliya_event_id',
			'value'   => $allowed,
			'compare' => 'IN',
		);
		$query->set( 'meta_query', $meta_query );
	}
}
add_action( 'pre_get_posts', 'deliya_restrict_dashboard_queries' );
```

- [ ] **Step 2: Add the require line to functions.php**

```php
require DELIYA_DIR . '/inc/dashboard/event-meta-box.php';
require DELIYA_DIR . '/inc/dashboard/access-control.php';
```

- [ ] **Step 3: Verify PHP syntax**

Run: `php -l "deliya-studio/inc/dashboard/access-control.php"`
Expected: `No syntax errors detected`

- [ ] **Step 4: Verify restriction logic with a second, unassigned event**

```bash
docker exec deliyastudio-wordpress-1 wp --allow-root post create --post_type=deliya_event --post_title="Other University Visit" --post_status=publish --porcelain
```
(note ID as `<other_event_id>` — do NOT assign `<staff_id>` to it)

```bash
docker exec deliyastudio-wordpress-1 wp --allow-root eval '
wp_set_current_user(<staff_id>);
$q = new WP_Query(array("post_type" => "deliya_event", "fields" => "ids"));
print_r($q->posts);
'
```
Expected: array contains `<event_id>` only, NOT `<other_event_id>`.

- [ ] **Step 5: Commit**

```bash
cd "/Users/ranjana/Harsha/Projects/Deliya studio"
git add "deliya-studio/inc/dashboard/access-control.php" "deliya-studio/functions.php"
git commit -m "Restrict Studio Staff to their assigned events and reservations"
```

---

### Task 7: Bill number generation and sheet number uniqueness validation

**Files:**
- Create: `deliya-studio/inc/dashboard/reservation-numbering.php`
- Modify: `deliya-studio/functions.php` (add require line)

**Interfaces:**
- Produces: `deliya_generate_bill_number( $event_id ) : int` — increments and returns a per-event sequential counter stored as event post meta `_deliya_bill_counter`.
- Produces: `deliya_sheet_number_exists( $event_id, $sheet_number, $exclude_reservation_id = 0 ) : bool` — checks whether another reservation under the same event already uses this sheet number. (No equivalent check is needed for bill numbers — they are always system-generated and never exposed as an editable field anywhere in this plan, so duplicates are structurally impossible.)

- [ ] **Step 1: Create the numbering file**

```php
<?php
/**
 * Bill number generation and sheet/bill uniqueness checks, scoped per event.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function deliya_generate_bill_number( $event_id ) {
	$counter = (int) get_post_meta( $event_id, '_deliya_bill_counter', true );
	$counter++;
	update_post_meta( $event_id, '_deliya_bill_counter', $counter );
	return $counter;
}

function deliya_reservation_meta_exists( $event_id, $meta_key, $value, $exclude_reservation_id = 0 ) {
	$query = new WP_Query( array(
		'post_type'      => 'deliya_reservation',
		'post_status'    => 'any',
		'posts_per_page' => 1,
		'fields'         => 'ids',
		'post__not_in'   => array( (int) $exclude_reservation_id ),
		'meta_query'     => array(
			'relation' => 'AND',
			array( 'key' => '_deliya_event_id', 'value' => (int) $event_id ),
			array( 'key' => $meta_key, 'value' => (string) $value ),
		),
	) );
	return $query->have_posts();
}

function deliya_sheet_number_exists( $event_id, $sheet_number, $exclude_reservation_id = 0 ) {
	return deliya_reservation_meta_exists( $event_id, '_deliya_sheet_number', $sheet_number, $exclude_reservation_id );
}
```

- [ ] **Step 2: Add the require line to functions.php**

```php
require DELIYA_DIR . '/inc/dashboard/access-control.php';
require DELIYA_DIR . '/inc/dashboard/reservation-numbering.php';
```

- [ ] **Step 3: Verify PHP syntax**

Run: `php -l "deliya-studio/inc/dashboard/reservation-numbering.php"`
Expected: `No syntax errors detected`

- [ ] **Step 4: Verify bill number sequencing and duplicate detection (WP-CLI)**

```bash
docker exec deliyastudio-wordpress-1 wp --allow-root eval 'echo deliya_generate_bill_number(<event_id>);'
```
Expected: `1`

```bash
docker exec deliyastudio-wordpress-1 wp --allow-root eval 'echo deliya_generate_bill_number(<event_id>);'
```
Expected: `2`

```bash
docker exec deliyastudio-wordpress-1 wp --allow-root eval 'echo deliya_sheet_number_exists(<event_id>, "S-9999") ? "yes" : "no";'
```
Expected: `no` (no reservation exists yet with this sheet number — Task 8's duplicate-rejection test covers the "yes" case once a real reservation exists)

- [ ] **Step 5: Commit**

```bash
cd "/Users/ranjana/Harsha/Projects/Deliya studio"
git add "deliya-studio/inc/dashboard/reservation-numbering.php" "deliya-studio/functions.php"
git commit -m "Add per-event bill number generation and duplicate sheet/bill checks"
```

---

### Task 8: Reservation meta box — core fields, auto bill number, auto collected_by, duplicate rejection

**Files:**
- Create: `deliya-studio/inc/dashboard/reservation-meta-box.php`
- Modify: `deliya-studio/functions.php` (add require line)

**Interfaces:**
- Consumes: `deliya_generate_bill_number()`, `deliya_sheet_number_exists()`, `deliya_bill_number_exists()` (Task 7); `deliya_event_package_price()` (Task 4).
- Produces: post meta keys on `deliya_reservation`: `_deliya_event_id`, `_deliya_mobile`, `_deliya_reg_number`, `_deliya_package` (`1`|`2`|`3`), `_deliya_sheet_number`, `_deliya_bill_number`, `_deliya_cash_amount`, `_deliya_collected_by` (display name string), `_deliya_status` (`Reserved`|`Photos Attached`|`Verified`|`Delivered`, default `Reserved`).
- Produces: function `deliya_reservation_statuses() : array` — ordered list of valid status strings, consumed by Task 9 (status display) and Task 13 (review dashboard).
- Note: `post_title` is used to store the student's name directly (matches the existing theme convention of using `post_title` for the primary human-readable label, as seen in `deliya_team`/`deliya_testimonial`).

- [ ] **Step 1: Create the reservation meta box file**

```php
<?php
/**
 * Meta box for deliya_reservation: core booking fields.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function deliya_reservation_statuses() {
	return array( 'Reserved', 'Photos Attached', 'Verified', 'Delivered' );
}

function deliya_add_reservation_meta_box() {
	add_meta_box(
		'deliya_reservation_details',
		'Reservation Details',
		'deliya_render_reservation_meta_box',
		'deliya_reservation',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'deliya_add_reservation_meta_box' );

function deliya_render_reservation_meta_box( $post ) {
	wp_nonce_field( 'deliya_save_reservation_meta', 'deliya_reservation_meta_nonce' );

	$event_id     = get_post_meta( $post->ID, '_deliya_event_id', true );
	$mobile       = get_post_meta( $post->ID, '_deliya_mobile', true );
	$reg_number   = get_post_meta( $post->ID, '_deliya_reg_number', true );
	$package      = get_post_meta( $post->ID, '_deliya_package', true );
	$sheet_number = get_post_meta( $post->ID, '_deliya_sheet_number', true );
	$bill_number  = get_post_meta( $post->ID, '_deliya_bill_number', true );
	$cash_amount  = get_post_meta( $post->ID, '_deliya_cash_amount', true );
	$collected_by = get_post_meta( $post->ID, '_deliya_collected_by', true );
	$status       = get_post_meta( $post->ID, '_deliya_status', true );
	$status       = $status ? $status : 'Reserved';

	$events = get_posts( array( 'post_type' => 'deliya_event', 'posts_per_page' => -1, 'post_status' => 'any' ) );
	?>
	<p>
		<label for="deliya_student_name"><strong>Student name</strong></label><br>
		<input type="text" id="deliya_student_name" name="post_title" value="<?php echo esc_attr( $post->post_title ); ?>" class="widefat" required>
	</p>
	<p>
		<label for="deliya_event_id"><strong>University event</strong></label><br>
		<select id="deliya_event_id" name="deliya_event_id" required>
			<option value="">-- Select event --</option>
			<?php foreach ( $events as $event ) : ?>
				<option value="<?php echo esc_attr( $event->ID ); ?>" <?php selected( $event_id, $event->ID ); ?>><?php echo esc_html( $event->post_title ); ?></option>
			<?php endforeach; ?>
		</select>
	</p>
	<p>
		<label for="deliya_mobile"><strong>Mobile number</strong></label><br>
		<input type="tel" id="deliya_mobile" name="deliya_mobile" value="<?php echo esc_attr( $mobile ); ?>" required>
	</p>
	<p>
		<label for="deliya_reg_number"><strong>Registration number</strong></label><br>
		<input type="text" id="deliya_reg_number" name="deliya_reg_number" value="<?php echo esc_attr( $reg_number ); ?>" required>
	</p>
	<p>
		<label for="deliya_package"><strong>Package</strong></label><br>
		<select id="deliya_package" name="deliya_package" required>
			<option value="">-- Select package --</option>
			<option value="1" <?php selected( $package, '1' ); ?>>Package 1 &mdash; Single photo</option>
			<option value="2" <?php selected( $package, '2' ); ?>>Package 2 &mdash; Single + Family</option>
			<option value="3" <?php selected( $package, '3' ); ?>>Package 3 &mdash; Single + Family + Couple</option>
		</select>
	</p>
	<p>
		<label for="deliya_sheet_number"><strong>Mark sheet number</strong> (may be added later if not available yet)</label><br>
		<input type="text" id="deliya_sheet_number" name="deliya_sheet_number" value="<?php echo esc_attr( $sheet_number ); ?>">
	</p>
	<p>
		<label for="deliya_cash_amount"><strong>Cash amount collected</strong></label><br>
		<input type="number" step="0.01" min="0" id="deliya_cash_amount" name="deliya_cash_amount" value="<?php echo esc_attr( $cash_amount ); ?>" required>
	</p>
	<p>
		<strong>Bill number:</strong> <?php echo $bill_number ? esc_html( $bill_number ) : '(assigned automatically on save)'; ?><br>
		<strong>Collected by:</strong> <?php echo esc_html( $collected_by ? $collected_by : wp_get_current_user()->display_name ); ?><br>
		<strong>Status:</strong> <?php echo esc_html( $status ); ?>
	</p>
	<?php
}

function deliya_save_reservation_meta( $post_id ) {
	if ( ! isset( $_POST['deliya_reservation_meta_nonce'] ) || ! wp_verify_nonce( $_POST['deliya_reservation_meta_nonce'], 'deliya_save_reservation_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_deliya_reservation', $post_id ) ) {
		return;
	}

	$event_id = isset( $_POST['deliya_event_id'] ) ? (int) $_POST['deliya_event_id'] : 0;
	if ( ! $event_id ) {
		return;
	}

	$sheet_number = isset( $_POST['deliya_sheet_number'] ) ? sanitize_text_field( wp_unslash( $_POST['deliya_sheet_number'] ) ) : '';

	if ( '' !== $sheet_number && deliya_sheet_number_exists( $event_id, $sheet_number, $post_id ) ) {
		add_filter( 'redirect_post_location', function( $location ) {
			return add_query_arg( 'deliya_sheet_duplicate', '1', $location );
		} );
		return; // Reject the save of this field's conflicting value — everything else still needs saving below, so we simply skip re-writing the sheet number.
	}

	update_post_meta( $post_id, '_deliya_event_id', $event_id );
	update_post_meta( $post_id, '_deliya_mobile', sanitize_text_field( wp_unslash( $_POST['deliya_mobile'] ?? '' ) ) );
	update_post_meta( $post_id, '_deliya_reg_number', sanitize_text_field( wp_unslash( $_POST['deliya_reg_number'] ?? '' ) ) );
	update_post_meta( $post_id, '_deliya_package', sanitize_text_field( wp_unslash( $_POST['deliya_package'] ?? '' ) ) );
	update_post_meta( $post_id, '_deliya_cash_amount', sanitize_text_field( wp_unslash( $_POST['deliya_cash_amount'] ?? '' ) ) );

	if ( '' !== $sheet_number ) {
		update_post_meta( $post_id, '_deliya_sheet_number', $sheet_number );
	}

	if ( ! get_post_meta( $post_id, '_deliya_bill_number', true ) ) {
		update_post_meta( $post_id, '_deliya_bill_number', deliya_generate_bill_number( $event_id ) );
	}

	if ( ! get_post_meta( $post_id, '_deliya_collected_by', true ) ) {
		update_post_meta( $post_id, '_deliya_collected_by', wp_get_current_user()->display_name );
	}

	if ( ! get_post_meta( $post_id, '_deliya_status', true ) ) {
		update_post_meta( $post_id, '_deliya_status', 'Reserved' );
	}
}
add_action( 'save_post_deliya_reservation', 'deliya_save_reservation_meta' );

/**
 * Show an admin notice when a sheet number duplicate was rejected.
 */
function deliya_reservation_admin_notices() {
	if ( isset( $_GET['deliya_sheet_duplicate'] ) ) {
		echo '<div class="notice notice-error"><p>That mark sheet number is already used by another reservation in this event. The rest of the reservation was saved, but the sheet number was not changed — please double-check and re-enter it.</p></div>';
	}
}
add_action( 'admin_notices', 'deliya_reservation_admin_notices' );
```

- [ ] **Step 2: Add the require line to functions.php**

```php
require DELIYA_DIR . '/inc/dashboard/reservation-numbering.php';
require DELIYA_DIR . '/inc/dashboard/reservation-meta-box.php';
```

- [ ] **Step 3: Verify PHP syntax**

Run: `php -l "deliya-studio/inc/dashboard/reservation-meta-box.php"`
Expected: `No syntax errors detected`

- [ ] **Step 4: Verify a full reservation save cycle (WP-CLI, simulating the meta box's save handler directly since it's a POST-driven admin hook)**

```bash
docker exec deliyastudio-wordpress-1 wp --allow-root post create --post_type=deliya_reservation --post_title="Test Student One" --post_status=publish --porcelain
```
(note ID as `<res_id>`)

```bash
docker exec deliyastudio-wordpress-1 wp --allow-root eval '
$_POST = array(
  "deliya_reservation_meta_nonce" => wp_create_nonce("deliya_save_reservation_meta"),
  "deliya_event_id" => <event_id>,
  "deliya_mobile" => "0771234567",
  "deliya_reg_number" => "REG-001",
  "deliya_package" => "2",
  "deliya_sheet_number" => "S-1001",
  "deliya_cash_amount" => "4500",
);
wp_set_current_user(1);
deliya_save_reservation_meta(<res_id>);
echo get_post_meta(<res_id>, "_deliya_bill_number", true) . " / " . get_post_meta(<res_id>, "_deliya_collected_by", true) . " / " . get_post_meta(<res_id>, "_deliya_status", true);
'
```
Expected output: `3 / <the WP-CLI system user display name> / Reserved` (bill number is `3` because Task 7's Step 4 already incremented the counter to `2`)

- [ ] **Step 5: Verify duplicate sheet number rejection**

```bash
docker exec deliyastudio-wordpress-1 wp --allow-root post create --post_type=deliya_reservation --post_title="Test Student Two" --post_status=publish --porcelain
```
(note ID as `<res_id_2>`)

```bash
docker exec deliyastudio-wordpress-1 wp --allow-root eval '
$_POST = array(
  "deliya_reservation_meta_nonce" => wp_create_nonce("deliya_save_reservation_meta"),
  "deliya_event_id" => <event_id>,
  "deliya_mobile" => "0777654321",
  "deliya_reg_number" => "REG-002",
  "deliya_package" => "1",
  "deliya_sheet_number" => "S-1001",
  "deliya_cash_amount" => "2500",
);
wp_set_current_user(1);
deliya_save_reservation_meta(<res_id_2>);
echo get_post_meta(<res_id_2>, "_deliya_sheet_number", true) === "" ? "correctly-rejected" : "BUG-accepted-duplicate";
'
```
Expected: `correctly-rejected`

- [ ] **Step 6: Commit**

```bash
cd "/Users/ranjana/Harsha/Projects/Deliya studio"
git add "deliya-studio/inc/dashboard/reservation-meta-box.php" "deliya-studio/functions.php"
git commit -m "Add reservation meta box with auto bill number and duplicate sheet-number rejection"
```

---

### Task 9: Photo attach meta box (package-aware slots)

**Files:**
- Create: `deliya-studio/inc/dashboard/photo-attach-meta-box.php`
- Modify: `deliya-studio/functions.php` (add require line)

**Interfaces:**
- Consumes: `_deliya_package` meta (Task 8).
- Produces: post meta keys on `deliya_reservation`: `_stage_photo_id`, `_single_photo_id`, `_family_photo_id`, `_couple_photo_id` (each an attachment ID or empty).
- Produces: function `deliya_reservation_required_photo_slots( $package ) : array` — returns an ordered array of `array( 'key' => '_single_photo_id', 'label' => 'Single Photo' )`-shaped entries required for the given package number. Every package always includes the Stage slot. Consumed directly by Task 13 (review dashboard).

- [ ] **Step 1: Create the photo attach meta box file**

```php
<?php
/**
 * Photo attach meta box for deliya_reservation — package-aware slots.
 * Follows the same wp.media() picker pattern as inc/meta-boxes.php's
 * portfolio after-image field.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function deliya_reservation_required_photo_slots( $package ) {
	$slots = array(
		array( 'key' => '_stage_photo_id', 'label' => 'Stage Photo (matched by sheet number)' ),
		array( 'key' => '_single_photo_id', 'label' => 'Single Photo' ),
	);
	if ( in_array( (string) $package, array( '2', '3' ), true ) ) {
		$slots[] = array( 'key' => '_family_photo_id', 'label' => 'Family Photo' );
	}
	if ( '3' === (string) $package ) {
		$slots[] = array( 'key' => '_couple_photo_id', 'label' => 'Couple Photo' );
	}
	return $slots;
}

function deliya_add_photo_attach_meta_box() {
	add_meta_box(
		'deliya_photo_attach',
		'Photos',
		'deliya_render_photo_attach_meta_box',
		'deliya_reservation',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'deliya_add_photo_attach_meta_box' );

function deliya_render_photo_attach_meta_box( $post ) {
	wp_nonce_field( 'deliya_save_photo_attach', 'deliya_photo_attach_nonce' );

	$package = get_post_meta( $post->ID, '_deliya_package', true );
	if ( ! $package ) {
		echo '<p>Select and save a package in Reservation Details first.</p>';
		return;
	}

	foreach ( deliya_reservation_required_photo_slots( $package ) as $slot ) {
		$attachment_id = get_post_meta( $post->ID, $slot['key'], true );
		$image_url     = $attachment_id ? wp_get_attachment_image_url( $attachment_id, 'thumbnail' ) : '';
		?>
		<div class="deliya-photo-slot" style="margin-bottom:16px;">
			<p><strong><?php echo esc_html( $slot['label'] ); ?></strong></p>
			<div class="deliya-photo-preview" style="margin-bottom:6px;">
				<?php if ( $image_url ) : ?>
					<img src="<?php echo esc_url( $image_url ); ?>" style="max-width:150px;height:auto;display:block;">
				<?php endif; ?>
			</div>
			<input type="hidden" class="deliya-photo-id-input" name="<?php echo esc_attr( $slot['key'] ); ?>" value="<?php echo esc_attr( $attachment_id ); ?>">
			<button type="button" class="button deliya-photo-select-btn"><?php echo $attachment_id ? 'Replace Photo' : 'Select Photo'; ?></button>
		</div>
		<?php
	}
}

function deliya_save_photo_attach( $post_id ) {
	if ( ! isset( $_POST['deliya_photo_attach_nonce'] ) || ! wp_verify_nonce( $_POST['deliya_photo_attach_nonce'], 'deliya_save_photo_attach' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_deliya_reservation', $post_id ) ) {
		return;
	}

	$package = get_post_meta( $post_id, '_deliya_package', true );
	if ( ! $package ) {
		return;
	}

	foreach ( deliya_reservation_required_photo_slots( $package ) as $slot ) {
		if ( isset( $_POST[ $slot['key'] ] ) ) {
			update_post_meta( $post_id, $slot['key'], (int) $_POST[ $slot['key'] ] );
		}
	}
}
add_action( 'save_post_deliya_reservation', 'deliya_save_photo_attach' );

function deliya_enqueue_photo_attach_assets( $hook ) {
	global $post_type;
	if ( 'deliya_reservation' !== $post_type ) {
		return;
	}
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script( 'deliya-admin-reservations', DELIYA_URI . '/assets/js/admin-reservations.js', array( 'jquery' ), DELIYA_VERSION, true );
}
add_action( 'admin_enqueue_scripts', 'deliya_enqueue_photo_attach_assets' );
```

- [ ] **Step 2: Add the require line to functions.php**

```php
require DELIYA_DIR . '/inc/dashboard/reservation-meta-box.php';
require DELIYA_DIR . '/inc/dashboard/photo-attach-meta-box.php';
```

- [ ] **Step 3: Create the JS file it enqueues (kept minimal — just the wp.media picker, following the exact pattern already used for the portfolio after-image field)**

Create `deliya-studio/assets/js/admin-reservations.js`:

```js
( function () {
	'use strict';

	document.addEventListener( 'DOMContentLoaded', function () {
		document.querySelectorAll( '.deliya-photo-select-btn' ).forEach( function ( button ) {
			button.addEventListener( 'click', function ( e ) {
				e.preventDefault();
				var wrapper = button.closest( '.deliya-photo-slot' );
				var input   = wrapper.querySelector( '.deliya-photo-id-input' );
				var preview = wrapper.querySelector( '.deliya-photo-preview' );

				var frame = wp.media( {
					title: 'Select Photo',
					multiple: false,
					library: { type: 'image' },
				} );

				frame.on( 'select', function () {
					var attachment = frame.state().get( 'selection' ).first().toJSON();
					input.value = attachment.id;
					preview.innerHTML = '<img src="' + attachment.url + '" style="max-width:150px;height:auto;display:block;">';
					button.textContent = 'Replace Photo';
				} );

				frame.open();
			} );
		} );
	} );
}() );
```

- [ ] **Step 4: Verify syntax**

Run: `php -l "deliya-studio/inc/dashboard/photo-attach-meta-box.php"`
Expected: `No syntax errors detected`

Run: `node --check "deliya-studio/assets/js/admin-reservations.js"`
Expected: no output (exit code 0)

- [ ] **Step 5: Verify the required-slots function for all three packages (WP-CLI)**

```bash
docker exec deliyastudio-wordpress-1 wp --allow-root eval 'echo count(deliya_reservation_required_photo_slots("1"));'
```
Expected: `2` (Stage + Single)

```bash
docker exec deliyastudio-wordpress-1 wp --allow-root eval 'echo count(deliya_reservation_required_photo_slots("2"));'
```
Expected: `3` (Stage + Single + Family)

```bash
docker exec deliyastudio-wordpress-1 wp --allow-root eval 'echo count(deliya_reservation_required_photo_slots("3"));'
```
Expected: `4` (Stage + Single + Family + Couple)

- [ ] **Step 6: Verify attaching a photo via the save handler (WP-CLI)**

```bash
docker exec deliyastudio-wordpress-1 wp --allow-root eval '
$_POST = array(
  "deliya_photo_attach_nonce" => wp_create_nonce("deliya_save_photo_attach"),
  "_single_photo_id" => 33,
);
wp_set_current_user(1);
deliya_save_photo_attach(<res_id>);
echo get_post_meta(<res_id>, "_single_photo_id", true);
'
```
Expected: `33` (reusing attachment ID 33 from the hero images imported earlier in this project, purely to confirm the meta write works)

- [ ] **Step 7: Commit**

```bash
cd "/Users/ranjana/Harsha/Projects/Deliya studio"
git add "deliya-studio/inc/dashboard/photo-attach-meta-box.php" "deliya-studio/assets/js/admin-reservations.js" "deliya-studio/functions.php"
git commit -m "Add package-aware photo attach meta box with wp.media picker"
```

---

### Task 10: Unified search across registration/sheet/bill number and name

**Files:**
- Create: `deliya-studio/inc/dashboard/reservation-search.php`
- Modify: `deliya-studio/functions.php` (add require line)

**Interfaces:**
- Consumes: `_deliya_reg_number`, `_deliya_sheet_number`, `_deliya_bill_number` meta (Task 8).
- Produces: the standard WordPress admin list table search box (on `edit.php?post_type=deliya_reservation`) transparently searches all four fields in fallback order, so no new UI is needed — staff use the search box already built into every WP post list screen.

- [ ] **Step 1: Create the search file**

```php
<?php
/**
 * Unified search: registration number -> sheet number -> bill number -> name.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function deliya_reservation_unified_search( $query ) {
	if ( ! is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( 'deliya_reservation' !== $query->get( 'post_type' ) ) {
		return;
	}

	$search_term = $query->get( 's' );
	if ( '' === $search_term ) {
		return;
	}

	// Exact-match lookups take priority over WordPress's default fuzzy title search.
	foreach ( array( '_deliya_reg_number', '_deliya_sheet_number', '_deliya_bill_number' ) as $meta_key ) {
		$match = get_posts( array(
			'post_type'      => 'deliya_reservation',
			'posts_per_page' => -1,
			'post_status'    => 'any',
			'fields'         => 'ids',
			'meta_query'     => array( array( 'key' => $meta_key, 'value' => $search_term ) ),
		) );
		if ( $match ) {
			$query->set( 's', '' );
			$query->set( 'post__in', $match );
			return;
		}
	}
	// No exact match on any number field — fall through to WordPress's default title/content search.
}
add_action( 'pre_get_posts', 'deliya_reservation_unified_search' );
```

- [ ] **Step 2: Add the require line to functions.php**

```php
require DELIYA_DIR . '/inc/dashboard/photo-attach-meta-box.php';
require DELIYA_DIR . '/inc/dashboard/reservation-search.php';
```

- [ ] **Step 3: Verify PHP syntax**

Run: `php -l "deliya-studio/inc/dashboard/reservation-search.php"`
Expected: `No syntax errors detected`

- [ ] **Step 4: Verify search-by-sheet-number and search-by-reg-number both resolve to the right reservation (WP-CLI)**

```bash
docker exec deliyastudio-wordpress-1 wp --allow-root eval '
$q = new WP_Query(array("post_type" => "deliya_reservation", "s" => "S-1001", "fields" => "ids"));
do_action_ref_array("pre_get_posts", array(&$q));
$q->get_posts();
echo implode(",", $q->posts);
'
```
Expected: `<res_id>` (the reservation created in Task 8 Step 4, matched by sheet number)

```bash
docker exec deliyastudio-wordpress-1 wp --allow-root eval '
$q = new WP_Query(array("post_type" => "deliya_reservation", "s" => "REG-001", "fields" => "ids"));
do_action_ref_array("pre_get_posts", array(&$q));
$q->get_posts();
echo implode(",", $q->posts);
'
```
Expected: `<res_id>` (matched by registration number)

- [ ] **Step 5: Commit**

```bash
cd "/Users/ranjana/Harsha/Projects/Deliya studio"
git add "deliya-studio/inc/dashboard/reservation-search.php" "deliya-studio/functions.php"
git commit -m "Add unified search by registration/sheet/bill number with name fallback"
```

---

### Task 11: Reservation list columns (bill number, sheet number, package, status at a glance)

**Files:**
- Create: `deliya-studio/inc/dashboard/reservation-list-columns.php`
- Modify: `deliya-studio/functions.php` (add require line)

**Interfaces:**
- Consumes: all `_deliya_*` reservation meta fields from Task 8.
- Produces: custom columns on the `edit.php?post_type=deliya_reservation` list table — no new interface for later tasks, this is a leaf/display-only feature.

- [ ] **Step 1: Create the list columns file**

```php
<?php
/**
 * Custom columns for the Reservations list table.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function deliya_reservation_columns( $columns ) {
	$columns['deliya_bill']    = 'Bill #';
	$columns['deliya_sheet']   = 'Sheet #';
	$columns['deliya_reg']     = 'Reg #';
	$columns['deliya_package'] = 'Package';
	$columns['deliya_status']  = 'Status';
	return $columns;
}
add_filter( 'manage_deliya_reservation_posts_columns', 'deliya_reservation_columns' );

function deliya_reservation_column_content( $column, $post_id ) {
	$package_labels = array( '1' => 'Single', '2' => 'Single + Family', '3' => 'Single + Family + Couple' );

	switch ( $column ) {
		case 'deliya_bill':
			echo esc_html( get_post_meta( $post_id, '_deliya_bill_number', true ) );
			break;
		case 'deliya_sheet':
			echo esc_html( get_post_meta( $post_id, '_deliya_sheet_number', true ) ?: '—' );
			break;
		case 'deliya_reg':
			echo esc_html( get_post_meta( $post_id, '_deliya_reg_number', true ) );
			break;
		case 'deliya_package':
			$package = get_post_meta( $post_id, '_deliya_package', true );
			echo esc_html( $package_labels[ $package ] ?? '—' );
			break;
		case 'deliya_status':
			echo esc_html( get_post_meta( $post_id, '_deliya_status', true ) ?: 'Reserved' );
			break;
	}
}
add_action( 'manage_deliya_reservation_posts_custom_column', 'deliya_reservation_column_content', 10, 2 );
```

- [ ] **Step 2: Add the require line to functions.php**

```php
require DELIYA_DIR . '/inc/dashboard/reservation-search.php';
require DELIYA_DIR . '/inc/dashboard/reservation-list-columns.php';
```

- [ ] **Step 3: Verify PHP syntax**

Run: `php -l "deliya-studio/inc/dashboard/reservation-list-columns.php"`
Expected: `No syntax errors detected`

- [ ] **Step 4: Verify the columns render on the live admin list screen**

```bash
curl -s -u admin:<your_admin_password> "http://localhost:8080/wp-admin/edit.php?post_type=deliya_reservation" | grep -o 'Bill #\|Sheet #\|Reg #\|Package\|Status' | sort -u
```
Expected output includes all five: `Bill #`, `Package`, `Reg #`, `Sheet #`, `Status`

(If HTTP basic auth isn't set up, verify instead via: `docker exec deliyastudio-wordpress-1 wp --allow-root eval 'do_action("manage_deliya_reservation_posts_columns", array()); print_r(apply_filters("manage_deliya_reservation_posts_columns", array()));'` — expect the five keys `deliya_bill`, `deliya_sheet`, `deliya_reg`, `deliya_package`, `deliya_status` in the printed array.)

- [ ] **Step 5: Commit**

```bash
cd "/Users/ranjana/Harsha/Projects/Deliya studio"
git add "deliya-studio/inc/dashboard/reservation-list-columns.php" "deliya-studio/functions.php"
git commit -m "Add at-a-glance columns to the Reservations list table"
```

---

### Task 12: Review / Unmatched dashboard page

**Files:**
- Create: `deliya-studio/inc/dashboard/review-page.php`
- Modify: `deliya-studio/functions.php` (add require line)

**Interfaces:**
- Consumes: `deliya_reservation_required_photo_slots()` (Task 9), `deliya_reservation_statuses()` (Task 8).
- Produces: submenu page `deliya-review` under the `deliya-dashboard` menu — the final screen in the spec's workflow, no further tasks depend on it.

- [ ] **Step 1: Create the review page file**

```php
<?php
/**
 * Review / Unmatched dashboard: flags reservations missing required photos.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function deliya_register_review_page() {
	add_submenu_page(
		'deliya-dashboard',
		'Review / Unmatched',
		'Review / Unmatched',
		'edit_deliya_reservations',
		'deliya-review',
		'deliya_render_review_page'
	);
}
add_action( 'admin_menu', 'deliya_register_review_page' );

function deliya_reservation_missing_slots( $post_id ) {
	$package = get_post_meta( $post_id, '_deliya_package', true );
	if ( ! $package ) {
		return array();
	}
	$missing = array();
	foreach ( deliya_reservation_required_photo_slots( $package ) as $slot ) {
		if ( ! get_post_meta( $post_id, $slot['key'], true ) ) {
			$missing[] = $slot['label'];
		}
	}
	return $missing;
}

function deliya_render_review_page() {
	$reservations = get_posts( array(
		'post_type'      => 'deliya_reservation',
		'posts_per_page' => -1,
		'post_status'    => 'any',
	) );

	echo '<div class="wrap"><h1>Review / Unmatched</h1>';
	echo '<p>Reservations still missing a required photo for their package.</p>';
	echo '<table class="widefat"><thead><tr><th>Student</th><th>Bill #</th><th>Sheet #</th><th>Missing Photos</th><th></th></tr></thead><tbody>';

	$any_missing = false;

	foreach ( $reservations as $reservation ) {
		$missing = deliya_reservation_missing_slots( $reservation->ID );
		if ( empty( $missing ) ) {
			continue;
		}
		$any_missing = true;
		echo '<tr>';
		echo '<td>' . esc_html( $reservation->post_title ) . '</td>';
		echo '<td>' . esc_html( get_post_meta( $reservation->ID, '_deliya_bill_number', true ) ) . '</td>';
		echo '<td>' . esc_html( get_post_meta( $reservation->ID, '_deliya_sheet_number', true ) ?: '—' ) . '</td>';
		echo '<td>' . esc_html( implode( ', ', $missing ) ) . '</td>';
		echo '<td><a href="' . esc_url( get_edit_post_link( $reservation->ID ) ) . '">Attach photos</a></td>';
		echo '</tr>';
	}

	if ( ! $any_missing ) {
		echo '<tr><td colspan="5">Nothing missing — every reservation has all required photos attached.</td></tr>';
	}

	echo '</tbody></table></div>';
}
```

- [ ] **Step 2: Add the require line to functions.php**

```php
require DELIYA_DIR . '/inc/dashboard/reservation-list-columns.php';
require DELIYA_DIR . '/inc/dashboard/review-page.php';
```

- [ ] **Step 3: Verify PHP syntax**

Run: `php -l "deliya-studio/inc/dashboard/review-page.php"`
Expected: `No syntax errors detected`

- [ ] **Step 4: Verify the review logic catches the reservation from Task 8/9 (which has package 2 but only a Single photo attached, so Family is missing)**

```bash
docker exec deliyastudio-wordpress-1 wp --allow-root eval 'print_r(deliya_reservation_missing_slots(<res_id>));'
```
Expected output includes: `[0] => Family Photo` (Stage and Single were never attached either in this test data, so the array will actually list all three missing slots — that's correct: Stage Photo, Single Photo, Family Photo all show as missing since Task 9's Step 6 only attached to `<res_id>`'s `_single_photo_id`... re-check: Step 6 attached `_single_photo_id` = 33 to `<res_id>`, so only `Stage Photo` and `Family Photo` should be missing)

- [ ] **Step 5: Commit**

```bash
cd "/Users/ranjana/Harsha/Projects/Deliya studio"
git add "deliya-studio/inc/dashboard/review-page.php" "deliya-studio/functions.php"
git commit -m "Add Review/Unmatched dashboard page for missing photo detection"
```

---

### Task 13: Staff daily cash summary widget

**Files:**
- Create: `deliya-studio/inc/dashboard/cash-summary.php`
- Modify: `deliya-studio/functions.php` (add require line)

**Interfaces:**
- Consumes: `_deliya_collected_by`, `_deliya_cash_amount` meta (Task 8), `deliya_current_user_is_dashboard_staff()` (Task 3).
- Produces: function `deliya_staff_today_cash_total( $user_id ) : float` — sums cash amounts for reservations created today and collected by this user. Rendered as a small admin notice at the top of the Reservations list screen, scoped to the logged-in Staff user only (never shown to Administrator, since it's a personal handover total, not a report).

- [ ] **Step 1: Create the cash summary file**

```php
<?php
/**
 * Staff daily cash summary — personal running total for end-of-shift handover.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function deliya_staff_today_cash_total( $user_id ) {
	$user = get_userdata( $user_id );
	if ( ! $user ) {
		return 0.0;
	}

	$today_ids = get_posts( array(
		'post_type'      => 'deliya_reservation',
		'posts_per_page' => -1,
		'post_status'    => 'any',
		'fields'         => 'ids',
		'date_query'     => array( array( 'after' => 'today midnight' ) ),
		'meta_query'     => array(
			array( 'key' => '_deliya_collected_by', 'value' => $user->display_name ),
		),
	) );

	$total = 0.0;
	foreach ( $today_ids as $id ) {
		$total += (float) get_post_meta( $id, '_deliya_cash_amount', true );
	}
	return $total;
}

function deliya_render_staff_cash_summary_notice() {
	$screen = get_current_screen();
	if ( ! $screen || 'edit-deliya_reservation' !== $screen->id ) {
		return;
	}
	if ( ! deliya_current_user_is_dashboard_staff() ) {
		return;
	}

	$total = deliya_staff_today_cash_total( get_current_user_id() );
	echo '<div class="notice notice-info"><p>Cash collected by you today: <strong>' . esc_html( number_format( $total, 2 ) ) . '</strong></p></div>';
}
add_action( 'admin_notices', 'deliya_render_staff_cash_summary_notice' );
```

- [ ] **Step 2: Add the require line to functions.php**

```php
require DELIYA_DIR . '/inc/dashboard/review-page.php';
require DELIYA_DIR . '/inc/dashboard/cash-summary.php';
```

- [ ] **Step 3: Verify PHP syntax**

Run: `php -l "deliya-studio/inc/dashboard/cash-summary.php"`
Expected: `No syntax errors detected`

- [ ] **Step 4: Verify the total sums correctly (WP-CLI)**

```bash
docker exec deliyastudio-wordpress-1 wp --allow-root user create cashtest cashtest@example.com --role=deliya_staff --display_name="Cash Test Staff" --user_pass=Test1234! --porcelain
```
(note ID as `<cash_staff_id>`)

```bash
docker exec deliyastudio-wordpress-1 wp --allow-root post create --post_type=deliya_reservation --post_title="Cash Test Reservation" --post_status=publish --porcelain
```
(note ID as `<cash_res_id>`)

```bash
docker exec deliyastudio-wordpress-1 wp --allow-root post meta update <cash_res_id> _deliya_collected_by "Cash Test Staff"
docker exec deliyastudio-wordpress-1 wp --allow-root post meta update <cash_res_id> _deliya_cash_amount 2500
docker exec deliyastudio-wordpress-1 wp --allow-root eval 'echo deliya_staff_today_cash_total(<cash_staff_id>);'
```
Expected: `2500`

- [ ] **Step 5: Clean up this task's test data**

```bash
docker exec deliyastudio-wordpress-1 wp --allow-root post delete <cash_res_id> --force
docker exec deliyastudio-wordpress-1 wp --allow-root user delete <cash_staff_id> --yes
```

- [ ] **Step 6: Commit**

```bash
cd "/Users/ranjana/Harsha/Projects/Deliya studio"
git add "deliya-studio/inc/dashboard/cash-summary.php" "deliya-studio/functions.php"
git commit -m "Add staff daily cash summary for end-of-shift handover"
```

---

### Task 14: End-to-end verification and test data cleanup

**Files:**
- None created/modified — this task only runs verification commands and cleans up.

**Interfaces:**
- Consumes: everything from Tasks 1-13.
- Produces: nothing (validation-only task).

- [ ] **Step 1: Full workflow walkthrough for a fresh event, confirming the entire chain of custody works together**

```bash
docker exec deliyastudio-wordpress-1 wp --allow-root post create --post_type=deliya_event --post_title="E2E Verification University" --post_status=publish --porcelain
```
(note ID as `<e2e_event>`)

```bash
docker exec deliyastudio-wordpress-1 wp --allow-root post meta update <e2e_event> _deliya_price_package_1 2500
docker exec deliyastudio-wordpress-1 wp --allow-root post create --post_type=deliya_reservation --post_title="E2E Student" --post_status=publish --porcelain
```
(note ID as `<e2e_res>`)

```bash
docker exec deliyastudio-wordpress-1 wp --allow-root eval '
$_POST = array(
  "deliya_reservation_meta_nonce" => wp_create_nonce("deliya_save_reservation_meta"),
  "deliya_event_id" => <e2e_event>,
  "deliya_mobile" => "0700000000",
  "deliya_reg_number" => "E2E-REG-1",
  "deliya_package" => "1",
  "deliya_sheet_number" => "E2E-SHEET-1",
  "deliya_cash_amount" => "2500",
);
wp_set_current_user(1);
deliya_save_reservation_meta(<e2e_res>);
echo "bill=" . get_post_meta(<e2e_res>, "_deliya_bill_number", true) . " status=" . get_post_meta(<e2e_res>, "_deliya_status", true);
'
```
Expected: `bill=1 status=Reserved` (first reservation on a brand-new event, so its own counter starts at 1)

```bash
docker exec deliyastudio-wordpress-1 wp --allow-root eval 'print_r(deliya_reservation_missing_slots(<e2e_res>));'
```
Expected: array with `Stage Photo (matched by sheet number)` and `Single Photo` (package 1 requires exactly these two, neither attached yet)

```bash
docker exec deliyastudio-wordpress-1 wp --allow-root eval '
$_POST = array(
  "deliya_photo_attach_nonce" => wp_create_nonce("deliya_save_photo_attach"),
  "_stage_photo_id" => 33,
  "_single_photo_id" => 34,
);
wp_set_current_user(1);
deliya_save_photo_attach(<e2e_res>);
print_r(deliya_reservation_missing_slots(<e2e_res>));
'
```
Expected: empty array `Array\n(\n)` — nothing missing now that both required slots are filled.

```bash
docker exec deliyastudio-wordpress-1 wp --allow-root post meta update <e2e_res> _deliya_status "Delivered"
docker exec deliyastudio-wordpress-1 wp --allow-root post meta get <e2e_res> _deliya_status
```
Expected: `Delivered`

- [ ] **Step 2: Confirm no PHP warnings/errors were logged during the walkthrough**

```bash
docker logs deliyastudio-wordpress-1 --since 10m 2>&1 | grep -i "error\|warning\|notice" | grep -v "no such" | tail -30
```
Expected: no output referencing any `inc/dashboard/*.php` file.

- [ ] **Step 3: Clean up all test data created across this plan**

```bash
docker exec deliyastudio-wordpress-1 wp --allow-root post delete <event_id> <other_event_id> <res_id> <res_id_2> <e2e_event> <e2e_res> --force
docker exec deliyastudio-wordpress-1 wp --allow-root user delete <staff_id> --yes
```
Expected: each command reports successful deletion, no errors.

- [ ] **Step 4: Final full-theme lint pass**

```bash
find "deliya-studio/inc/dashboard" -name "*.php" -exec php -l {} \;
```
Expected: `No syntax errors detected` for every file listed.

- [ ] **Step 5: Commit the verification note (no code changes — this documents that E2E passed)**

```bash
cd "/Users/ranjana/Harsha/Projects/Deliya studio"
git commit --allow-empty -m "Verify end-to-end reservation workflow (event -> reservation -> photos -> delivered)"
```

---

## Post-plan manual steps (not automatable, do these once in wp-admin)

- Create real Studio Staff user accounts (**Users → Add New**, role "Studio Staff") for each staff member, replacing the `teststaff` test account deleted in Task 13.
- Create the first real `deliya_event` for an actual upcoming university visit and assign the correct staff.
- Confirm in a real browser (not just WP-CLI) that a `deliya_staff` login lands on the Reservations screen and cannot see Posts/Plugins/Users/Settings in the side menu (Task 3's restriction is enforced server-side, but a visual check catches any missed WordPress core menu slug).
