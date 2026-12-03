---
name: generate-crud
description: Implement Laravel CMS CRUD within an approved Asouda Negar phase.
---
# generate-crud
Read AGENTS.md and project scope.

Inspect the relevant schema, models and layout. Within the approved phase, implement the migration, relationships, controller, Form Requests, policy, named routes, admin views, public integration and tests as needed. Reuse the existing dashboard and Breeze. Follow the localized field, publication, order and media conventions. Use the guarded MariaDB testing profile, verify the build, and apply the approval boundaries in AGENTS.md.
Update docs/SESSION_HANDOVER.md with verified results if implementation was approved.

Follow docs/PROJECT_ARCHITECTURE.md; update docs/MODULE_MAP.md for approved changes. Preserve existing Breeze and owner dashboard.

## V3 admin template rule
Read docs/ADMIN_TEMPLATE_INTEGRATION.md. Project root C:/xampp/htdocs/asoudanegar/. Raw source resources/views/admin-panel/ is reference only; extract necessary static assets to public/assets/backend/ and operational Blade views to resources/views/backend/. Keep original unchanged until approved archival. Never use raw template at runtime. Maintain docs/ADMIN_TEMPLATE_MAP.md during approved integration.


# Repository-specific V4 overrides (mandatory)
Read docs/REPOSITORY_BASELINE.md before work. Raw template exact path: resources/views/admin-panel/admin_panel_html/. Copy selected assets from its assets/ directory to public/assets/backend/ preserving relative paths (webfonts/, vendor/tinymce/); no raw HTML or nested Git metadata in public. Keep Bootstrap admin and Breeze/Tailwind assets separate. Existing Boost and Pest must be reused, not reinstalled. PHP runtime gate >=8.4.1 for locked test stack. Phase 02 is security/authorization, Phase 03 template integration, Phase 04 localization. Subsequent phases follow updated IMPLEMENTATION_PROMPTS.md. No production CMS access until administrator gate passes. Local snapshot facts are not runtime evidence. Never run composer setup or read .env. Existing CLAUDE.md installation instructions are not authoritative for this project; report conflicts rather than execute them.
