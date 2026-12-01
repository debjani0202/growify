## 6. Technical Architecture & Implementation Decisions

This section describes the key architectural decisions, WordPress implementation details, security practices, and frontend engineering considerations used in GROWIFY.

### 1. Separation of Theme and Plugin Architecture

The project follows the WordPress separation-of-concerns principle:

- **`growify-theme` (Presentation Layer):** Handles the website's visual design, layouts, responsive styling, navigation, and template rendering.
- **`growify-core` (Business Logic Layer):** Handles Custom Post Types, custom taxonomies, meta boxes, enquiry processing, database operations, and admin functionality.

**Why this approach?**

Keeping business logic separate from the theme makes the project easier to maintain and extend. If the website's theme is changed, the Services and Projects content structures and the custom enquiries table remain independent of the theme.

### 2. WordPress Template Hierarchy & Reusable Components

The theme uses WordPress Template Hierarchy to render the appropriate template for different pages and content types.

| Template | Responsibility |
|---|---|
| `front-page.php` | Homepage rendering |
| `page-about.php` | About page |
| `page-services.php` | Services overview |
| `page-work.php` | Portfolio listing |
| `page-contact.php` | Contact page |
| `single-growify_project.php` | Individual project details |
| `single-growify_service.php` | Individual service details |
| `archive-growify_project.php` | Project archive and category listings |

Reusable interface sections are organized inside `template-parts/` and included using `get_template_part()`.

Examples include:
- `card-service.php` — Reusable service card.
- `card-project.php` — Reusable project card.
- `section-cta.php` — Reusable call-to-action section.
- `contact-form.php` — Contact form integration.

This structure improves code organization, reusability, and maintainability.

### 3. Contact Form Security & Database Handling

The contact enquiry system uses WordPress security APIs and database functions to protect user input and manage enquiry records.

**CSRF Protection**
- `wp_nonce_field()` generates a security token in the contact form.
- `wp_verify_nonce()` verifies the token when the form is submitted.
- `check_admin_referer()` verifies admin actions such as marking enquiries as read or deleting them.

**Input Sanitization & Output Escaping**
- `sanitize_text_field()` cleans text input.
- `sanitize_email()` sanitizes email input.
- `sanitize_textarea_field()` cleans message content.
- `esc_html()`, `esc_attr()`, and `esc_url()` are used to safely escape output in the appropriate HTML contexts.

**Database Security**
- `dbDelta()` creates or updates the custom enquiries table structure.
- `$wpdb->insert()` stores enquiry records using explicit format specifiers.
- `$wpdb->prepare()` prepares SQL queries with placeholders.
- `$wpdb->update()` and `$wpdb->delete()` handle enquiry record updates and deletion.

**Authorization**
- `current_user_can('manage_options')` checks administrator capabilities before allowing access to enquiry management functionality.

Together, these measures help protect against common web security risks, including CSRF, XSS, SQL injection, and unauthorized administrative actions.

### 4. Frontend Performance, Accessibility & Resilience

The frontend uses lightweight Vanilla JavaScript (ES6+) without relying on heavy JavaScript frameworks or external CSS frameworks.

Key implementation details:

- **Deferred JavaScript:** Loads the main JavaScript file using deferred execution to avoid unnecessarily blocking HTML parsing.
- **Accessible Navigation:** The mobile navigation drawer supports keyboard interaction, Escape-key closing, and focus management.
- **Accessible Portfolio Filtering:** Filter controls update their `aria-pressed` states to communicate selection status to assistive technologies.
- **IntersectionObserver:** Detects when elements enter the viewport to trigger scroll-reveal animations.
- **Fallback Handling:** Content remains visible when IntersectionObserver is unavailable, preventing animations from leaving content hidden.
- **Responsive Layout:** CSS Grid, Flexbox, CSS custom properties, and fluid typography support different screen sizes.

These practices improve usability, accessibility, maintainability, and frontend performance.
