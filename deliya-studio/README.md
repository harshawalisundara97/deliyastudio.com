# Deliya Studio — WordPress Theme

## Setup

1. Upload the `deliya-studio` folder to `wp-content/themes/` and activate it in **Appearance → Themes**.
2. Go to **Settings → Permalinks** and click **Save** (to flush rewrite rules for the custom post types).
3. Create these pages in **Pages → Add New** and assign the matching template (right sidebar → Page Attributes → Template):
   - **Home** → set as static front page in **Settings → Reading** (theme also provides `front-page.php` automatically).
   - **Services** → Template: *Services*
   - **Gallery** → Template: *Gallery*
   - **Portfolio** → Template: *Portfolio*
   - **About** → Template: *About*
   - **Contact** → Template: *Contact*
   - **Book a Session** → Template: *Book a Session* (slug must be `book-a-session`)
4. Build the primary menu in **Appearance → Menus**, assign to "Primary Menu" location, and add the pages above.
5. Add content:
   - **Gallery** menu item (left admin sidebar) → add photos, assign Shoot Categories (Graduation, Batch Photos, Events, Weddings, Portraits, Commercial).
   - **Portfolio** → add showcase projects with featured image, client/university, and project date.
   - **Testimonials** → add client quotes (title = client name, content = quote).
   - **Partner Logos** → upload university/company logos as featured images for the homepage marquee.
   - **Bookings** → view/manage incoming booking requests (read-only submissions, update status).
6. Set studio details in **Appearance → Customize → Deliya Studio Settings** (phone, WhatsApp, email, address, socials, homepage hero text/images).

## Notes

- No page builder or third-party plugins required — booking form, gallery filter, lightbox, and animations are all built into the theme.
- Booking and contact form submissions email the site admin address (**Settings → General → Administration Email**) and are also stored under **Bookings** in wp-admin.
- Replace placeholder colors/fonts in `assets/css/main.css` (`:root` variables) if brand colors change.
