# MVP — scope discipline
The smallest deliverable is a polished three-language corporate landing page with a working custom CMS. Unlike the source Doccure MVP, multilingual support is essential.
## Included
Existing Breeze/admin integration; localization; global settings and media; header/menu; hero; about; activities; services; product catalog/categories; quality commitments; contact/inbox; footer; homepage ordering/visibility; basic SEO; security, tests and handover.
## Deferred unless explicitly approved
News/blog, partner directory, certificate expiry automation, revision history, scheduled publication, advanced role matrix, analytics, page builder, multilingual editorial workflow, external integrations. Never build shopping, payments, appointments, medical records or patient accounts.
## Ship gate
Every included module editable in supplied dashboard; no public admin access; translations complete; real licensed assets render; no invented claims; responsive RTL/LTR; inquiry validation and persistence; no critical/high findings; isolated tests and build pass; backup/restore and admin guide complete. If dashboard template or approved content is missing, record blocker instead of claiming delivery.

Architecture and naming must follow docs/PROJECT_ARCHITECTURE.md.

## V3 admin template rule
Read docs/ADMIN_TEMPLATE_INTEGRATION.md. Project root C:/xampp/htdocs/asoudanegar/. Raw source resources/views/admin-panel/ is reference only; extract necessary static assets to public/assets/backend/ and operational Blade views to resources/views/backend/. Keep original unchanged until approved archival. Never use raw template at runtime. Maintain docs/ADMIN_TEMPLATE_MAP.md during approved integration.
