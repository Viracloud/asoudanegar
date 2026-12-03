# Product requirements — Asouda Negar Trading Company
Version 1.0 | Proposed for owner approval
## Purpose and audience
Present the company to distributors, manufacturers, institutional buyers and business partners; facilitate legitimate inquiries. Public visitors browse without login; authorized staff manage content using the owner's existing dashboard and Breeze authentication.
## Required public experience and CMS
| Module | Editable data / behavior |
|---|---|
| Global settings | official logo, favicon, company name, contact, social links, safe brand presets |
| Header | localized labels, nested menu, internal anchors/URLs, order, visibility, CTA, mobile navigation |
| Hero | localized eyebrow/title/body/CTA, desktop/mobile photo, focal point, order, active, safe overlay and timing |
| About | introduction, mission, vision, values, approved history, photos, optional CTA |
| Activities | manufacturing, import, export; localized title, summary, photo, order, status |
| Services | separate partner-facing services; draft until approved; title, summary, icon/photo, order, status |
| Products | categories, name, generic name, strength/form/packaging if verified, manufacturer, photo, description, featured, status; no price |
| Quality | approved commitments, optional verified credentials only |
| Contact | shared settings, localized text, inquiry form and admin inbox |
| Footer | logo, description, column headings, menus, contacts, socials, legal links, copyright, CTA |
| Homepage | section headings, introductions, visibility, order, safe layout presets |
| SEO | localized title/description, OG image, canonical/hreflang, sitemap of published pages |
## Localization
Dari default, Pashto and English. Suggested URL prefixes /fa, /ps, /en; HTML lang fa-AF, ps-AF, en. Confirm route convention against existing project. Preserve equivalent page on language switch; missing required translations block publication. Optional missing fields hide gracefully. All three languages tested, including forms and errors.
## Architecture
Existing Laravel/Breeze, Blade, existing CSS/JS build, MySQL/MariaDB if configured. No mandatory new packages. Raw admin UI supplied in resources/views/admin-panel/. Public and admin route groups; policies, Form Requests, Eloquent, storage and cache invalidation. Define schema and deletion rules during planning; avoid duplicate settings and tables. No public user registration requirement.
## User stories
Visitor: switch language, understand activities vs services, browse products, submit inquiry. Admin: edit and publish each module, upload media, reorder sections, manage menus and contact details, view inquiries. Owner: deploy safely, restore backup, hand over documentation.
## Acceptance
All required sections render from CMS; draft content absent from public routes; changes reflected after publish; authorized staff only; valid inquiries persisted before success; no broken images, overflow, inaccessible controls or fabricated claims; tests and build recorded; deployment/restore documented. No unresolved critical/high security findings. Include optional features only when they are within the approved phase scope.

Architecture and naming must follow docs/PROJECT_ARCHITECTURE.md.

## V3 admin template rule
Read docs/ADMIN_TEMPLATE_INTEGRATION.md. Project root C:/xampp/htdocs/asoudanegar/. Raw source resources/views/admin-panel/ is reference only; extract necessary static assets to public/assets/backend/ and operational Blade views to resources/views/backend/. Keep original unchanged until approved archival. Never use raw template at runtime. Maintain docs/ADMIN_TEMPLATE_MAP.md during approved integration.
