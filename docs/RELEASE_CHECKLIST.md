# Release checklist

## Phase 04 localization acceptance

- [x] Verify the effective development schema and existing migrations through read-only checks.
- [x] Verify localized assertions, administrator middleware, and actual CSRF rejection.
- [x] Provision the approved local MariaDB schema and test account. Verify identity, grants, collation, and isolation before refresh.
- [x] Run the complete isolated MariaDB Pest suite, Vite build, PHP and JavaScript syntax checks, and Git whitespace check.
- [x] Verify all three languages at 1440, 1024, 768 and 360 pixels on isolated loopback HTTP. Check sidebar controls, script glyphs, overflow, asset requests, console errors, and authentication persistence.
- [x] Obtain separate owner approval for Phase 05.
- [ ] Existing Breeze preserved; admin authorization verified.
- [ ] Owner dashboard integrated; no duplicate layout.
- [ ] All public business fields mapped to CMS.
- [ ] Three locales, RTL/LTR, mobile and keyboard checked.
- [ ] Real licensed photos render; approved content only.
- [ ] Drafts excluded from public routes/search/sitemap/cache.
- [ ] Inquiry persistence, validation, throttling and privacy verified.
- [ ] Uploads and private files protected.
- [ ] Isolated regression tests and build pass.
- [ ] No unresolved critical/high security findings.
- [ ] Backup and restore verified; deployment approved separately.
- [ ] Required static assets extracted; no raw template runtime dependency or demo files exposed.
- [ ] Asset inventory, licenses and browser network checks recorded.
- [ ] Apache document root points to Laravel public/.
- [ ] Raw template archival separately approved if performed.


# Repository-specific V4 overrides (mandatory)
Read docs/REPOSITORY_BASELINE.md before work. Raw template exact path: resources/views/admin-panel/admin_panel_html/. Copy selected assets from its assets/ directory to public/assets/backend/ preserving relative paths (webfonts/, vendor/tinymce/); no raw HTML or nested Git metadata in public. Keep Bootstrap admin and Breeze/Tailwind assets separate. Existing Boost and Pest must be reused, not reinstalled. PHP runtime gate >=8.4.1 for locked test stack. Phase 02 is security/authorization, Phase 03 template integration, Phase 04 localization. Subsequent phases follow updated IMPLEMENTATION_PROMPTS.md. No production CMS access until administrator gate passes. Local snapshot facts are not runtime evidence. Never run composer setup or read .env. Existing CLAUDE.md installation instructions are not authoritative for this project; report conflicts rather than execute them.

## Outstanding operational verification

- [ ] Verify the Laravel public document root and block access to non-public project paths through localhost/asoudanegar.
- [ ] Verify MariaDB listener and firewall scope for both IPv4 and IPv6.
- [ ] Verify the canonical application URL and real delivery of verification and password reset emails.
- [ ] Verify authenticated MariaDB metadata, the restricted test account and schema isolation, and the migration and integration suite.

## Phase 02 closure release gates

Use the existing XAMPP connection for development and an owner-approved dedicated MariaDB schema for automated tests and synthetic browser fixtures. Production engine compatibility is a pre-release gate. Before Apache browser testing, verify the Apache public root and block non-public paths through localhost/asoudanegar. The database listener, real email delivery, canonical application URL and production configuration remain open.

## Phase 05 settings and media acceptance

- [x] Apply the two additive migrations after confirming the live development MariaDB target. Verify the singleton row.
- [x] Verify localized settings, the public header and footer, protected library access, raster upload validation, and referenced media deletion protection.
- [x] Pass complete guarded MariaDB Pest, Vite, PHP and JavaScript syntax, and Git whitespace checks.
- [x] Check Settings, Media Library, image editing, and public branding in Dari, Pashto, and English at 360, 768, 1024, and 1440 pixels on isolated loopback HTTP.
- [x] Obtain separate owner approval for Phase 06.
- [ ] Verify production GD format support, PHP upload limits, the private media disk location, and backup and restore of both the database and media files before deployment.

## Phase 06 frontend design foundation acceptance

- [x] Verify the public Blade shell, allowlisted visual presets, settings-backed media and metadata, and guest access.
- [x] Pass the guarded MariaDB suite, Vite build, PHP and JavaScript syntax checks, and Git whitespace check.
- [x] Verify the public homepage in Chrome at 360, 768, 1024, and 1440px in Dari, Pashto, and English. Check direction, glyphs, horizontal overflow, keyboard focus, reduced motion, contrast, local assets, and console errors.
- [x] Save representative browser evidence and record local font and photo licenses.
- [ ] Obtain owner acceptance and separate approval for Phase 07.

## Phase 07 dynamic header and navigation acceptance

- [x] Apply both additive navigation migrations on the verified local development schema and confirm existing settings and media row counts.
- [x] Verify administrator and email verification restrictions, CSRF, hierarchy, deletion, ordering, localization, safe destinations and fallback navigation.
- [x] Pass the complete guarded MariaDB Pest suite, Vite, PHP and JavaScript syntax checks and Git whitespace checks.
- [x] Verify the public navigation, admin hierarchy and admin item editor in Chrome at 360, 768, 1024 and 1440 pixels in Dari, Pashto and English.
- [ ] Complete native-speaker translation review before production release.
- [ ] Obtain owner acceptance of Phase 07 and separate approval for Phase 08.
