# Module map

Populate from inspected repository, not assumptions.

| Module | Routes | Controllers | Requests | Models/tables/migrations | Policies | Frontend views | Backend views | Assets | Tests | Status |
|---|---|---|---|---|---|---|---|---|---|---|

Admin integration: record actual layout, header, sidebar, footer, routes, auth checks and asset paths here; detailed source mapping belongs in ADMIN_TEMPLATE_MAP.md.


# Repository-specific V4 overrides (mandatory)
Read docs/REPOSITORY_BASELINE.md before work. Raw template exact path: resources/views/admin-panel/admin_panel_html/. Copy selected assets from its assets/ directory to public/assets/backend/ preserving relative paths (webfonts/, vendor/tinymce/); no raw HTML or nested Git metadata in public. Keep Bootstrap admin and Breeze/Tailwind assets separate. Existing Boost and Pest must be reused, not reinstalled. PHP runtime gate >=8.4.1 for locked test stack. Phase 02 is security/authorization, Phase 03 template integration, Phase 04 localization. Subsequent phases follow updated IMPLEMENTATION_PROMPTS.md. No production CMS access until administrator gate passes. Local snapshot facts are not runtime evidence. Never run composer setup or read .env. Existing CLAUDE.md installation instructions are not authoritative for this project; report conflicts rather than execute them.

## Phase 01 local inventory

| Module | Routes | Controllers | Requests | Models/tables/migrations | Policies | Frontend views | Backend views | Assets | Tests | Status |
|---|---|---|---|---|---|---|---|---|---|---|
| Breeze account flows | auth.php, profile.*, dashboard | Auth controllers, ProfileController | LoginRequest, ProfileUpdateRequest | User, users, password_reset_tokens, sessions | Existing guard only | Existing auth, profile, layouts | None | Vite app.css and app.js | Feature/Auth, ProfileTest | Existing, baseline passes |
| Public welcome | GET / | web.php closure | None | None | None | welcome.blade.php | None | Existing Vite | Feature/ExampleTest | Existing |
| Admin dashboard | /admin, backend.dashboard proposed | Backend/DashboardController proposed | None | Administrator field proposed for Phase 02 | Administrator gate proposed | None | backend/layouts, partials, dashboard proposed | Arefin Admin reference only | Future guest, ordinary-user and admin coverage | Planned |
| Public CMS | frontend.* and backend.* proposed | Feature controllers proposed | Feature Form Requests proposed | Settings, Media, menus, slides, About, activities, services, categories and products, quality, pages, inquiries, homepage sections and localized SEO | Resource policies proposed | frontend/home and frontend/pages proposed | backend module views proposed | Frontend and admin assets planned | Future feature and isolated database integration tests | Planned |

