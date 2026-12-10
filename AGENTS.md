# Asouda Negar — permanent Codex instructions
Read the relevant sections of docs/Asouda_Negar_PRD.md, docs/Asouda_Negar_MVP.md, docs/PROJECT_ARCHITECTURE.md and docs/SESSION_HANDOVER.md before implementation. Work within the owner-approved phase in docs/IMPLEMENTATION_PROMPTS.md.
## Existing project is authoritative
Laravel and Breeze are installed. Inspect relevant dependencies, routes, middleware, models, migrations, views and tests. Preserve installed versions, the auth guard, login, logout, reset and session behavior. Never reinstall Laravel/Breeze or introduce Filament. Reuse the owner-supplied admin layout, sidebar and components. If required source files are missing, report their exact paths and continue independent work. Use the existing dashboard. Public visitors need no account. Verify server-side administrator authorization on protected routes and prevent registration from granting admin access. Obtain explicit approval for material authentication or authorization policy changes.
## Scope and architecture
Corporate informational pharmaceutical manufacturing, import and export website; no shop, checkout, prices, booking, patient/doctor accounts or payment. Use existing Blade and asset stack, named routes, Eloquent relationships, Form Requests for mutations, policies and explicit writable fields. Thin controllers; services only for meaningful shared or transactional logic. Reuse tables where appropriate. Plan schema, indexes, foreign keys, deletion rules and translation strategy before coding. Prefer explicit localized fields or translation tables consistently; choose after inspection. Public queries only published/visible records; drafts never leak through search, sitemap, direct URL or cache. All business content, links, images, order and visibility managed in admin; technical UI strings may stay in locale files. Use allowlisted layout variants, never arbitrary executable code or CSS.
## Design
For public design work, consult docs/reference/Asouda_Negar_Activities_Services.html and the official logo as relevant. Use the actual navy/gold palette, bright neutral surfaces, elegant typography, responsive whitespace and varied editorial compositions. Use RTL for Dari and Pashto and LTR for English. Prefer Noto Sans Arabic and Noto Sans when licensed and available, and verify Pashto glyphs. Preserve logo proportions. Use real licensed local photographs. Identify stock imagery accurately and avoid fabricated metrics, products, partners or credentials. Serve assets locally. Provide accessible keyboard controls, focus, contrast and reduced motion. For UI changes, inspect the browser at 360, 768, 1024 and 1440 pixels in all locales and report any blocked checks.
## Safety boundaries (adapted from CLAUDE.md)
Keep .env, credentials, keys, real uploads, and production logs private. Inspect .env.example when configuration examples are needed. Preserve vendor, node_modules, generated caches and applied migrations. Keep source and data inside authorized project systems. Validate uploads by content, MIME, extension and size. Reject unsafe SVG and executable files, randomize filenames and protect private files. Escape Blade output, sanitize rich text with an allowlist, validate URL schemes and enforce CSRF, throttling and authorization where applicable. Never log secrets or inquiry PII.

## Phase approval and routine work

One owner approval covers the routine work of the selected phase. Inspect only relevant files, use existing evidence, batch related operations and carry the approved phase through implementation, defect fixes, verification and documentation without approval pauses between those steps. Plan schema, routes and security checks as part of the work. A separate planning report is only needed when the owner specifically requests one or needs to decide a material issue.

Routine work includes reading and editing project files, implementing the approved CMS modules and their controllers, models, migrations, routes, requests, services, Blade, CSS and JavaScript, and running Artisan inspections, Pest/PHPUnit, Vite, syntax and security checks. Use the guarded testing database and isolated loopback browser verification as applicable. Fix in-scope findings while preserving existing security policies and coverage. A specifically requested read-only review remains read-only.

Run all required checks, review the final diff, update the module map and handover, and create a local commit after successful verification. Report actual outcomes, failed or blocked checks, commit status, remaining issues and readiness in one concise end-of-phase report. Wait for the owner to approve the next phase before starting it.

## Admin image upload standard

Use the shared direct image upload field in every CMS form with images, including new modules. Submit files with multipart forms and reuse the private Media Library storage, validation, protected previews and reference checks internally. Keep existing images unless an administrator replaces or removes them. Support multiple files for galleries. The Media Library is available for metadata and central management.


## Database workflow

Use MySQL/MariaDB exclusively. The development schema is asoudanegar and the dedicated disposable test schema is asoudanegar_testing. Preserve the test connection, restricted account and fail-closed guards. Run Pest's normal guarded refresh and synthetic browser fixtures only on the verified test schema. Destructive test operations must never touch development or production.

An approved phase permits reviewed, nondestructive development migrations after confirming the effective server and schema, checking for unexpected overrides and reviewing pending migration up methods for data-loss risk. Preserve existing development records and stop if the target, schema state or impact is uncertain.

## Explicit owner approval

Obtain explicit approval for destructive database operations outside the suite's normal guarded test refresh, any potential loss of existing data, new external dependencies, credential or secret changes, changes outside the project workspace, Apache/firewall/operating system configuration, material authentication or authorization policy changes, paid external services, Git push or remote configuration, production deployment, and major scope or architecture changes.

Phase approval does not override sandbox controls, tool approvals or filesystem permissions. Follow enforced approval prompts and never bypass a denied operation.

## Mandatory directory contract
Follow the frontend/backend separation in docs/PROJECT_ARCHITECTURE.md and update docs/MODULE_MAP.md each phase. Existing Breeze files are explicit location exceptions.

## V3 admin template rule
For template work, read docs/ADMIN_TEMPLATE_INTEGRATION.md. Project root C:/xampp/htdocs/asoudanegar/. Use resources/views/admin-panel/ as reference and extract required static assets to public/assets/backend/ and operational Blade views to resources/views/backend/. Preserve the original source and maintain docs/ADMIN_TEMPLATE_MAP.md during template integration.


# Repository-specific V4 overrides (mandatory)
Consult docs/REPOSITORY_BASELINE.md for baseline or environment questions. The raw template path is resources/views/admin-panel/admin_panel_html/. Copy selected assets from its assets/ directory to public/assets/backend/, preserving paths such as webfonts/ and vendor/tinymce/. Exclude raw HTML and nested Git metadata from public. Keep Bootstrap admin and Breeze/Tailwind assets separate. Reuse installed Boost and Pest. The locked test stack requires PHP >=8.4.1. Phases 02 through 04 covered administrator authorization, admin template integration and localization. Follow docs/IMPLEMENTATION_PROMPTS.md for subsequent phases. Require a verified administrator gate before production CMS access. Confirm runtime claims with actual checks. Never run composer setup or read .env. Use this file for project setup policy.
