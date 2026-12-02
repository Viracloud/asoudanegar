# Release checklist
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

MariaDB integration verification is deferred until before final production release. Keep the existing XAMPP connection for development and SQLite in-memory for automated development regression. Before browser testing, verify the Apache public root and block non-public paths through localhost/asoudanegar. The database listener, real email delivery, canonical application URL and production configuration remain open.
