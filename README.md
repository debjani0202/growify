# GROWIFY — Digital Growth & Creative Agency (WordPress Theme + Core Plugin)

**GROWIFY** is a custom WordPress theme and core plugin built for a fictional digital creative agency (*"We build digital experiences that move businesses forward."*). Designed with a warm editorial aesthetic (`#F7F6F2` off-white, `#151515` deep charcoal, `#FF6633` vibrant orange) and structured using clean WordPress architecture that separates presentation (`growify-theme`) from business logic (`growify-core`).

> **Workspace Note:** This codebase was built in `c:\study\glowify` (the active workspace directory). When copying into LocalWP, copy the two folders `growify-theme` and `growify-core` as shown in the installation steps below.

---

## 1. Technologies Used

- **WordPress (6.0+)** — Custom Theme & Plugin APIs, Template Hierarchy, Custom Post Types, Custom Taxonomies, Shortcodes, `admin-post.php`, `dbDelta()`
- **PHP (8.0+ / tested on PHP 8.2.29)** — Modular object-oriented plugin classes, strict input sanitization, nonce verification, capability checks, `$wpdb` prepared/typed queries
- **HTML5 & CSS3** — Semantic landmarks, CSS custom properties, CSS Grid & Flexbox, fluid `clamp()` typography (`Manrope`), zero external CSS frameworks
- **Vanilla JavaScript (ES6+)** — Accessible mobile drawer, category filtering, smooth anchor scrolling, client-side form validation, `IntersectionObserver` scroll reveal

---

## 2. Project Structure

```text
c:\study\glowify\
├── growify-theme/                  # Presentation layer (WordPress Custom Theme)
│   ├── style.css                   # WordPress theme header metadata
│   ├── functions.php               # Theme supports, menu registration, asset enqueueing, template helpers
│   ├── header.php                  # Sticky editorial header, primary nav, mobile menu drawer
│   ├── footer.php                  # 4-column charcoal footer with dynamic service links & sample contact info
│   ├── front-page.php              # 10-section agency homepage
│   ├── page-about.php              # About page (story, mission/vision, values, fictional team profiles)
│   ├── page-services.php           # Services overview page pulling dynamic CPT services
│   ├── page-work.php               # Portfolio page with dynamic category filter toolbar
│   ├── page-contact.php            # Contact page with sample studio info & secure form
│   ├── single-growify_service.php  # Single service detail template
│   ├── single-growify_project.php  # Single project case study template
│   ├── archive-growify_project.php # Project archive & category archive template
│   ├── page.php / single.php / archive.php / index.php / 404.php
│   ├── screenshot.jpg              # Theme thumbnail in WordPress Appearance -> Themes
│   ├── assets/
│   │   ├── css/main.css            # Complete editorial design system & responsive breakpoints
│   │   ├── js/main.js              # Mobile nav, JS portfolio filtering, form validation, reveal
│   │   └── images/                 # Bundled local editorial studio & project imagery
│   └── template-parts/
│       ├── card-service.php        # Reusable service card
│       ├── card-project.php        # Reusable portfolio project card
│       ├── contact-form.php        # Plugin form delegation wrapper
│       └── section-cta.php         # Reusable "READY TO BUILD SOMETHING GREAT?" CTA band
│
├── growify-core/                   # Business logic layer (WordPress Plugin)
│   ├── growify-core.php            # Plugin header, constants, activation/deactivation hooks
│   └── includes/
│       ├── class-post-types.php    # Services & Projects CPTs, project_category taxonomy, meta boxes
│       ├── class-enquiries.php     # dbDelta table, secure admin-post handler, Admin Enquiries UI
│       └── class-seeder.php        # Idempotent seeder for pages, 5 services, and 4 sample projects
│
└── README.md
```

---

## 3. Shortest Reliable Local Installation (LocalWP)

LocalWP is already installed on this machine (`C:\Users\91863\Local Sites\`). Follow these steps to launch **Growify** live on WordPress in ~3 minutes:

1. **Create a new WordPress site in LocalWP:**
   - Open **Local**.
   - Click **+ (Add Local Site)** → **Create a new site** → Name it `growify` → Choose **Preferred** environment (PHP 8.2 / MySQL 8) → Set admin username/password → Click **Add Site**.
2. **Copy Theme and Plugin into the new WordPress site:**
   - Copy `c:\study\glowify\growify-theme` into:
     `C:\Users\91863\Local Sites\growify\app\public\wp-content\themes\growify-theme`
   - Copy `c:\study\glowify\growify-core` into:
     `C:\Users\91863\Local Sites\growify\app\public\wp-content\plugins\growify-core`
3. **Activate Plugin & Theme in WordPress Admin:**
   - Open **WP Admin** from LocalWP (`http://growify.local/wp-admin`).
   - Go to **Plugins → Installed Plugins** and click **Activate** on **Growify Core**.
     - *On activation, Growify Core automatically creates the `wp_growify_enquiries` database table, seeds the 5 pages (`Home`, `About`, `Services`, `Work`, `Contact`), sets `Home` as the static front page, seeds 5 Services, and seeds 4 sample Projects with categories.*
   - Go to **Appearance → Themes** and click **Activate** on **Growify**.
4. **Verify Permalinks:**
   - Go to **Settings → Permalinks**, ensure **Post name** (`/%postname%/`) is selected, and click **Save Changes** once.
5. **View the Site:**
   - Click **Open Site** in LocalWP (`http://growify.local`).

*(Optional: Visit **Enquiries → Setup & Demo Data** in WP Admin anytime to re-verify or re-seed missing sample content without duplicating existing items.)*

---

## 4. Implemented Features

### Custom Theme (`Growify`)
- **Homepage (`front-page.php`):** Navigation bar, Hero (`WE TURN BOLD IDEAS INTO DIGITAL EXPERIENCES.`), Philosophy/Intro, 5 Dynamic Services on charcoal contrast band, Selected Work staggered editorial grid, Why Choose Us 4 pillars, 4-stage Process timeline (`Discover` → `Design` → `Develop` → `Deliver`), clearly labelled Fictional Sample Testimonials, CTA Banner, and 4-column Dark Footer.
- **Interior Pages:** `About`, `Services`, `Work` (with live JS category filtering), `Contact`, plus single case study (`single-growify_project.php`) and single service (`single-growify_service.php`) templates.
- **Responsive Design:** Intentional grid adaptations across desktop (`1440px+`), laptop (`1024px–1366px`), tablet (`768px`), and mobile (`375px–430px`) with a keyboard-accessible mobile drawer (`Esc` to close, focus management).

### Custom Plugin (`Growify Core`)
- **Custom Post Types:** `growify_service` (`Services`) and `growify_project` (`Projects`) with custom admin meta boxes (`_growify_service_number`, `_growify_service_icon`, `_growify_service_deliverables`, `_growify_project_client`, `_growify_project_year`, `_growify_project_scope`, `_growify_project_fallback_image`).
- **Custom Taxonomy:** `project_category` (`Web Development`, `UI/UX Design`, `Branding`, `SEO & Growth`).
- **Contact Enquiry Database & Admin Management:**
  - Creates `{prefix}growify_enquiries` via `dbDelta()` on activation.
  - Processes submissions via `admin-post.php` (`admin_post_nopriv_growify_submit_enquiry` & `admin_post_growify_submit_enquiry`).
  - Enforces `wp_verify_nonce()`, honeypot spam check, server-side length/email validation, `sanitize_text_field()`, `sanitize_email()`, `sanitize_textarea_field()`, and `$wpdb->insert()` with explicit `%s` format specifiers.
  - Adds **Enquiries** top-level admin menu (with unread count badge) restricted to `manage_options`, supporting **All / Unread / Read** filtering, **Mark as Read / Unread**, and **Delete** (all verified with `check_admin_referer()`).

---

## 5. Verification & Testing Steps

### Checks Already Run
- **PHP 8.2.29 Syntax Lint (`php -l`):** Verified all 24 PHP files across `growify-core` and `growify-theme` — 0 syntax errors.
- **JavaScript Syntax Check (`node --check`):** Verified `growify-theme/assets/js/main.js` — 0 syntax errors.
- **Template Render Harness (`E_ALL`):** Executed `front-page.php`, `page-about.php`, `page-services.php`, `page-work.php`, and `page-contact.php` with mocked WordPress functions — 0 PHP warnings, notices, or fatal errors; verified all image references, single `<h1>` per page, filter-to-card category parity, and contact form fields.
- **Plugin Security & Logic Test:** Verified CPT/taxonomy registration, nonce failure rejection, invalid email rejection, HTML/script tag stripping, and `$wpdb->insert()` payload structure.

### Live LocalWP Checklist (Before Interview)
1. Activate **Growify Core** and **Growify** in LocalWP.
2. Browse **Home**, **About**, **Services**, **Work**, and **Contact** at desktop and mobile widths (`DevTools` 1440px, 768px, 375px).
3. Test the **Work** category filter buttons (`All Work`, `Web Development`, `UI/UX Design`, `Branding`, `SEO & Growth`).
4. Submit a test enquiry on **Contact**, confirm the success banner, then open **WP Admin → Enquiries**, verify the new unread entry appears, and click **Mark as Read**.
5. Open a **Service** detail page and a **Project** case study page to verify permalinks.

---

## 6. Interview Explanation Guide

Use these talking points if asked to walk through your codebase in tomorrow's interview:

1. **Why separate `growify-theme` and `growify-core`?**
   - In professional WordPress development, **presentation belongs in the theme** and **data structures/business logic belong in a plugin**. If the client switches themes later, their `Services`, `Projects`, and `wp_growify_enquiries` table remain intact instead of disappearing with `functions.php`.
2. **How does the WordPress Template Hierarchy work here?**
   - `front-page.php` renders the homepage; `page-{slug}.php` (`page-about.php`, `page-services.php`, `page-work.php`, `page-contact.php`) automatically matches page slugs; `single-growify_project.php` and `single-growify_service.php` render individual CPT items; `archive-growify_project.php` handles taxonomy/CPT archives; reusable blocks live in `template-parts/` loaded via `get_template_part()`.
3. **How is the Contact Form secured against CSRF, XSS, and SQL Injection?**
   - **CSRF:** `wp_nonce_field( 'growify_contact_enquiry', 'growify_contact_nonce' )` on the form and `wp_verify_nonce()` on submission, plus `check_admin_referer()` on admin Mark-as-Read/Delete actions.
   - **XSS & Sanitization:** Inputs are sanitized before storage (`sanitize_text_field`, `sanitize_email`, `sanitize_textarea_field`) and escaped on every output (`esc_html`, `esc_attr`, `esc_url`).
   - **SQL Injection:** Database table creation uses `dbDelta()`, inserts use `$wpdb->insert()` with explicit `%s` format specifiers, and admin queries use `$wpdb->prepare()`, `$wpdb->update()`, and `$wpdb->delete()`.
   - **Authorization:** Admin enquiries UI and actions enforce `current_user_can( 'manage_options' )`.
4. **How does the frontend remain resilient?**
   - Zero heavy JS frameworks or page builders; `main.js` is deferred, portfolio filtering updates `aria-pressed` states, mobile drawer handles `Escape` and resize cleanup, and scroll-reveal animations only activate when `IntersectionObserver` is available (with a timeout fallback so content never remains hidden).
