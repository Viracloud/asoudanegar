# Session handover — V4
Static repository review completed from uploaded snapshot. No application code modified; no tests/build executed. Phase 01 local runtime baseline remains pending. Read REPOSITORY_BASELINE.md and ADMIN_TEMPLATE_MAP.md. Phase 02 authorization decisions pending owner approval. Record commands, exact results, changed files, risks, next phase and approval here.

## Public language menu alignment — 2026-12-17

Centered the three option labels in the shared language menu. Chrome verified matching label centers and locale destinations on the Contact page in Dari, Pashto and English at 360, 768, 1024 and 1440 CSS pixels. The Vite build passed.

## Contact page redesign — 2026-12-17

The standalone Contact page reuses the public layout, header, cover, breadcrumb and footer. Localized cards display the configured contact details and social accounts from General Settings. The form uses a 40/60 desktop grid with the details at the reading start and stacks below them on mobile. Ordinary validation redirects restore bounded input once from encrypted session flash. The Contact response is private and uncached. The honeypot and attachment checks still discard inputs. Inquiry storage, optional email delivery and the administrator inbox use the existing workflow. Database schema and business records were untouched.

PHP lint, Blade compilation and Vite passed. All six Chrome visits returned HTTP 200 at 390 and 1440 CSS pixels in Dari, Pashto and English. The browser verified card and form placement, fonts, field labels, keyboard focus, the telephone and email schemes, and the configured social link. No horizontal overflow or clipped contact text was found. An invalid submission with only an optional value verified the error summary, field errors and one-time restoration without creating an inquiry. The current settings have no address or verified map location, so those were absent. No successful inquiry was submitted and the test database was left untouched. Captures and browser measurements are under `storage/framework/testing/contact-redesign/`.

## Database responsibility policy — 2026-12-17

The owner adopted the [database responsibility policy](PROJECT_ARCHITECTURE.md#database-responsibility-separation) after the settings scalability review. The Business Areas migration added 39 columns and widened three legacy address columns to `TEXT` to fit MariaDB's row-size limit. Keep the existing `settings` columns and data in place. For new page-specific fields, check the owning domain first and assess MariaDB row-size limits before any migration. This checkpoint changed documentation only.

## Public menu page visual alignment — 2026-12-12

Added a shared public page title treatment with a restrained gold accent and aligned the about, activity, service, product, contact, and detail page headings. Activity, service, and product index pages now use a consistent centered heading and intro spacing while retaining their existing page-specific content and CMS behavior. Updated MODULE_MAP.md. Blade view caching and Vite build succeeded; `git diff --check` passed. Browser checks at 360, 768, 1024 and 1440 px across locales were not performed in this turn.

## Phase 01 completion — 2026-12-02

Phase 01 approved and completed. Read-only checks confirmed 20 Laravel routes and an isolated SQLite in-memory connection. The full Pest suite passed 25/25 with 61 assertions in 2.305 s. Vite passed in 1.58 s and wrote the manifest plus CSS and JavaScript assets without warnings. See REPOSITORY_BASELINE.md for the test harness retry, command evidence, and Git and Apache plans. Browser and Apache HTTP verification remain pending.

Workspace changes: REPOSITORY_BASELINE.md, PROJECT_ARCHITECTURE.md, MODULE_MAP.md, ADMIN_TEMPLATE_MAP.md, SESSION_HANDOVER.md and regenerated Vite output. Application code, dependencies, auth, migrations, Git and system configuration were untouched. Phase 01 database clarification recorded: MySQL target, MariaDB 10.11.16 XAMPP binary detected, live and production targets unverified, SQLite fast suite and isolated MySQL integration planned.

Phase 02 baseline readiness: GO for separate owner approval. The administrator gate remains absent. Production CMS access remains gated. Confirm the live and production database engines, isolated schema name/permissions, provisioning and admin verification policy before dependent changes. Phase 02 has not started.


## Phase 02 implementation — 2026-12-02

Implemented the access-admin Gate, the users.is_admin migration, verified administrator routing, disabled public registration, local interactive admin:create, and transactional last-administrator protection. Existing Breeze login, logout, reset, confirmation, verification, and profile routes were preserved. Registration test expectations changed to assert HTTP 404 and no account creation, per approved policy. See MODULE_MAP.md for paths.

Baseline commit: 956fd522e3bf84632b12ca5dd36697563bba55b3. Full isolated Pest: 48 passed, 0 failed, 0 skipped, 0 errors, 185 assertions, 2.171 s. Vite: success in 677 ms. Admin middleware confirmed through route:list. No Phase 02 commit, external transfer, real credentials, real email, or development/production migration.

Focused self-review found no open P0 issue in the reviewed code. P1 operational gates: MySQL/MariaDB locking and migration still require isolated integration verification, and the Apache public-root configuration must be verified before serving the application. P2: live mail delivery, verified administrator continuity, and database listener scope remain unverified. The last-admin rule counts unverified administrators. Full Phase 02 operational acceptance and Phase 03 readiness are NO-GO until the required evidence is available and the owner approves continuation. Arefin integration has not started.

## Phase 02-B outcome — 2026-12-02

Supersedes the Phase 02 administrator-count and concurrency policy. Standard Breeze profile requests now forbid all administrator self-deletion and administrator email changes. Name and password flows remain available. Ordinary email and deletion behavior are covered, including a replayed remember-me cookie. The earlier InnoDB concurrency concern for administrator self-deletion is retired because no profile request can delete an administrator.

Full isolated Pest: 52 passed, 0 failed, 0 errors, 0 skipped, 215 assertions, 2.397 s. Vite: success in 571 ms. Focused self-review found no open P0 or P1 application issue in the reviewed Phase 02 changes. P1 operational gates remain the isolated MariaDB check and Apache public-root verification. P2 operational checks remain mail delivery, canonical URL and database listener scope. No real mail, accounts, migrations outside SQLite, system changes, or new commit.

Phase 02 implementation acceptance: GO. Phase 02 operational acceptance and Phase 03 readiness: NO-GO pending approved verification. See REPOSITORY_BASELINE.md for database and Apache checkpoints. Phase 03 and Arefin integration remain pending.

## Phase 02-C authentication checkpoint

The authorized integration work is blocked before authenticated database verification. The owner must authenticate locally using an authorized operator account and verify live server metadata and availability of asoudanegar_testing and asoudanegar_test. No database writes, grants, migrations or MariaDB tests were attempted. No integration profile was activated. The independent isolated SQLite suite passed 52/52 with 215 assertions in 2.365 s. Database acceptance, operational acceptance and Phase 03 readiness remain NO-GO. See REPOSITORY_BASELINE.md for evidence. No Phase 02 commit or Phase 03 work.

## Phase 02 closure — approved development readiness

Final review included staged candidates and new, previously untracked application and test files. No unresolved critical issue was found in the reviewed application code. Existing SQLite test evidence is 52 passed, 215 assertions, 0 failed, 0 errors and 0 skipped. Vite was previously successful. No application code changed during closure.

The owner approved the existing XAMPP database and configuration for development and isolated SQLite for automated checks. MariaDB integration is deferred to pre-release and has not been verified. Phase 02 implementation acceptance and Phase 03 development readiness are GO. Production readiness remains NO-GO. Verify the Apache public root and localhost path protection before browser testing. Database network exposure, real email delivery, canonical URL and production configuration remain open. Development migration execution awaits separate owner approval. Phase 03 has not started.

## Phase 03 source integration

Replaced the minimal dashboard with the approved Arefin-derived Blade layout. The active navigation exposes Dashboard, Profile, the public site and CSRF-protected logout, with responsive and keyboard-ready interaction. The shared Breeze guest layout applies the brand across login, forgotten/reset password, verification and confirmation. No route, Gate, auth controller, dependency or raw template was changed.

Full isolated Pest: 54 passed, 0 failed, 0 errors, 0 skipped, 239 assertions, 2.310 s. Vite 8.4.0: success in 536 ms. PHP and JavaScript syntax checks and git diff --check passed. Static asset checks verified the selected local files. No browser or live HTTP checks were performed. The inspected Apache configuration did not contain asoudanegar.test and showed localhost rooted at C:/xampp/htdocs. Browser work remains pending at 1440, 1024, 768 and 360 pixels, including sidebar and account interactions, authentication screens, asset requests, console and horizontal overflow.

At Phase 03 source integration, the effective development schema and migration status had not been verified. The Phase 02 migration had not been applied to development, and the work used no live database, real administrator or real email. Migration approval was pending at that checkpoint. Phase 04 later verified the development schema and dedicated MariaDB test environment. Listener scope, real mail and production configuration remained operational gates.

Phase 03 source implementation acceptance: GO. Browser acceptance remains pending. Phase 04 readiness: NO-GO until the outstanding Phase 03 browser acceptance is resolved or explicitly deferred by the owner. No Phase 03 commit or Phase 04 implementation.


## Phase 04 handover — 2026-12-03

Phase 04 source includes locale configuration, middleware, localized homepages, canonical and alternate links, a public language switcher, and a protected admin session preference. Arefin and Breeze layouts use the same document language and direction configuration. The existing Laravel placeholder remains the public page pending the approved content phases.

The prior owner-approved read-only database check confirmed `mysql` at `127.0.0.1:3306`, schema `asoudanegar`, and MariaDB 10.11.16. All four migrations were recorded in batch 1. There were nine InnoDB tables using utf8mb4_unicode_ci, four migration records, and one session row. The other tables were empty. `users.is_admin` is nonnullable and defaults to 0. No development database write was needed for Phase 04. MariaDB integration testing remains deferred until pre-release.

Phase 03 baseline was 54 passing tests with 239 assertions on the former SQLite profile. With owner approval, Phase 04 provisioned `asoudanegar_testing` and `asoudanegar_test@127.0.0.1` on the existing MariaDB 10.11.16 server. Live database and account checks confirmed InnoDB, utf8mb4_unicode_ci, and privileges restricted to the literal test schema. A separate development access probe was denied. The guarded suite exposes only the test connection and rejects missing credentials, production settings and cached configuration. The test password is stored outside the repository in Windows user-protected storage. No development records or primary dotenv settings changed.

Pest passed 69 of 69 tests with 868 assertions, zero failures, errors or skips, in 5.588 seconds. The suite covered the original administrator migration against pre-existing and new rows in a MariaDB temporary table. The dedicated schema contained all four migration records and `users.is_admin` was nonnullable with a default of 0. Vite 8.4.0 built in 1.15 seconds. PHP syntax passed for 38 changed PHP files. Admin JavaScript syntax and Git whitespace checks passed.

Headless Chrome checked 57 page views across Dari, Pashto, and English at 1440, 1024, 768 and 360 pixels. The public, administration, login, and profile views were included, with representative password and verification flows. The native signed email verification route activated the synthetic account without sending mail. Public switching, backend switching, focus transfer and return from the mobile sidebar, authentication persistence, canonical URLs and alternate links were verified. An authenticated language POST without a CSRF token returned 419. Segoe UI rendered the localized dashboard headings. The final run had no browser console errors, asset failures or horizontal overflow. The fixture server was stopped and the synthetic account removed. Native-speaker review has not been performed.

Phase 04 is accepted for local development and Phase 05 is ready for separate owner approval. Production readiness still requires the Apache public-root and legacy URL exposure checks, database listener and network review, real email delivery, and production configuration and database compatibility checks.

## Phase 03 final verification — 2026-12-02

Phase 03 is accepted for local development. Headless Chrome verified the integrated dashboard and Breeze login, forgotten password, reset, email verification and password confirmation at 1440, 1024, 768 and 360 pixels. The guarded PHP dev server used 127.0.0.1:8001 because the requested port 8000 answered from a separate listener. The fixture used a temporary SQLite database outside the project and a synthetic administrator verified via the native signed email verification route. No real mail or real administrator was created. Tested profile navigation, POST logout, guest redirect, menu controls, mobile focus transfer and return, focus visibility and no horizontal overflow, failed requests or console errors in the final run. Fixed mobile sidebar transition/focus timing, reinforced visible navigation focus and added a light backing to the official logo for contrast.

Final isolated Pest: 54 passed, 0 failed, 0 errors, 0 skipped, 239 assertions, 2.459 s. Vite 8.4.0: success in 634 ms. PHP and JavaScript syntax checks and Git whitespace checks passed.

Development configuration is mysql at 127.0.0.1:3306 with database asoudanegar, and connection is available. Read-only migration status reports that the migration table does not exist. The users table and the other seven expected initial tables are absent. The four up methods create the Laravel tables or add is_admin. No development migration or account creation was performed. Owner confirmation of the intended schema and its backup requirements, plus approval of php artisan migrate, are still required. If a real admin is needed after migration, the owner may run php artisan admin:create locally and use the existing verification workflow.

Phase 04 local development readiness: GO after explicit Phase 04 approval. Release readiness remains NO-GO pending Apache public-root and legacy path protection, MariaDB integration and network review, real email delivery and production configuration. No Phase 04 work or system configuration changes.

## Phase 05 general settings and media

The owner accepted Phase 04 and approved the settings and media implementation. The pending autonomy documentation was reviewed and committed independently as `8ec0334` (`docs: streamline development autonomy policy`).

The verified administrator dashboard now links to General Settings and the Media Library. The singleton stores localized company information and SEO, contact and social links, and selected branding images. Shared settings feed the public homepage header, metadata, and footer. Files are re-encoded to JPEG, PNG, or WebP and stored privately. Data visibility, localized metadata, bounded uploads, retryable deletion, restrictive references, and deletion under simulated filesystem and database failure are covered by regression tests.

The local XAMPP MariaDB 10.11.16 server was started on loopback. The effective development connection and live identity both confirmed `asoudanegar` at `127.0.0.1:3306`. Only `2026_12_03_000000_create_media_table` and `2026_12_03_000001_create_settings_table` were pending. Both additive migrations ran successfully. The development database contains the seeded settings row with ID 1 and no demo media.

The complete guarded MariaDB Pest run passed 91 tests with 1,589 assertions. Vite 8.4.0, changed PHP and JavaScript syntax, and Git whitespace checks passed. Headless Chrome verified 48 views of General Settings, the Media Library, media editing, and public branding in Dari, Pashto, and English at 360, 768, 1024, and 1440 pixels. It verified keyboard tabs and validation feedback, verified admin login and logout, upload, preview, localized metadata, image selection, public rendering, blocked referenced deletion, and HTTP 419 for an authenticated mutation lacking both a verified origin and a CSRF token. The loopback fixture server was stopped and synthetic data removed.

Phase 05 is accepted for local development. Production verification remains subject to the release checklist, including public document-root exposure checks and database and mail configuration. Native-speaker review of the new operational translations remains open.

## Phase 06 frontend design foundation

The owner accepted Phase 05 and approved Phase 06. The company homepage now uses the shared public Blade shell, its own CSS-only Vite entry, local font and image assets, and an introductory photograph from the approved reference. The page presents the company's three established activities. Localized company information, contact details, visual preset, favicon, and logo use the existing settings record. Selected branding images are served through the existing controlled media route.

The guarded MariaDB suite passed 100 tests and 1,680 assertions. Vite 8.4.0 built both existing Breeze entries and the public CSS. PHP and JavaScript syntax checks and Git whitespace checks passed. Loopback Chrome verified 12 homepage views across Dari, Pashto, and English at 360, 768, 1024, and 1440px. Checks covered language direction, keyboard skip navigation and visible focus, reduced motion, heading order, horizontal overflow, local asset delivery, and browser errors. The browser reported the expected bundled fonts for the Latin and Arabic-script glyph samples, including Pashto-specific letters. The lowest of the four measured text-to-background contrasts was 5.35:1. Screenshots and local browser evidence are under `storage/framework/testing/phase06/`. The loopback server was stopped after verification.

Phase 06 is ready for owner acceptance. Begin Phase 07 after owner approval. Production release gates and native-speaker translation review remain open.

## Phase 07 dynamic header and navigation

The owner accepted Phase 06 and approved Phase 07 for local development. The existing Arefin sidebar now includes Navigation Menus. Verified administrators can create and disable the header menu and manage its two-level hierarchy, required Dari, Pashto and English labels, display order, link targets and featured link. The public header uses one resolved list for desktop and mobile, with settings-backed branding and contact availability. A header without a configured menu uses localized defaults. An inactive or empty configured menu hides its links.

## Menu item list layout refinement — 2026-12-11

The menu edit page keeps the existing menu form and item editor. Item rows now use consistent order, label, active-state and featured-link columns, with the featured badge space reserved when absent. Link styling and nested-item indentation are scoped to the menu list, and narrow layouts move the state badges below the label. Browser visual verification was unavailable because the local Computer Use native pipe could not connect after its retry; no automated tests were run.

Menu rows now also provide accessible inline SVG actions: preview the resolved destination in a new tab when it is publicly available, edit the item, or open a CSRF-protected delete confirmation. Parent items with children show deletion as unavailable. The existing parent selector now explicitly explains how to save a link as a submenu; parent options and same-menu/two-level validation remain in place. PHP syntax checks for the controller and locale files and `git diff --check` passed. Browser visual verification and automated tests were not run.

The additive `2026_12_03_000002_create_menus_table` and `2026_12_03_000003_create_menu_items_table` migrations ran on local MariaDB 10.11.16, which reported `asoudanegar` at `127.0.0.1:3306`. The resulting navigation tables were empty. Existing settings and media row counts were preserved. The guarded Pest suite passed 117 tests with 1,805 assertions. Vite 8.4.0, PHP and JavaScript syntax checks, and Git whitespace checks passed.

Loopback Chrome verified the public header, admin hierarchy and item editor in Dari, Pashto and English at 360, 768, 1024 and 1440 pixels (36 view checks). Verification covered keyboard activation, visible focus, Escape and focus return, localized URLs and direction, active states, desktop and mobile disclosures, language switching, administrator login, menu and item creation, reordering and leaf deletion. A raw authenticated mutation without a token or trusted origin returned HTTP 419. No browser console, failed resource or horizontal overflow errors were reported in the final matrix. Browser evidence is in `storage/framework/testing/phase07/`. The loopback server was stopped and the synthetic menu and administrator removed from the dedicated testing schema.

Phase 07 is ready for owner acceptance for local development. Phase 08 can begin after explicit owner approval. Production release checks and native-speaker translation review remain open.

## Phase 08 hero and slider

Phase 07 was accepted at `a639bb9`. Phase 08 adds localized drafts and published slides, display order, desktop and mobile media selection with previews, two CTA placements, alignment and overlay controls, and playback settings in the existing verified administrator dashboard. The homepage displays published slides and retains the approved settings-backed introduction when no slide can be displayed. Existing licensed imagery was reused for synthetic browser fixtures. The fallback header Home label now renders in all three languages.

Both additive migrations ran on the verified local MariaDB 10.11.16 instance at `127.0.0.1:3306` in `asoudanegar`. The `hero_slides` table started empty and existing settings, media, navigation, and user row counts were preserved. Playback defaults to off and seven seconds. The private media delivery route requires a published hero reference and the deletion service protects image references in drafts as well as published slides.

The full guarded Pest suite passed 131 tests and 1,962 assertions. Two independent MariaDB connections competed for the final publication slot. One published and the other received the publication limit validation error. The database also rejected a duplicate slot and a slot outside the allowed range. Vite 8.4.0, PHP and JavaScript syntax, and Git whitespace checks passed.

Loopback Chrome passed 36 views of the public hero, slide list, and editor in Dari, Pashto, and English at 360, 768, 1024, and 1440 pixels. Checks covered keyboard focus and navigation, previous and next controls, indicators, autoplay, pause and resume, reduced motion, correct mobile and desktop image selection, eager first-image loading, deferred later images, stable slide height, draft media exclusion, administrator editing and reordering, and CSRF rejection. The minimum computed white-text contrast over a white source image with the lowest permitted overlay was 5.18:1. The final browser run reported no failed requests, console errors, or horizontal overflow. Screenshots and evidence are in `storage/framework/testing/phase08/`. Synthetic user, slide, and media records were removed and playback defaults restored on the dedicated testing schema.

Phase 08 is ready for local owner acceptance. Phase 09 awaits separate owner approval. Production release checks and native-speaker translation review remain open.

## Phase 09 About Company

The owner accepted Phase 08 at `b3fed34` and approved Phase 09 for local development. The About Company editor in the verified administrator dashboard manages one company profile in Dari, Pashto and English. It supports incomplete drafts, publication and visibility controls, primary and secondary image selection, and a private preview of the saved profile. The public homepage and localized About page share the published profile. The optional homepage CTA and the supported menu destination point to the localized page. Empty optional content is omitted.

The additive `2026_12_04_000000_create_about_companies_table` migration ran on verified local MariaDB 10.11.16 at `127.0.0.1:3306` in `asoudanegar`. Existing settings, media, navigation, hero and user row counts were preserved. The new singleton starts as an empty draft. Add owner-approved content and publish it in the admin editor to make it public. Both media references protect files from deletion in drafts and published profiles. Public About media delivery requires a visible published reference.

The guarded MariaDB Pest suite passed 137 tests with 2,060 assertions. Vite 8.4.0, syntax checks and Git whitespace validation passed. Loopback Chrome verified the editor, homepage section and public About page in all three languages at 360, 768, 1024 and 1440 pixels (36 view checks). It verified localized links, Noto font delivery, keyboard tab navigation and focus, RTL and LTR layouts, image loading, private preview, draft and hidden media denial, and CSRF rejection. No console errors, unexpected failed requests or horizontal overflow were reported. Screenshots and browser evidence are in `storage/framework/testing/phase09/`. The loopback server was stopped and the synthetic About data, media and administrator were cleaned up on the dedicated test schema.

Phase 09 is ready for local owner acceptance. Phase 10 can begin after explicit owner approval. Production release checks and native-speaker translation review remain open.

## Phase 10 Business Areas

The owner accepted Phase 09 for local development and approved Phase 10. The verified administrator controls business area drafts, publication, primary and secondary media, display order, homepage visibility, and localized section copy. The public homepage, listing and detail pages render published content. Localized slugs drive detail links and language alternates. Media references are protected even on drafts, and draft references do not authorize public delivery.

The reviewed additive migration ran on verified local MariaDB 10.11.16, schema asoudanegar, port 3306. The first attempt hit the settings row-size limit. Using TEXT for the six localized settings fields allowed the migration to resume without destructive changes. Existing table row counts were preserved and no business areas were seeded. The normal guarded Pest refresh verified the migration from scratch on asoudanegar_testing.

The complete Pest suite passed 142 tests and 2,120 assertions. Vite 8.4.0, PHP syntax and Git whitespace checks passed. Loopback Chrome passed 60 view checks across the admin listing and editor, homepage, public listing and detail in Dari, Pashto and English at 360, 768, 1024 and 1440 pixels. Checks covered direction, horizontal overflow, image loading, keyboard tab focus and localized canonical and alternate URLs. No console errors or unexpected failed requests were recorded. Representative screenshots and evidence are in storage/framework/testing/phase10/. The loopback server was stopped and the synthetic fixtures were cleaned up.

Phase 10 is ready for local owner acceptance. Phase 11 requires owner approval. Native-speaker translation review and production release checks remain open.

## Phase 11 Services

The owner accepted Phase 10 at `252dbf0` and authorized Phase 11 for local development. Verified administrators manage services in Arefin, including drafts, private previews, translated section copy and service content, media, ordering and homepage visibility. Published services appear in a card grid and localized listing and detail pages. The public navigation can link to the listing, and the language switcher and SEO links use each service's localized slugs. The optional localized contact button links to the existing contact section when contact details are available.

Publication requires all three translations, distinct slugs within each language and an available image. The media library protects referenced images from deletion even for drafts. Public service image delivery requires a published service reference. The service migration adds TEXT summaries, descriptions and section copy. It ran from scratch during the guarded `asoudanegar_testing` refresh and was applied to verified local MariaDB 10.11.16 on `asoudanegar`. Existing record counts were preserved. The migration seeds no service content.

The complete Pest suite passed 149 tests and 2,196 assertions. Vite 8.4.0, PHP syntax checks and Git whitespace validation passed. Loopback Chrome checked the homepage, public listing and detail, administrator list and editor in Dari, Pashto and English at 360, 768, 1024 and 1440 pixels. The 60 views passed direction, overflow, image loading, focus and localized SEO checks with no unexpected request or console errors. The private draft preview rendered, while the draft page and draft-only image returned 404 on public routes. Browser evidence is in `storage/framework/testing/phase11/`. The loopback server stopped and synthetic fixtures were removed.

Phase 11 is ready for local owner acceptance. Approved company service copy and imagery, native-speaker translation review and production release checks remain open. Phase 12 requires separate owner approval.

## Phase 12 Product Catalog

The owner accepted Phase 11 at `3ef81f1` and approved Phase 12 for local development. Verified administrators manage products and categories in the existing dashboard. Product drafts can be incomplete and have a private preview. Publishing requires all three content translations, a published category and available primary media. Specifications are optional and display when provided in the active language. The gallery accepts up to 12 additional images from the media library.

Published products appear only while their category is published. The homepage shows up to six eligible products, with featured products first and display order within each group. The public catalog supports localized name search, category filters and pagination. Detail and category links use translated slugs in the language selector, canonical and alternate URLs. Category deletion is restricted while any product references it. Restrictive foreign keys and library checks protect category, primary and gallery media used by drafts and published records. Catalog image delivery rechecks publication.

The additive catalog migration ran on a fresh guarded `asoudanegar_testing` schema and on verified local MariaDB 10.11.16, schema `asoudanegar`, port 3306. Existing table row counts were preserved. The migration seeds no catalog content.

The full Pest suite passed 155 tests and 2,311 assertions. Vite 8.4.0, PHP syntax and Git whitespace checks passed. Loopback Chrome checked 96 views in Dari, Pashto and English at 360, 768, 1024 and 1440 pixels. Checks covered admin listings and editors, the homepage, catalog, category filter and detail views, including direction, overflow, image loading, editor keyboard tabs and localized detail metadata. Private preview loaded and public draft requests returned 404. The browser recorded no unexpected console or request errors. Evidence is under `storage/framework/testing/phase12/`. The loopback server was stopped and synthetic fixtures were removed.

Phase 12 is ready for local owner acceptance. Approved product data and photography, native-speaker translation review and production release checks remain open. Phase 13 requires separate owner approval.

## Phase 13 Quality and Commitments

The owner accepted Phase 12 at `39ad6a6` and authorized Phase 13 for local development. Verified administrators can manage section visibility and localized headings and introductions in Arefin. Quality items support ordering, optional library images, incomplete drafts, complete translations on publication, and private previews. The public reference specifies the localized homepage section `#quality`. The public section and its navigation link appear when the section is visible and contains published items.

Certificates require a recorded evidence reference and explicit owner approval before publication. The evidence reference is private. Any public certificate image must be selected from the existing media library for public display. Restrictive foreign keys and media library checks protect draft and published references. Public image delivery rechecks section visibility and item publication, and public text is escaped. No corporate commitments, credentials or claims were seeded.

The additive migration ran during the guarded fresh refresh of `asoudanegar_testing` and on verified local MariaDB 10.11.16, schema `asoudanegar`, port 3306. The initial development attempt reached MariaDB's maximum settings row size. The migration resumed using TEXT for localized section columns and widened the partial heading column. Existing table row counts were preserved and the recorded migration status was verified.

Pest passed 160 tests and 2,377 assertions. Vite 8.4.0, PHP syntax and Git whitespace checks passed. Loopback Chrome checked 48 views in Dari, Pashto and English at widths of 360, 768, 1024 and 1440 pixels. The homepage, administrator list, editor and draft preview passed direction, horizontal overflow, image delivery and keyboard tab checks where applicable. The draft image returned 404 publicly and the private preview required sign-in. No unexpected browser request or console errors were recorded. Evidence is under `storage/framework/testing/phase13/`. The loopback listeners stopped and synthetic fixtures were removed.

Phase 13 is ready for local owner acceptance. Approved company copy and imagery, verification and approval of any credentials chosen for display, native-speaker translation review and production release checks remain open.

## Phase 14 Contact and Inquiries

The owner accepted Phase 13 at 311895b and authorized Phase 14 for local development. The homepage and locale-prefixed contact page share a form and use the existing company address, telephone, WhatsApp, email and social settings. General Settings has the localized contact headings, introduction and optional hours. A map link appears after a verified administrator confirms the location on a supported HTTPS map provider. Replacing a verified link requires fresh confirmation.

Arefin includes a private inbox with search by name, email or subject, pagination, details, explicit read and unread actions, and confirmed deletion. The guest form has CSRF protection, rate limiting, a honeypot, bounded validation and attachment rejection. Inquiry text is escaped, and the inbox sets private, no-store cache headers. Optional notification uses the existing Laravel mailer and configured company address. It sends a generic inbox link after persistence, and delivery failure is logged without message details.

The additive migration ran on verified local MariaDB 10.11.16 at 127.0.0.1:3306, schema asoudanegar. Existing table row counts were preserved. The same migration was exercised by the guarded fresh-schema refresh of asoudanegar_testing. The migration seeds no inquiries or company contact details.

The complete Pest suite passed 170 tests and 2,533 assertions, including validation, spam protection, localized content, access controls and simulated mail failure. Vite 8.4.0, PHP syntax and Git whitespace checks passed. Loopback Chrome checked 60 views across Dari, Pashto and English at 360, 768, 1024 and 1440 pixels. It covered the homepage, contact page, contact settings, inbox and inquiry details. Checks covered document direction, keyboard traversal, horizontal overflow, submission, guest access denial, HTTP 419 on a request without a token, read status, deletion and search. No unexpected browser errors or failed requests were recorded. Browser evidence is under storage/framework/testing/phase14/. The loopback web server was stopped and the synthetic inquiries and administrator were removed.

Phase 14 is ready for local owner acceptance. Approved business hours or a verified map link can be entered by the owner when available. Native-speaker copy review, live delivery and production release checks remain open. Phase 15 requires owner approval.

## Phase 15 — Dynamic footer

General Settings now includes a Footer tab for localized headings, copyright and column visibility. The existing navigation interface accepts one Footer menu with ordered, localized quick links. The shared public footer uses the approved navy treatment and existing branding, company introduction, contacts and social links. Published business areas and services link to their localized detail pages in CMS order. Empty columns, inactive or unresolved menu items, drafts and malformed destinations are omitted. The contact call to action uses the existing localized contact page.

The additive `2026_12_05_000001_add_footer_settings` migration extends the singleton settings row with optional text and default-enabled column flags. MariaDB’s row-size limit required `TEXT` for the localized values. Form validation still limits them to 160 characters. The migration passed in the isolated testing schema and was applied to the verified local `asoudanegar` schema with existing row counts preserved. Existing settings, media delivery and administrator authorization cover the feature.

Verification passed on the guarded MariaDB profile with PHP 8.5.12. The focused footer suite passed 4 tests with 77 assertions. The full Pest suite passed 174 tests with 2,615 assertions. Vite 8.4.0, PHP syntax checks and Git whitespace validation passed. The existing homepage and pagination regression tests now distinguish primary content from the shared footer.

Loopback Chrome passed 12 responsive footer checks across Dari, Pashto and English at 360, 768, 1024 and 1440 pixels. It also checked six localized detail destinations and three all-columns-hidden states. The checks covered layout direction, no horizontal overflow, link names and targets, keyboard focus, visibility, and browser console and request errors. The minimum measured footer text contrast was 10.21:1. Screenshots and results are under `storage/framework/testing/phase15/`. The loopback processes stopped and the guarded test fixtures were removed.

Phase 15 is ready for local owner acceptance. Publishing final footer links and localized business copy is editorial work. Production deployment and native-speaker copy review have not been verified.

## Localized company logo integration

The public header, mobile navigation and footer, Breeze guest layout, and Arefin sidebar use the logo for the active language. The bundled transparent PNGs are 840 × 284 pixels and 140,909 bytes for English, and 840 × 258 pixels and 142,166 bytes for Dari and Pashto. The original files remain in the owner's assets folder. The supplied navy artwork uses a white backing on dark surfaces until a compatible variant is selected.

General Settings uses the existing media picker for the English and shared Dari/Pashto logos and optional dark variants. Each standard logo falls back to the existing selected default and then the bundled image for its language. Only selected, available media are served by the localized branding endpoint. The additive migration ran on verified local MariaDB and preserved existing row counts.

The guarded Pest suite passed 175 tests and 2,660 assertions. Vite 8.4.0, PHP syntax and Git whitespace checks passed. Loopback Chrome passed 66 checks in all three languages at 360, 768, 1024 and 1440 pixels. It checked image selection, size and aspect ratio, sticky behavior, mobile navigation, footer, login and sidebar, with no horizontal overflow or unexpected browser errors. Screenshots and results are under `storage/framework/testing/logo/`. The loopback listeners stopped and the synthetic administrator and sessions were removed. This work is ready for local acceptance.

## Direct image uploads in admin forms

The owner requested direct uploads in General Settings, Hero, About Company, Business Areas, Services, Product Categories, Products and Quality, including certificates. The shared multipart field supports saved and local previews, replacement, removal and multiple selections for the product gallery. The Media Library remains available for metadata and central management.

The refactor reuses private media storage, raster validation, restrictive references and publication-aware delivery. It preserves existing images, records and publication states. Uploads created during a failed save are rolled back and their files are removed. The refactor required no migration or development database changes.

The guarded MariaDB suite passed 188 tests and 2,972 assertions. The focused run passed 13 tests and 288 assertions, including HTTP rendering of every affected form in Dari, Pashto and English. Vite 8.4.0, PHP and JavaScript syntax, and Git whitespace checks passed. Windows execution policy blocked the loopback browser runner, and automatic review denied the in-memory retry because it would bypass that policy. Live checks at 360, 768, 1024 and 1440 pixels and screenshots remain pending. The local commit is pending completion of browser verification.

Local CLI PHP reports a 40 MiB aggregate POST limit. To support a primary image and 12 gallery images at their individual 5 MiB limits in one request, configure an aggregate limit above 65 MiB plus multipart overhead in the serving environment.

## Hero slide rich-text editor refinement — pending local verification

The slide form now groups display options, desktop/mobile images, translated slide text and link destinations into separate Arefin cards. Translated slide fields use language tabs. The description uses the local Arefin TinyMCE 6.8.3 editor with formatting, alignment, lists, links, images, tables, source view and word count. Selected runtime files and the MIT license are under `public/assets/backend/vendor/tinymce/`; raw template files remain unchanged.

`RichTextSanitizer` allowlists formatting elements and safe URL schemes before storage and public rendering. The three localized slide description columns need widening from `VARCHAR(400)` to `TEXT`; the reversible migration refuses rollback if content exceeds the previous limit. PHP syntax, JavaScript syntax and Git whitespace checks passed. The migration has not been applied: the database inspection showed schemas unrelated to this project, so the effective target needs confirmation. The browser host was unavailable; visual verification remains pending. No tests were run.

## Shared CMS form layout refinement — pending visual verification

The supplied form screenshot is now the shared design reference for CMS entry and edit screens. The main card holds an action title, its sections use simple dividers, labels and controls span the form width, and save actions stay in the card footer. Translated fields use accessible language tabs in the shared `localized-fields` and `localized-content-fields` Blade components. CRUD forms, settings, media editing, menu forms and section configuration use the shared `form-heading` partial and `.admin-form` styling. Module-specific fields, validation and save routes remain in their own Laravel Blade views.

The browser host remains unavailable, so spacing, keyboard flow and RTL/LTR appearance have not been visually verified. No tests were run. The pending Hero description-column migration still requires the project database target to be confirmed before it can be applied.

## Local website design preview content

Added and ran `Database\Seeders\LocalDesignPreviewSeeder` on 2026-12-10. Before writing, it confirmed `APP_ENV=local`, uncached MySQL config, no DB URL override, loopback `127.0.0.1:3306`, live schema `asoudanegar`, and MariaDB 10.11.16. It also requires the existing CMS tables and stops without migrating the schema.

The seeder adds visibly labelled, three-language preview content for the hero, About, activities, services, catalog, quality section, contact/footer headings, SEO text and empty header/footer menus. It uses the existing project industry reference image in private media storage. It creates no users, inquiries, phone numbers, addresses, verified product specifications, partners or certificates. Re-running it uses reserved sample slugs/labels, preserves existing non-empty About/settings text, and does not replace existing menu items or hero slides. The normal `DatabaseSeeder` remains unchanged.

Read-only verification after seeding confirmed one published sample About profile, three sample business areas, one sample service, one sample category and product, one non-certificate quality preview, one preview hero, six header links, three footer links, and an available private preview image in the verified schema. No automated tests or browser review were run for this data-only request. Replace or remove all preview entries before sharing production content; company contact details and real product/quality information still need owner-approved values.

## Shared admin row actions

The owner requested consistent view, edit and delete icons across admin lists. Added a shared accessible row-action partial and applied it to catalog products/categories, slides, business areas, services, quality, media, inquiries and navigation menus. Added protected read-only detail pages for categories, slides and menus, which lacked a show route. Delete icons lead to existing confirmation forms, media remains protected by its reference checks, and a menu with items cannot be deleted. Inquiry content remains read-only and exposes view/delete actions only. PHP syntax checks, route registration and `git diff --check` passed. Automated tests and visual browser checks were not run.

## Public contact bar and menu

The public header has an orange-to-navy contact bar that follows the reading direction. It uses the phone and email from General Settings. When both fields are empty, it links to the localized contact page. The localized logo appears once at the start of the main menu, on the left in English and the right in Dari and Pashto.

Vite, PHP syntax and Git whitespace checks passed. Local HTTP checks confirmed the header markup, contact fallback, locale direction and built CSS for all three languages. The local settings do not contain a phone number or email. The protected test database credential could not be decrypted in this session, so Pest did not run. Headless Chrome failed to start its rendering process and the browser access host was unavailable. The visual checks at 360, 768, 1024 and 1440 pixels and the local commit remain pending.

The language selector now opens from a rectangular control in the top bar and preserves the existing localized destinations. The phone and email each have an icon and a direct link. Vite, JavaScript syntax and Git whitespace checks passed. Local HTTP checks confirmed the dropdown and its three choices in each language. Rendering the top bar with synthetic contact values confirmed both icons and link schemes in all three languages without writing contact settings. The browser access host remains unavailable.

### Header layout refinement — 2026-12-12

The top bar places the phone and email at the start and the CMS featured button and language selector at the end. The main row contains the logo and regular navigation. Both rows follow the locale's reading direction. At narrow widths, the action controls stack when contact links occupy the other column. The unconfigured menu uses the localized Contact button.

Vite, PHP and JavaScript syntax, and Git whitespace checks passed. All three locale URLs returned HTTP 200 with the expected header order. Blade rendering with sample contacts verified the phone, email, featured link and localized language destinations without writing database fixtures. Browser verification at 360, 768, 1024 and 1440 pixels remains blocked by unavailable browser access. The protected test database credential file was unavailable, so the navigation Pest suite could not run. The local commit remains pending verification.

## Homepage About redesign preparation

The new presentation rules are recorded in AGENTS.md and PROJECT_ARCHITECTURE.md. The About editor reuses the shared Blade language tabs and field markup with the existing translated field names and direct image controls. The supplied attachment contains the written specification only. The visual reference, homepage redesign, any schema extension and the required visual comparisons are pending.

The source baseline includes tracked and non-ignored workspace source files. Production PHP stayed at 188 files and 9,366 lines, test PHP at 30 files and 3,087 lines, custom JavaScript at five files and 499 lines, and custom CSS at four files and 1,851 lines. Blade stayed at 132 files and decreased from 3,606 to 3,589 lines. The inventory counted 21 third-party assets and eight generated build files separately. These counts do not measure GitHub language percentages.

The Vite build and Blade compilation passed. The focused About suite stopped all six tests at the dedicated MariaDB guard because the testing password was unavailable. No test assertions or migrations ran. A local commit is pending functional and visual verification.

## Homepage About fields and development database

The owner authorized reviewed additive migrations on the existing development connection without access to the testing schema. The live target was MariaDB 10.11.16 on local port 3306, schema `asoudanegar`. A full SQL backup was encrypted with the current Laravel application encrypter before writing it under `storage/app/private/`. Its file name is `asoudanegar-before-about-20261211-163322-cd4f5b50.sql.enc`. Decryption matched the original dump in memory. Retain the matching application key securely for recovery.

The scoped migration added 30 nullable translated fields, the nullable shared statistic value and overlay destination, and the statistic visibility toggle with a default of off. The sole existing About record retained every original column value including its image references and publication settings. The admin editor groups the translated fields, retains direct image upload, and restricts both CTA destinations to the named About and Contact routes.

PHP syntax, Blade compilation, Vite, route middleware inspection, validation without database fixtures, and HTTP checks for the six public Home and About URLs passed. No database-dependent automated tests were run in this step. The screenshot attachment is still absent. The homepage visual redesign, viewport captures and tab interaction verification are pending.

## Homepage About frontend implementation

The owner approved using the written specification and the existing primary image. The homepage now places the image at the start of the reading direction, with the content alongside it from 768 px upward and below it on mobile. The image uses its existing focal point. The CMS supplies the tab copy, statistic, checklist, CTA and image overlay. Unfilled optional values are omitted. The three panels remain readable when JavaScript is unavailable, and the browser enhancement adds click and arrow-key selection with Home and End support. Vite emits relative font URLs so the existing local fonts load when the application is served below a URL subdirectory.

Chrome checked all three languages at 360, 768, 1024, 1440, 1483 and 1920 px. The 1483 px fixture showed two equal 741.5 px columns, an approximately 845 px section and an 83 px tab bar. The fixture overlay used 68% of the image width. Checks covered layout direction, overlay anchoring, an unbroken image, click and keyboard selection, contrast and horizontal overflow. The final run reported no console or request errors. The renders passed with JavaScript disabled as well. The 360 px mobile and 1483 px desktop screenshots and the browser results are in `storage/framework/testing/about-redesign/`. Optional content was rendered from an in-memory fixture using the current image. The stored About profile was not edited.

Vite, Blade compilation, JavaScript syntax and Git whitespace checks passed. No database-dependent automated tests ran. The comparison used the written specification.

The homepage now leaves 24 to 56 px between the hero or intro and the About section. Chrome measured the spacing in Dari, Pashto and English at 360, 768, 1024 and 1440 px. The image and content kept their expected order without horizontal overflow. The mobile and desktop details are saved as `hero-gap-fa-360.png` and `hero-gap-fa-1440.png` in the About browser evidence folder.

The About section now uses a centered white card on a light gray background. At 1483 px the card is 1320 px wide with equal 660 px columns and heights of 656 px in Dari and Pashto and approximately 685 px in English. Chrome passed 21 responsive and keyboard checks without console or request errors. The new `card-*-360.png` and `card-*-1483.png` captures are in the About browser evidence folder. Vite, Blade compilation and Git whitespace checks passed.

## Homepage activities slideshow

The homepage presents published activities as centered photographic slides with localized captions and rectangular links. The slide track supports native horizontal scrolling and swipe, with previous and next buttons, slide indicators and keyboard navigation. Movement is reduced when the visitor requests it. The existing activity list, published records and media delivery supply the content.

Vite, Blade compilation, JavaScript syntax and Git whitespace checks passed. Local HTTP returned 200 and three slides in Dari, Pashto and English. Headless Chrome could not start its GPU process, so visual verification at 360, 768, 1024 and 1440 px and the commit remain pending.

The carousel now centers the middle published slide on load and hides the scrollbar while preserving native swipe. The caption groups the heading and summary, with a rectangular link beside the copy on desktop and below it on smaller screens. Vite, Blade compilation, JavaScript syntax and Git whitespace checks passed.

From 1024 px, the carousel sizes each card to fit three complete cards across the initial view. The shorter desktop cards place their caption links below the copy.

After reviewing the owner's screenshot, the carousel now shows a compact navy caption only on the active card. It displays up to two lines of summary with a smaller rectangular detail link. Adjacent cards display their photos without overlays. The underlying preview images and CMS content were retained. Vite and Git whitespace checks passed. The browser access host was unavailable for visual checks.

The active caption now sits on a navy gradient that fades into the photo. It has a compact gold detail link, an outlined section link and grouped slide controls. Vite and Git whitespace checks passed.

Captions now appear on every slide. The section link sits beside the heading and wraps on narrow screens. The carousel uses compact chevron controls that follow the reading direction.

The section link is again opposite the heading. Slide controls now display only dots. With more than three activities, autoplay advances every six seconds and pauses while hovered or while the page is hidden. It stops on manual interaction and respects reduced motion. Three or fewer slides use manual navigation. Vite, Blade compilation, JavaScript syntax and Git whitespace checks passed.

The homepage product section now uses a horizontal heading and catalog link, a one, two or four column layout, and compact product cards with uniform image areas and localized category labels. The local homepage repeats the existing labeled sample in four slots for layout preview. Vite, Blade compilation and Git whitespace checks passed. Local HTTP returned four cards in all three locales.

The homepage hero uses a direction-aware navy gradient over the existing CMS photo, compact copy spacing, gold primary and outlined secondary buttons, and centered indicators. The hero rendered over local HTTP in all three locales. Browser access was unavailable for visual verification.

The homepage hero now gives side-aligned slides a split wide-screen composition with a dedicated navy copy area and a larger photograph. On mobile, the photo is placed above the copy. Centered slides retain their full-width photography on larger screens.

The owner requested removal of the split composition. The hero now uses full-bleed photos with larger overlaid headlines, centered bottom indicators, and translucent circular previous/next controls on the image.

The local preview repeats the existing sample hero slide twice so that the carousel controls and slide changes can be previewed with three slides. Production and non-sample hero data are unchanged.

## Public header redesign — 2026-12-12

The navy top bar shows direct contact links opposite the language selector and omits unset contact fields. The white main row holds the logo, centered desktop navigation with a gold active indicator, and the mobile disclosure. The Contact link remains part of the regular menu. The email supplied in the project reference was saved in the previously empty email field of local General Settings. No official phone number was available.

Local HTTP verified the email and menu placement in all three languages. Headless Chrome checked layout, contact placement, the language dropdown and mobile menu keyboard operation at 360, 768, 1024 and 1440 px in Dari, Pashto and English. The browser used an in-memory sample phone number for layout verification. Vite, PHP and JavaScript syntax, and Git whitespace checks passed. The guarded NavigationTest suite passed all 17 tests and 126 assertions.

### Social icons in the public top bar

The language selector is followed by a decorative `|` and the Facebook, Instagram, TikTok and X icons. Icons without destinations are non-interactive. The existing General Settings fields provide destinations for Facebook, Instagram, WhatsApp, LinkedIn and YouTube. TikTok and X are display-only in this refinement. No social URLs were entered. The owner-supplied phone number is configured in local General Settings and appeared beside the email during verification.

Headless Chrome verified icon order and fit at 360, 768, 1024 and 1440 px in Dari, Pashto and English. Vite, PHP syntax and Git whitespace checks passed. The guarded NavigationTest suite passed 18 tests and 129 assertions.

### Compact header that collapses on scroll

The top bar scrolls out of view while the main navigation stays at the top of the viewport. The page content keeps its position, and the top bar reappears when scrolling back. Keyboard focus reveals the top bar while it contains the focused control. The mobile menu opens beneath the visible navigation, and anchor offsets use the main navigation height.

Chrome verified the behavior at 360, 768, 1024 and 1440 px in Dari, Pashto and English. The top bar measured 63 px in the two-row mobile layout and 33 px in the single-row layout. The navigation measured 58 px below 1024 px and 66 px from 1024 px. Vite, JavaScript syntax and Git whitespace checks passed. The guarded NavigationTest suite passed 18 tests and 129 assertions.

### Compact hero with numbered slide controls

The hero replaces the arrows and dots with numbered circles. The buttons form a vertical column at the trailing edge on desktop and a horizontal row below the image on mobile. The stage and headline are smaller. On slide changes, the image is decoded before the switch, then the title, description and buttons enter in sequence. Reduced motion shows the slide without effects. The existing CMS images, text, autoplay setting and focal points remain in use.

Chrome verified the layout, image loading, animation order and numbered keyboard navigation at 360, 768, 1024 and 1440 px in Dari, Pashto and English. At 1440 px the preview stage measured 619 px and the heading 64 px. At 360 px they measured 416 px and 24 px. Reduced motion passed in all locales. Vite, PHP and JavaScript syntax, and Git whitespace checks passed. The guarded hero suites passed 14 tests and 154 assertions.

### Hero preview without the photo overlay

The local development environment suppresses the dark layer for visual comparison. Outside the local environment the slider uses the existing CMS overlay. The original image and overlay settings are retained. Chrome verified the local photo and numbered controls at all four required widths in the three locales. The Dari desktop preview is in `storage/framework/testing/hero-preview/without-overlay-fa-1440.png`. Vite and Git whitespace checks passed. The guarded hero suites passed 14 tests and 154 assertions.

### Homepage updates and standalone contact

The homepage replaces the contact section with a news-style grid inspired by the owner's reference. The cards show up to three recently updated published homepage records from the existing activities, services and products, with their real update dates and detail links. The preview records currently share the same CMS image. The standalone contact page remains the destination for the form, its results and legacy CMS contact anchors.

Vite, PHP syntax and Git whitespace checks passed. The guarded contact, navigation and hero suites passed 42 tests and 405 assertions. Chrome checked the card images, detail links, responsive grid and separate contact form in Dari, Pashto and English at 360, 768, 1024 and 1440 px. The Dari desktop capture is in `storage/framework/testing/home-updates/updates-fa-1440.png`.

### Admin-managed brochure download

The General Settings Branding tab accepts a PDF brochure up to 10 MB, shows the current download, and allows removal. The public header displays a localized download button only when a brochure is configured. Its logical inline-end placement is the left in Dari and Pashto and the right in English. The public endpoint serves a fixed attachment name from private media storage and accepts only UUID-named PDF paths.

The feature adds nullable `settings.brochure_path` through an additive migration. The first `VARCHAR(255)` migration attempt was rejected by MariaDB's settings-row size limit and made no schema change. The reviewed column uses nullable `TEXT`, after which the scoped migration succeeded. The effective connection and live server were verified as `127.0.0.1:3306/asoudanegar`, MariaDB 10.11.16. Before migration, an encrypted full SQL backup was written to `storage/app/private/asoudanegar-before-brochure-20261212-060610-98aac17d.sql.enc` and its decryption round trip was verified. The settings table still has one row, and the new field is nullable TEXT. The previously pending `2026_12_10_000000_change_hero_slide_descriptions_to_text` migration was left untouched.

PHP syntax and `git diff --check` passed. `php artisan route:list --name=brochure`, Blade view caching, and `npm.cmd run build` passed. No automated tests or browser screenshots were run in this change. The button remains hidden until an administrator uploads a brochure; visual placement and a real download still need review after a PDF is added in General Settings.

### Public footer redesign

The shared footer uses a navy and gold layout with a separate contact call to action above it. Configured social links appear as named icon buttons below the company introduction. The contact card pairs icons with clickable phone and email links, the address, and the verified map link when provided. It also supports configured business hours and the company website. General Settings controls the content and visibility. The public header and footer share their Blade icon components.

The guarded MariaDB Pest suite passed 190 tests with 3,048 assertions. Vite, PHP syntax and Git whitespace checks passed. Loopback Chrome verified the footer in Dari, Pashto and English at 360, 768, 1024 and 1440 px, including direction, keyboard focus, no horizontal overflow, configured link targets, six localized detail destinations and hidden columns. Sample content was confined to the guarded test schema and cleaned up. Preview images are under `storage/framework/testing/footer-redesign/screenshots/`.

### Footer icon visibility and copyright alignment

The company section displays the same four default social icons as the header. A configured destination makes its icon a link. Icons without destinations remain visible without entering the keyboard tab order. The copyright text is centered, the dashboard shortcut is removed, and the guest login link sits below the copyright.

Guarded MariaDB Pest passed 190 tests with 3,058 assertions. Vite and PHP syntax checks passed. Chrome verified the existing local preview at 360, 768, 1024 and 1440 px in each locale. Screenshots are under `storage/framework/testing/footer-polish/screenshots/`.

### Homepage side margins

The About card, activities track and services grid now align with the shared homepage content container in both reading directions. The desktop activities carousel fits three cards inside that width while preserving native scrolling and keyboard navigation.

Chrome verified matching left and right content margins and no document overflow in Dari, Pashto and English at 360, 768, 1024 and 1440 px. Activity cards centered correctly with Home and End, and all three cards fit the initial desktop view. The focused MariaDB suite passed 43 tests with 1,591 assertions. Vite and Git whitespace checks passed. Screenshots and browser measurements are under `storage/framework/testing/home-margins/`.

### Activity cards at 100% zoom

At widths of 768 and 900 px, the activity carousel showed fragments of neighboring cards and cut off their titles or actions. It now shows one complete card at a time below 1024 px. The desktop carousel keeps three full slots. Native scrolling, dot buttons and Home/End navigation remain available.

Chrome checked 31 homepage views at 100% zoom across the two local entry points. Once the carousel settled, no cards or page content extended past their visible edges. An earlier run saw intermittent image HTTP 500 responses on the Apache subdirectory URL. Direct image requests and the final browser run completed without errors. The focused MariaDB suite passed 43 tests with 1,591 assertions and Vite built successfully. Evidence is under `storage/framework/testing/home-viewport/`.

### Homepage clipping at normal browser zoom

The owner's latest viewport screenshot shows the header, hero copy and logo clipped along the right edge. The shared container now uses explicit `calc(100% - 2 * gutter)` width with a maximum width, and header items and hero copy have bounded minimum sizing. This replaces the calculated `min()` expression that did not match the reported viewport behavior.

Vite built successfully. An extension-free Edge run measured the homepage at 100% and corresponding 70% zoom viewport dimensions, with no document overflow and centered header and hero containers. The owner screenshot's exact Windows browser state was unavailable for direct inspection, so local acceptance against that window remains pending.

### Hero photo direction by locale

The homepage hero shows the original photo orientation in Dari and Pashto. English mirrors the displayed photo horizontally. The CSS rule applies to responsive images, including pictures loaded during a slide change.

Vite built successfully. Edge verified the image orientation on all three preview slides in Dari, Pashto and English at 360, 768, 1024 and 1440 px. Verification for the correction used the public preview without database fixtures.

### Pre-footer email follow-up form

The pre-footer form lets guests request follow-up with a single email address. Submissions use the existing verified-administrator inquiry inbox and optional company notification. The request is stored unread with a localized follow-up subject. The form uses the same throttling and validation protections as the contact page. No schema changes were required.

Edge checked the form in Dari, Pashto and English at 360, 768, 1024 and 1440 px, including keyboard access and server-side validation feedback. A request without a valid origin or token returned HTTP 419. The guarded MariaDB suite passed 192 tests with 3,088 assertions. Vite and PHP syntax checks passed. Browser captures are under `storage/framework/testing/footer-contact/`.

### Editable pre-footer form heading

General Settings → Footer now includes the email form heading in the Dari, Pashto and English tabs. Each language can be saved or reset independently. An empty field renders the current translation from the site.

The scoped migration added three nullable `TEXT` columns on verified local MariaDB and preserved the original settings row. Its encrypted database backup was round-trip verified under `storage/app/private/`. The unrelated pending hero migration remained pending. The guarded MariaDB suite passed 193 tests with 3,106 assertions, including the admin form, length validation, save, locale fallback and escaping. Edge verified default and long headings at 360, 768, 1024 and 1440 px in all three public locales. Vite and PHP syntax checks passed.

### Dedicated email form management

The Email follow-up form item in the administrator sidebar opens a single page for the heading, description and button label in all three languages. Existing saved headings are used. Blank fields display the localized defaults. The same page lists email-only inquiries with receipt date and read status, with links to the existing inquiry detail. The email-only form has always saved an empty sender name, while the full contact form requires a name. This allows the existing email records to appear without changing any inquiry data.

The scoped migration added six nullable `TEXT` fields to local MariaDB after an encrypted, round-trip-verified backup. The existing settings and inquiry count were verified afterward. The guarded suite passed 193 tests with 3,133 assertions. Edge checked the public form and a rendered administrator screen with synthetic data in Dari, Pashto and English at 360, 768, 1024 and 1440 px. Vite, PHP syntax and route checks passed.

## Shared cover photo for inner pages

The owner requested one cover photo across the inner public pages. It appears below the site header on About, Contact, the business area, service and product listings, and their detail pages. The shared layout uses the licensed local industry photograph by default. General Settings → Branding accepts a replacement through the shared direct upload field. Removing that replacement restores the default. The cover uses the selected media's focal point.

The scoped MariaDB migration added one nullable foreign key with restricted deletion. An encrypted backup was round-trip verified before applying the migration. The original settings and inquiries matched the backup afterward. The guarded test suite passed 195 tests with 3,230 assertions. The service pagination test now checks the listing without relying on the capped footer links. Edge verified the nine public page types in all three languages at 360, 768, 1024 and 1440 px. Vite, Blade compilation, PHP syntax and Git whitespace checks passed. Contact screenshots are under `storage/framework/testing/page-cover/`.

### Breadcrumbs for inner pages

The owner requested a Home link followed by the current page under the shared cover. Added a localized breadcrumb to the shared layout and removed the visible duplicate page titles from the About, Contact, activity, service and product pages and their details. The page heading stays available to assistive technology. The homepage has no breadcrumb and retains its existing hero heading.

### Pre-footer email form layout

The public card uses a compact two-column desktop layout with a small envelope icon, balanced headline wrapping, a pale branded surface and a divider between the copy and form. The input and button share a frame on wider screens and stack on phones. Focus, error and confirmation states have distinct visual treatments.

Edge checked all three locales at 360, 768, 1024 and 1440 px, including the longest permitted copy, keyboard focus and server-side validation feedback. The focused MariaDB suite passed 18 tests with 315 assertions. Vite and Git whitespace checks passed. Screenshots are under `storage/framework/testing/footer-polished-form/`.

### Footer business link limit

The footer's business and services column displays up to four published links total, ordered by the existing CMS ordering. Drafts and entries without a localized destination remain excluded. The guarded footer suite passed five tests with 150 assertions, including a case with six published destinations.

### Remove footer contact card

The public footer no longer displays its contact card. The company and navigation columns, separate pre-footer email form, header contact links and standalone Contact page remain. Footer regression checks passed in all three locales with 18 Contact and Footer tests and 294 assertions.

## Two product design samples

Added three clearly identified fictional products to the existing local preview seeder and local preview catalog. Their Dari, Pashto and English sample copy makes no composition, dosage, manufacturer or product claims. The supplied vial, mixed-medicine, and pharmacy photos are stored through `MediaService` in the private media library with sample alt text. The idempotent seeder completed against the guard-verified local preview database. HTTP checks returned the product detail pages and their private image routes in all three locales.

## Standalone About page redesign — 2026-12-16

Completed the independent About page using the existing public layout, header, footer, page-cover, breadcrumbs, localized page metadata and protected Media Library delivery. The About-only sections are in `resources/views/frontend/about/sections/`; the admin editor reuses the protected backend layout, shared localized fields and direct image upload, with its section partials under `resources/views/backend/about/sections/`. Admin editing remains on the existing `backend.about.*` routes. `HomeController` supplies localized published content, and `AboutImageController` rechecks publication, visibility and section readiness before delivering About images.

The single `AboutCompany` record reuses existing introduction, description, principles, primary/secondary images and CTA fields. Two additive migrations add localized banner/principle/Why/collaboration/SEO fields and image alt text, JSON Why/statistics repeaters, visibility switches, allowlisted icons and destinations, and restrictive banner/collaboration image references. Uploads continue through the private Media Library and shared direct upload field. No fabricated metrics or company claims were added; empty optional Why, statistics and collaboration sections stay hidden.

Before migration, the effective connection was confirmed as local MariaDB 10.11.16 with schema `asoudanegar`; encrypted local backups were verified. Both migrations were applied and the existing About record was checked unchanged. No migration was applied to `asoudanegar_testing`. The focused feature suite was attempted, but its guard stopped before database access because the dedicated test password was unavailable; no database-backed tests ran.

PHP syntax checks, `node --check`, About route listing, Blade view cache/clear, `git diff --check`, and `npm.cmd run build` passed. The Vite build retains one pre-existing warning that `/A-Iranian-Sans/Iranian Sans.ttf` cannot be resolved at build time; its local runtime URL returned HTTP 200 and the Dari/Pashto glyphs rendered. Loopback `http://127.0.0.1:8010/{fa,ps,en}/about` returned HTTP 200. Chrome inspected all three locales at 360, 390, 768, 1024, 1440, 1483 and 1920 CSS pixels. DOM measurements confirmed no document horizontal overflow, loaded cover images, RTL/LTR direction, 200px mobile, 250px tablet and 300px desktop banner heights, 28–32px mobile, 36px tablet and 44–48px desktop titles, a 14px title-group-to-breadcrumb gap, and a transparent, borderless, statically placed About breadcrumb. Full-page screenshots and dedicated banner screenshots are saved under `storage/framework/testing/about-page/` using `{fa,ps,en}-{desktop,mobile}-{full,banner}.png`. The stored copy is explicitly labelled as local design-preview content, so optional sections needing unapproved content stay hidden. The administrator page source, shared upload field, and `auth`, `can:access-admin`, and `verified` middleware were inspected; a live administrator screenshot was unavailable without an authenticated admin session. The focused feature suite was attempted but the database guard stopped it before connection because the dedicated test password was unavailable, so content and visibility tests remain unexecuted.

The owner’s follow-up visual review rejected the initial banner sizing. The shared page-cover remains the only banner partial. About now groups its title and shared breadcrumb in that banner, removes the breadcrumb box, centers the group vertically, uses a direction-aware navy overlay and keeps the focal-point-aware image. The banner grows with wrapped translated content and leaves non-About page-cover styling unchanged.

Architecture inventory below uses repository `HEAD` as its baseline because the workspace already contained unrelated pending owner changes when this phase began. Current totals include those preserved changes and should not be read as changes caused solely by the About redesign. The final totals and local commit state are recorded in the phase completion report.

## Unified dynamic cover for internal pages — 2026-12-16

The existing shared cover now renders on About, Contact, Business Areas listing/detail, Services listing/detail, Products listing, product-category filters and Product detail. The homepage, downloads, authentication and admin pages are excluded. `HomeController` passes localized titles and optional subtitles, published-record detail titles, module/global cover candidates with focal points, and Home → section → current-page breadcrumbs. Product category filters are represented by the existing query-filtered Products route; no new public page was added. All pages use the same `resources/views/frontend/partials/page-cover.blade.php` and `resources/css/frontend/site.css` styling.

General Settings → Branding now manages module cover photos alongside the existing global cover, using the shared direct-upload component and protected Media Library focal-point editor. Existing About, Business Areas, Services and Contact title/content editors are reused; Products listing title and subtitle fields are added to General Settings → Pages. A new additive migration, `2026_12_16_000200_add_internal_page_cover_settings_to_settings_table.php`, adds Products localized title/subtitle fields, intro visibility flags and four module cover references with restrictive foreign keys. It has not been applied: the local MariaDB connection at `127.0.0.1:3306` was unavailable, so the schema could not be confirmed and no backup was created. The migration is pending the owner starting the local database; no development or test database was altered.

PHP syntax checks passed for changed PHP and translation files. `php artisan route:list`, Blade cache and clear, `npm.cmd run build`, and `git diff --check` passed. Vite emitted the existing warning that `/A-Iranian-Sans/Iranian Sans.ttf` remains a runtime URL. The focused Pest run stopped at the repository guard because its dedicated test password is unavailable; it did not connect to or modify a database. No listener was present on ports 80, 443, 3306, 8000 or 8010, and the loopback HTTP check failed. Browser checks for `fa`, `ps`, and `en`, responsive widths 360–1920px, console/network errors, and representative screenshots remain unverified; no screenshot path is claimed. The migration and secure backup are pending until the local MariaDB service is available. Source checks do not count as visual acceptance.

## Unified internal page covers — finalization checkpoint

The cover migration `2026_12_16_000200_add_internal_page_cover_settings_to_settings_table.php` was applied by its exact path to the verified local MariaDB 10.11.16 schema `asoudanegar` at `127.0.0.1:3306`. Before migration, the full SQL dump was encrypted with the current Laravel encrypter, written to `storage/app/private/asoudanegar-before-internal-covers-20261216-163820-07f2601c.sql.enc`, and decrypted in memory for SHA-256 round-trip verification. The existing settings ID `[1]`, settings count `1`, and media count `17` matched afterward. All 14 expected settings columns exist, and the four new cover foreign keys target `media` with `RESTRICT` deletion. The migration is recorded in batch 20. `asoudanegar_testing` was not migrated. The older unrelated `2026_12_10_000000_change_hero_slide_descriptions_to_text` migration remains pending.

The Vite warning for the owner-provided Iranian Sans font was resolved by bundling a copy from `resources/css/frontend/fonts/Iranian Sans.ttf`; the original file under `public/A-Iranian-Sans/` remains intact. `npm.cmd run build` completed without warnings, emitted `Iranian Sans-B3M2CCJr.ttf`, and a local HTTP request returned the font with status 200. HTTP smoke checks returned 200 for About in `fa`, `ps`, and `en`, and for representative Contact, Business Areas, Services, and Products pages; returned `lang` and `dir` values matched the locale. `php artisan route:list --except-vendor`, Blade cache/clear, PHP lint for the migration, and `git diff --check` passed.

The focused `InternalPageCoverTest` was blocked by the repository test guard at `tests/Support/MariaDbTestDatabase.php:28` because the dedicated test password is unavailable; it stopped before opening either database and ran zero assertions. The browser access host was unavailable during finalization, so responsive visual checks, console inspection, and new screenshots were not completed. No visual acceptance is claimed. The temporary loopback server was stopped after the HTTP checks.

## Hero description schema — consistency check

The previously pending `2026_12_10_000000_change_hero_slide_descriptions_to_text.php` migration was necessary. `HeroSlide::FIELDS` and `SaveHeroSlideRequest` allow up to 5,000 characters per localized description, and the admin form sends descriptions through the localized rich-text field and sanitizer. Before migration, the three live columns in `asoudanegar.hero_slides` were nullable `VARCHAR(400)`, which did not support the accepted input size. The migration widens only these columns to nullable `TEXT` and preserves the `utf8mb4_unicode_ci` collation; it does not rewrite slide content or media references.

On the verified local MariaDB 10.11.16 connection (`127.0.0.1:3306/asoudanegar`), one slide existed with maximum description lengths 48, 60 and 64 characters. Two referenced media rows resolved before the migration. Before applying it, the full database dump was encrypted with the Laravel encrypter and round-trip verified at `storage/app/private/asoudanegar-before-hero-description-20261216-170041-eb2a47ad.sql.enc`. The exact migration was applied by path and recorded in batch 21. Afterward all three columns were nullable `TEXT`; the SHA-256 hashes of the complete hero slide rows, slide-to-media references and referenced media rows matched their pre-migration values. The slide count and resolved media-reference count remained 1 and 2.

`php artisan route:list --except-vendor`, migration status, and PHP lint for the migration, model, request and controller passed. Loopback HTTP returned 200 for the Dari and English homepages. Guest requests to `/admin/slides` and `/admin/slides/create` returned 302 to `/login`, confirming the existing administrator gate; an authenticated admin form was not opened. No Pest tests were run and `asoudanegar_testing` was untouched. The temporary loopback server was stopped after the checks.

## Independent Business Areas listing redesign — 2026-12-16

The independent Business Areas listing now uses the existing public layout, shared header, page-cover, breadcrumb, and footer. Page sections are `resources/views/frontend/pages/business-areas/sections/{introduction,activities,collaboration}.blade.php`; the card partial is `resources/views/frontend/pages/business-areas/partials/activity-card.blade.php`. The published query retains stable ordering and 12-item pagination. No homepage section or individual detail template was changed by this task.

The existing admin editor at `resources/views/backend/business-areas/index.blade.php` manages cover copy, localized listing heading/description, optional introduction and collaboration content, visibility, allowlisted CTA destinations, and direct image upload with shared language tabs. Existing CRUD, publication and ordering remain available. Module cover and SEO configuration continue through General Settings.

Migration `2026_12_16_000300_add_business_areas_listing_presentation_to_settings_table.php` is applied in batch 22 on verified local MariaDB 10.11.16, schema `asoudanegar`. It adds 39 settings fields: 33 localized text columns, two visibility flags, two restrictive image references, and two CTA destination fields. It also widens `address_fa`, `address_ps`, and `address_en` to nullable `TEXT` with unchanged collation and values because the settings row lacked inline room for the new fields. The encrypted pre-migration dump is `storage/app/private/asoudanegar-before-business-areas-listing-20261216-173816-4f9e8375.sql.enc`; decryption succeeded. Its baseline is `storage/app/private/asoudanegar-before-business-areas-listing-20261216-173816-4f9e8375.baseline.json`. Existing settings fields, all Business Areas rows, media rows, and application table counts matched the baseline afterward; only the migration row was added. Both new image references target `media` with `RESTRICT`. `asoudanegar_testing` was untouched.

Loopback HTTP returned 200 for the listing in `fa`, `ps`, and `en`; the Dari response contained one shared-cover H1 and three current published preview cards. The guest admin route redirected to `/login`; no authenticated administrator session was available, so live admin save/persistence was not exercised. A focused `BusinessAreaTest` attempt stopped at the MariaDB test guard because the dedicated test password is unavailable; it ran zero assertions and did not connect to a database. PHP syntax, Blade compilation, route registration, Vite build, local CSS/font delivery, and `git diff --check` were completed. One Dari desktop screenshot is at `storage/framework/testing/business-areas-listing/fa-desktop.png`. Computer Use state capture failed during resumed review, so Pashto/English and mobile screenshots and live visual checks across all six widths remain pending. Do not treat those as visually accepted. All nine current localized Business Area detail links returned HTTP 200 against their saved Dari, Pashto, and English slugs. The new introduction and collaboration sections remain hidden in the current preview until an administrator configures approved content and enables them.

## Dynamic Business Area detail page redesign — 2026-12-17

The existing detail page now composes its shared cover with a localized overview, the existing representative image and optional supporting image, a published-only Business Areas navigation list with the current page marked, and a contact card from configured global phone/email values. The existing Business Areas collaboration section appears only when its current locale is ready. The primary image keeps the stored focal point and localized media alt text, with the area title as a fallback. The homepage and Business Areas listing were not changed by this detail-page work.

The current Business Areas CRUD editor already manages all displayed activity fields, publication and ordering and uses the shared direct-upload component. The existing `business_areas` fields and `settings` collaboration/contact values were reused; no migration, backup, or data write was needed. There is no activity feature list or multi-image gallery in the existing model, so neither was added. No administrator form change was needed.

PHP syntax checks, route listing, Blade compilation, the Vite production build, and `git diff --check` passed. The focused Pest run discovered nine related tests but stopped before database access because the local DPAPI test-password value could not be decrypted and the repository guard therefore rejected the missing test password. No testing or development database was opened or modified. The local process check found no listener on ports 80, 443, 3306, 8000, or 8010. The Computer Use helper's native pipe was unavailable after its documented retry, so HTTP page inspection, console checks, responsive visual checks, and new screenshots remain pending; no visual acceptance is claimed. No task screenshots were created.
## Business Area detail live verification — 2026-12-17

Verified implementation `f754873` on XAMPP Apache at `http://127.0.0.1/asoudanegar/public`. Laravel 13.44.1 was available, and a read-only query confirmed MariaDB 10.11.16 and the active `asoudanegar` schema. The three published activities (manufacturing, import and export) were checked in Dari, Pashto and English at 360, 390, 768, 1024, 1440 and 1920 CSS pixels in Chrome, for 54 detail visits. Each final visit returned HTTP 200 and rendered a single H1, the shared cover with breadcrumb, and both the cover image and the activity image. The sidebar linked to the three published destinations in the current language and marked the matching page. It stacked after the main content at 360–768 px and appeared on the left in RTL and on the right in LTR at 1024–1920 px. Measurements found no document horizontal overflow or clipped detail text. Browser font inspection confirmed Iranian Sans, the Noto Sans Arabic fallback for Pashto glyphs, and Noto Sans for English.

All six final homepage and listing checks returned HTTP 200 with the expected hero or three listing cards. Review of the implementation diff found no changes to their page templates or specific CSS. The current published records have no secondary image and the Business Areas collaboration section is disabled. Their absence was confirmed in the browser, and their enabled states were not exercised because doing so on this site would require editing saved content or settings.

Intermittent HTTP 500 responses appeared during the first browser pass on public pages and image routes, and the expanded run retried two failed requests for the shared footer logo. The 60 final measured visits had no console errors, though a shared footer image also failed during a screenshot capture. This is a local runtime reliability limitation with no confirmed cause; no defect specific to the detail implementation was identified. Full-page manufacturing captures for `fa`, `ps` and `en` at 390 and 1440 px, with browser observations and retries, are under `storage/framework/testing/business-area-detail/`. No application source, database content or configuration changed in this verification.

## P0 application runtime stability — 2026-12-17

Local logs showed intermittent `MissingAppKeyException` and header-already-sent failures in Apache worker threads, plus two Laravel errors falling back to the default database name `laravel`. Apache uses the threaded WinNT MPM with XAMPP PHP 8.5.12 ZTS; CLI uses the same PHP build and php.ini. Laravel configuration was uncached, and the application loaded values from the existing environment file. Laravel's default environment repository included `PutenvAdapter`, which the installed PHP dotenv documentation warns is not thread-safe. PHP restores `putenv()` changes at the end of each request. This is the strongly supported cause of the intermittent missing key/database settings under concurrent Apache requests; it was not artificially fault-injected.

`bootstrap/app.php` now disables Laravel's putenv adapter only for `apache2handler`; Dotenv still loads to `$_SERVER` and `$_ENV`. The change does not modify CLI, PHP-FPM, Apache/PHP configuration, `.env`, credentials, session driver, or database data. No test database was used.

After the change, 100 bounded Apache HTTP requests all returned 200: homepage and Business Areas listing in all three locales, all nine published detail URLs, administrator login, and 17 unique relevant image endpoints (header/footer logos, covers, activity images). Ten concurrent requests were capped at four workers. Image responses had image content types, the HTML pages had HTML content types, and two login requests retained the same cookie and CSRF token. No new MissingAppKey, SQLSTATE 1049, header, media, or PHP fatal/warning lines appeared in Apache or Laravel logs. A separate PHP error log did not exist. The configuration-cache experiment passed in an isolated CLI server but did not prove caching was the cause; no config cache remains active.

Production remains **NO-GO** pending verification of its PHP SAPI, environment source, database target, and configuration cache. Follow the deployment procedure in `docs/REPOSITORY_BASELINE.md` before release.

## Service detail redesign — 2026-12-17

Service detail pages reuse the public header, page-cover, breadcrumb, footer and its existing collaboration section. The localized overview, primary image and full description come from the existing Services editor. The detail layout shares its styling with Business Areas, uses a 70/30 grid on desktop and stacks the content before the sidebar on mobile. The sidebar links to published services in the current locale, uses the existing display order and marks the current URL with `aria-current="page"`.

The Services editor continues to control the three translations, slugs, primary image through the shared upload field, publication, display order and optional contact label. The current records have no contact button label. The service schema supports one image. The database schema, CMS records and test database were untouched.

PHP syntax, Blade compilation and the Vite production build passed. Chrome verified all three published service records in Dari, Pashto and English at 390 and 1440 CSS pixels. All 18 visits returned HTTP 200 with loaded cover and service images, the shared breadcrumb, the correct sidebar placement and active link, and no horizontal overflow or clipped detail text. Screenshots are in `storage/framework/testing/service-detail/` as `{fa,ps,en}-{390,1440}.png`.

## Products listing refinement — 2026-12-17

The listing uses the shared cover, heading scale and breadcrumb. The listing-specific styles let category titles use the available cover width and keep the title, breadcrumb and catalog aligned in both directions. Product cards keep their full summaries and original media in consistent 4:3 frames, with the detail buttons aligned within each desktop row.

Array-shaped filters previously caused HTTP 500, and language links discarded the search. The GET form now handles malformed values and trims Unicode whitespace. It filters the published catalog by product names in all three translations and by the selected published category. The language links carry the search, map the category slug and restart on the first page. Canonical and alternate URLs still omit search terms. The clear action links to the unfiltered listing. Unknown scalar category slugs return the localized empty state.

PHP syntax, Blade compilation and the Vite build passed. Chrome recorded 45 successful listing visits across Dari, Pashto and English, including default and combined-filter views at 390 and 1440 CSS pixels. Checks covered responsive alignment, loaded content images, no overflow or clipped detail text, retained values, empty and unmatched searches, invalid categories, clearing filters, language switching and preservation of both filters in the previous-page link. The local catalog has four published products in one category and no excluded products. A populated second page and live draft or cross-category exclusion could not be verified with these records. Pest was not run, and no database writes were made.

Full-page screenshots are under `storage/framework/testing/products-listing/` as `{fa,ps,en}-{390,1440}-{default,combined}.png`.

### Filtered catalog layout follow-up

The listing now keeps its catalog heading and breadcrumb when a category is selected. The filter form sits directly below the cover, followed by the localized result total, the selected category name, and a compact row for the existing category description and thumbnail. The category's browser title and canonical URL still identify the filtered catalog. The query and catalog data were unchanged.

PHP syntax, Blade compilation and the Vite build passed. The local catalog returned HTTP 200 on all 28 Chrome visits. Category-filtered pages were checked at 360, 390, 768, 1024 and 1440 CSS pixels in Dari, Pashto and English, with an extra Dari check at 1920 pixels. Default, combined-search and no-result states were also checked. No text clipping or horizontal overflow was detected. Full-page screenshots are under `storage/framework/testing/products-filter-ui/` as `{fa,ps,en}-{390,1440}-{category,search}.png`.

## Hero text visibility and English image — 2026-12-17

The slide editor has separate visibility controls for the subtitle and description, applied in all three languages. Hidden copy retains its saved translations and can be left blank when publishing. The optional English image uses the shared direct upload and replaces the shared crops at every width in English. The shared English fallback retains the mirrored presentation. The protected admin preview reflects text visibility and labels each uploaded image.

The exact migration was applied to verified local MariaDB 10.11.16 after an encrypted SQL backup at `storage/app/private/asoudanegar-before-hero-presentation-20261217-092119-728ed466.sql.enc` passed a decryption round trip. Existing slide, media and settings rows matched their pre-migration values. Existing slides default to visible text and shared images, and the English image foreign key restricts deletion.

The isolated hero suite passed 16 tests and 206 assertions, including optional English upload, fallback after removal, hidden translated copy, and draft media protection. The full suite passed 202 of 207 tests, with five failures outside the hero suite. Vite, PHP syntax, Blade compilation and Git whitespace checks passed. Edge checked the live homepage and a separately rendered hidden-text variant in Dari, Pashto and English at 360, 768, 1024 and 1440 CSS pixels. The English variant used one unmirrored image at all four widths.

## Public top bar typography — 2026-12-17

The phone, email and language selector label use regular weight and 12 px at wider viewports. The narrow layout uses compact contact text and an 11 px language label. Edge verified live contact links and the language menu in Dari, Pashto and English at 360, 768, 1024 and 1440 CSS pixels. The text and open menu fit the viewport in all 12 checks. Vite and Git whitespace checks passed. The guarded navigation suite passed 18 tests and 129 assertions.

## Afghan Dari interface terminology — 2026-12-17

Standardized 223 existing Dari strings and added 62 previously missing validation and framework messages or field labels in each supported language. Three Blade references now reuse existing translations for the dashboard, media search and public contact address. The [Dari terminology standard](DARI_TERMINOLOGY.md) applies to future interface changes.

The focused pass checked 872 static translation references, catalog keys and placeholders, five representative Dari validation errors, PHP syntax and Blade compilation. No missing static keys remained. A live administrator session could not be checked because browser access was unavailable. The existing TinyMCE toolbar remains in English. The task changed no frontend build inputs and used no database-backed tests.

A read-only check of the local content found terminology for owner review in General Settings (company description, SEO description and contact introduction), About Company (introduction and description), Business Areas 1–3 (summaries and descriptions), Services 1–3 (summaries and descriptions), Products 1–4 (summaries and descriptions, plus names for 2–4), Product Category 1 (description), Hero Slide 1 (description) and Media 16–17 (Alt Text). The check did not read inquiries or change any database records.

## Administrator profile layout — 2026-12-17

Verified administrators now use the shared Arefin dashboard layout at `/profile`. The profile and password forms retain the existing Breeze routes, validation and account safeguards. Ordinary users and unverified administrators continue to use the Breeze profile. The active sidebar item and localized save and validation feedback appear in the administrator view.

Edge signed in with a synthetic administrator on the guarded loopback test schema and verified the page in Dari, Pashto and English at 360, 768, 1024 and 1440 CSS pixels. The fields fit the viewport and the existing password validation appeared beside the current-password field. The test server was stopped and its synthetic account removed.

The guarded account, authentication and locale suites passed 56 tests and 1,859 assertions. The locale check caught missing placeholders in the Dari and Pashto conditional-required message. Both translations now retain the rule placeholders. PHP syntax, Blade compilation, Vite and Git whitespace checks passed.

## Compact internal page covers — 2026-12-17

The shared cover uses minimum heights of 180 px on mobile, 224 px on tablet and 272 px on desktop. Its vertical padding is smaller, and the cover can expand to fit longer titles and subtitles. The CSS change applies to all pages that use the shared cover.

Edge passed 72 checks across About, Contact, Business Areas and Products listings and representative detail pages in Dari, Pashto and English at 360, 768, 1024 and 1440 CSS pixels. The cover images loaded, the title and breadcrumb fit inside the cover, and the pages had no horizontal overflow. Vite and Git whitespace checks passed.

## Quality and commitments forms — 2026-12-17

The quality dashboard separates homepage visibility and translated section text from the list of commitments and certificates. The add and edit form groups the item type, translated title and description, optional image upload, certificate evidence and approval, and publication controls. Certificate fields appear when the certificate type is selected. The request validation labels match the form in all three languages. The existing validation rules, approval safeguards, image upload and database schema were preserved.

The guarded suites passed 27 tests and 1,884 assertions. Edge checked settings, create and edit in Dari, Pashto and English at 360, 768, 1024 and 1440 CSS pixels. A failed certificate publication returned to visible approval and evidence errors. The loopback server and synthetic administrator and draft were cleaned up. PHP and JavaScript syntax, Blade compilation, Vite and Git whitespace checks passed.

## Public content previews — 2026-12-17

The homepage and public listings use shared Blade and CSS for localized previews. Existing summaries take priority, with a plain-text fallback from the full description. Product, service, Business Area and quality homepage descriptions use three lines, and the About introduction uses five. Listing limits are three for products and four for services and Business Areas. Linked card titles use two lines. Read More uses existing localized detail routes, and quality descriptions expand in place through native HTML. Full details, CMS editing and database content were preserved.

Headless Chrome checked 24 homepage and listing combinations across Dari, Pashto and English at 390 and 1440 px. The checks covered wrapping with expanded copies of the existing text in the browser, row and button alignment, overlap, document width, 12 representative detail destinations, catalog search and category filters, and pagination back links retaining the filters. The local homepage did not render any quality items, and the available data did not fill a second page of results. Blade compilation, language-file PHP syntax checks and the Vite build passed. The test schema was not used.

## Homepage typography and buttons — 2026-12-17

Homepage section headings measure 27 px on mobile and 36 px on desktop at the checked widths. Card titles run from 18 to 20 px and retain two visible lines. Existing card summaries retain their three-line limit with more readable spacing. Primary and secondary buttons measure 44 px. Gold Business Area overlay buttons have a 42 px layout height and follow the carousel's existing active-slide emphasis. The pre-footer collaboration heading, description and submit button use the homepage text and button styles on that route.

Chrome passed six homepage checks in Dari, Pashto and English at 390 and 1440 px, including text wrapping, left-to-right and right-to-left direction, button contrast, grid action alignment, keyboard focus, and horizontal overflow. All 33 checked localized detail links returned HTTP 200. Vite passed. Screenshots are saved as `storage/app/homepage-typography/screenshots/homepage-{fa,ps,en}-{390,1440}.png`. The local homepage had no published quality items to display. News cards continue to show their date and title.

## Homepage Activities captions — 2026-12-17

The photo captions use the full card width and stack the title, three-line summary, and gold action. A navy backdrop grows with the caption, and desktop cards use a common height and action baseline. The carousel retains its photos, navigation and localized links. Chrome verified the section in Dari, Pashto, and English at 360, 390, 768, 1024, and 1440 px. Section screenshots are in `storage/app/activities-caption/screenshots/`. Vite passed.

## Public language selector and floating WhatsApp contact — 2026-12-21

All three native language labels are visible in the public header. The existing localized page/record parameters remain in use. The shared public layout renders a bottom-left WhatsApp link only for an enabled, valid-format number. General Settings → Contact provides the existing number and new visibility checkbox. Save the owner-approved international number there and enable the checkbox; replace any temporary number with the official active number before deployment. The existing number is empty, so the floating button remains hidden pending the owner-provided number.

The single additive boolean migration ran against verified local MariaDB 10.11.16, schema `asoudanegar`. Encrypted backup `storage/app/private/asoudanegar-before-whatsapp-20261221-161641.sql.enc` passed a decryption/hash comparison. Existing settings matched their pre-migration hash. The testing database was untouched.

PHP syntax, Blade compilation, Vite and Git whitespace checks passed. Edge checked the Contact page in all three locales at 360, 390, 768, 1024 and 1440 px (15 HTTP 200 responses, all three links visible, one active link, no document horizontal overflow). Thirty localized Business Area, Service and Product detail links returned HTTP 200. Missing and malformed WhatsApp numbers were rejected by the URL method. The button was hidden in the current configuration; enabled-state, number update and authenticated settings save need the owner number. Screenshots and measurements: `storage/framework/testing/language-whatsapp/`.

## Floating WhatsApp refinement — 2026-12-21

The owner entered a valid-format number and the visibility switch was enabled. The floating button now measures 48 px on desktop and 44 px on mobile. The footer social list excludes WhatsApp while the shared floating link remains active. Edge confirmed 15 public Contact views across three locales and five widths, fixed position during scroll, correct dimensions and absence of the footer WhatsApp icon. Captures: `storage/framework/testing/language-whatsapp-compact/`. Blade compilation and Vite passed.

## Mobile topbar single-line layout — 2026-12-21

The mobile topbar keeps the phone, email and all three language links on one row using compact spacing and typography. In the current data all five links fit without clipping at 360 and 390 CSS pixels in Dari, Pashto and English. Edge verified 15 Contact views at 360, 390, 768, 1024 and 1440 px, including the fixed WhatsApp button. Vite and Git whitespace checks passed. Captures: `storage/framework/testing/mobile-topbar-single-row/`.

## Public contact address and topbar social icons — 2026-12-21

The topbar social list excludes WhatsApp. Public contact information and footer use the existing localized company address and location icon in place of office hours. The previously saved hours and administrator fields remain available. The three address values are currently empty; enter approved address translations in General Settings to display the location. No data or schema changes were needed.

PHP lint, Blade compilation and Git whitespace checks passed. Edge checked 15 Contact-page views across three locales and five widths; WhatsApp was absent from topbar and footer social lists and remained fixed while scrolling. The existing address view renders the location icon in each locale with in-memory sample data; no synthetic address was saved. The database-backed suite was not run. Captures: `storage/framework/testing/contact-address-topbar/`.

## Email follow-up typography — 2026-12-21

Reduced the shared pre-footer email form heading and description typography and widened the desktop copy column. Edge verified all three locales at 360, 390, 768, 1024 and 1440 px. The heading fits on one line at every checked width; the description fits on one line at 768 px and above and wraps to two readable lines at 360 and 390 px. The content remains complete and no overflow was measured. Vite and Git whitespace checks passed. Captures: `storage/framework/testing/email-form-typography/`.

## English public default — 2026-12-21

The public root and default alternate-language URL now use English. The existing Dari default for non-localized administrator/authentication routes and the administrator session preference remain in effect through a separate configuration value. The public redirect assertions were updated.

Rebuilt the existing Laravel configuration cache. Live Apache requests to the root redirected to English; explicit Dari, Pashto and English homepages and the Dari login returned HTTP 200. The About page in every locale advertised the English x-default URL. PHP lint and Git whitespace checks passed. The database-backed tests were not run.

## Hero text contrast on bright photos — 2026-12-21

Removed the local-only overlay bypass at the owner’s request. The existing CMS-controlled navy overlay now applies consistently; the current published slide uses 65 percent opacity. The slide image, copy and saved settings were preserved.

Blade compilation, Vite and Git whitespace checks passed. Edge verified the active hero overlay and white heading in all three locales at 360, 390, 768, 1024 and 1440 px. Representative desktop and mobile captures show readable white text against the bright image. Captures: `storage/framework/testing/hero-overlay-restored/`.

## Hero focused gradient — 2026-12-21

The overlay is strongest behind the copy and fades toward the unobstructed image. Start/end gradients follow document direction, centered copy uses a radial gradient, and mobile uses a vertical gradient without blanket image darkening. The CMS opacity remains effective. Edge checked the overlay, white text and absence of image brightness filters in 15 homepage views across three locales and five widths. Vite and Git whitespace checks passed. Captures: `storage/framework/testing/hero-gradient-focused/`.

## Homepage About photo overlay editor — 2026-12-21

The existing About → Company introduction form now displays the seven overlay inputs (heading and link label in three locales, and destination). Existing controller validation and allowlisted About/Contact routes are reused. The update preserves homepage-only values omitted from the standalone editor. The English overlay heading uses smaller responsive typography and additional available photo width. No schema or data changes were required.

PHP lint, Blade compilation, Vite and Git whitespace checks passed. A read-only render confirmed all seven fields and current saved values. Edge verified 15 homepage views across three locales and five widths; the current English heading fits on one line at every checked width. Captures: `storage/framework/testing/about-overlay-editor/`. The database-backed suite was not run because the local configuration is cached and the guarded testing workflow requires uncached testing configuration. An authenticated save was not exercised.

## Hero staged text reveal — 2026-12-23

The public hero reveals the headline by grapheme, then the rich-text description, and finally fades in the CTA buttons. The effect runs on the opening slide and subsequent slide changes, retaining the original text nodes, direction, rich-text markup and slide dimensions. Reduced motion, keyboard Tab and unsupported highlight APIs display the complete content immediately. The single-slide homepage also loads the hero script. No CMS or database changes are required.

Vite and JavaScript syntax checks passed. Edge verified the reveal order, stable slide height and no horizontal overflow in Dari, Pashto and English at 360, 768, 1024 and 1440 pixels. Manual rapid slide changes, keyboard interruption and reduced motion passed. A browser-only single-slide simulation also completed the sequence. Captures and measurements are in `storage/framework/testing/hero-typing/`. The database-backed suite was not run.

### Darker hero copy background

The public gradient adds seven percentage points to the saved overlay opacity behind the hero copy, capped at 90 percent, and fades toward the exposed photo. The original saved slide values are retained. Vite passed. Edge verified all existing slide gradients across the three locales at 360, 768, 1024 and 1440 pixels. Captures are in `storage/framework/testing/hero-gradient-darker/`.
