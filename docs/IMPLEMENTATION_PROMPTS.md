# Codex implementation prompts

Copy one phase at a time. Do not paste all phases together. Read docs/ADMIN_TEMPLATE_INTEGRATION.md before every phase; it governs all template extraction and asset paths.

# Repository-specific V4 overrides (mandatory)
Read docs/REPOSITORY_BASELINE.md before work. Raw template exact path: resources/views/admin-panel/admin_panel_html/. Copy selected assets from its assets/ directory to public/assets/backend/ preserving relative paths (webfonts/, vendor/tinymce/); no raw HTML or nested Git metadata in public. Keep Bootstrap admin and Breeze/Tailwind assets separate. Existing Boost and Pest must be reused, not reinstalled. PHP runtime gate >=8.4.1 for locked test stack. Phase 02 is security/authorization, Phase 03 template integration, Phase 04 localization. Subsequent phases follow updated IMPLEMENTATION_PROMPTS.md. No production CMS access until administrator gate passes. Local snapshot facts are not runtime evidence. Never run composer setup or read .env. Existing CLAUDE.md installation instructions are not authoritative for this project; report conflicts rather than execute them.

## Phase 01 — Repository baseline

Read AGENTS.md, PRD, MVP, SESSION_HANDOVER.md, PROJECT_ARCHITECTURE.md and MODULE_MAP.md in docs/ (AGENTS.md is at root). Follow the directory contract; list exact paths before coding and update MODULE_MAP.md after implementation. Inspect existing implementation and reference HTML. First propose exact files, schema/routes, admin integration, tests and risks; wait for GO. After approval implement only this phase. Preserve Breeze and owner dashboard. Use existing dependencies; ask before changes requiring permission. Run isolated relevant tests and build, inspect diff and browser when available, update handover, then stop.

Task: Propose the feature-oriented directory map and identify safe route registration and Breeze compatibility before creating files. Inspect existing Laravel/Breeze, Git status, routes, migrations, frontend build and tests. Inspect raw template at resources/views/admin-panel/ and reference assets; propose source-to-destination inventory without changing files. Map layout/sidebar integration points. Identify current guard and admin authorization; propose minimal changes only if needed. No reinstall or auth edits.

Acceptance: Baseline inventory, exact blockers, isolated test DB verification and baseline test/build results.

## Phase 02 — Administrator authorization
Read AGENTS.md and docs/REPOSITORY_BASELINE.md. Inspect Breeze routes, User model, existing tests and dashboard redirect dependencies. Propose minimal authorization and first-admin provisioning, public registration policy and email verification policy. Wait for explicit approval of these decisions before editing. Add a new migration only if approved. Never allow self-assignment of administrator privileges. Preserve login, logout, reset and profile compatibility. Test guest denial, non-admin denial, admin access and privilege escalation. Adjust registration tests only to reflect an approved policy. Stop on failures; record exact evidence and update handover/module map.

## Phase 03 — Admin integration

Read AGENTS.md, PRD, MVP, SESSION_HANDOVER.md, PROJECT_ARCHITECTURE.md and MODULE_MAP.md in docs/ (AGENTS.md is at root). Follow the directory contract; list exact paths before coding and update MODULE_MAP.md after implementation. Inspect existing implementation and reference HTML. First propose exact files, schema/routes, admin integration, tests and risks; wait for GO. After approval implement only this phase. Preserve Breeze and owner dashboard. Use existing dependencies; ask before changes requiring permission. Run isolated relevant tests and build, inspect diff and browser when available, update handover, then stop.

Task: Execute docs/ADMIN_TEMPLATE_INTEGRATION.md in full after GO. Inventory and selectively copy required static assets to public/assets/backend/; convert template to operational Blade under resources/views/backend/. Preserve raw source unchanged. Reuse Breeze and authorized admin routes; no parallel dashboard. Maintain docs/ADMIN_TEMPLATE_MAP.md. If template absent stop integration.

Acceptance: Guest denied, non-admin denied, admin allowed; existing auth tests unchanged and passing; required assets load, no raw-template runtime dependency, responsive layout and sidebar verified, actual browser evidence or explicit blocker.

## Phase 04 — Localization

Read AGENTS.md, PRD, MVP, SESSION_HANDOVER.md, PROJECT_ARCHITECTURE.md and MODULE_MAP.md in docs/ (AGENTS.md is at root). Follow the directory contract; list exact paths before coding and update MODULE_MAP.md after implementation. Inspect existing implementation and reference HTML. First propose exact files, schema/routes, admin integration, tests and risks; wait for GO. After approval implement only this phase. Preserve Breeze and owner dashboard. Use existing dependencies; ask before changes requiring permission. Run isolated relevant tests and build, inspect diff and browser when available, update handover, then stop.

Task: Implement agreed locale prefixes, middleware, lang/dir, language switcher, translation schema and validation. Keep Breeze routes working. Translate technical labels and validation.

Acceptance: Three locales render, switch equivalent pages, reject invalid locale, block incomplete publication.

## Phase 05 — Settings and media

Read AGENTS.md, PRD, MVP, SESSION_HANDOVER.md, PROJECT_ARCHITECTURE.md and MODULE_MAP.md in docs/ (AGENTS.md is at root). Follow the directory contract; list exact paths before coding and update MODULE_MAP.md after implementation. Inspect existing implementation and reference HTML. First propose exact files, schema/routes, admin integration, tests and risks; wait for GO. After approval implement only this phase. Preserve Breeze and owner dashboard. Use existing dependencies; ask before changes requiring permission. Run isolated relevant tests and build, inspect diff and browser when available, update handover, then stop.

Task: Central settings for logo/favicon, contact/socials and brand presets; reusable media picker with localized alt, source/license, focal point, responsive variants if supported. Validate uploads and prevent deleting referenced media.

Acceptance: Valid image upload/render; reject malicious files; private files inaccessible; shared settings update header/footer.

## Phase 06 — Design foundation

Read AGENTS.md, PRD, MVP, SESSION_HANDOVER.md, PROJECT_ARCHITECTURE.md and MODULE_MAP.md in docs/ (AGENTS.md is at root). Follow the directory contract; list exact paths before coding and update MODULE_MAP.md after implementation. Inspect existing implementation and reference HTML. First propose exact files, schema/routes, admin integration, tests and risks; wait for GO. After approval implement only this phase. Preserve Breeze and owner dashboard. Use existing dependencies; ask before changes requiring permission. Run isolated relevant tests and build, inspect diff and browser when available, update handover, then stop.

Task: Extract logo colors; bright premium editorial layout, fluid typography, consistent buttons and spacing; use existing CSS stack, local licensed fonts if available; reusable Blade components.

Acceptance: Browser screenshots across widths/locales; contrast, focus, reduced motion and no overflow.

## Phase 07 — Header and menus

Read AGENTS.md, PRD, MVP, SESSION_HANDOVER.md, PROJECT_ARCHITECTURE.md and MODULE_MAP.md in docs/ (AGENTS.md is at root). Follow the directory contract; list exact paths before coding and update MODULE_MAP.md after implementation. Inspect existing implementation and reference HTML. First propose exact files, schema/routes, admin integration, tests and risks; wait for GO. After approval implement only this phase. Preserve Breeze and owner dashboard. Use existing dependencies; ask before changes requiring permission. Run isolated relevant tests and build, inspect diff and browser when available, update handover, then stop.

Task: Build refined sticky header, logo, active indicators, nested menus, language switch and inquiry CTA, accessible mobile drawer. CMS controls labels, order, visibility, destination, parent and CTA; reject cycles and unsafe URLs.

Acceptance: Admin reorder reflected publicly; keyboard and mobile navigation work.

## Phase 08 — Cinematic hero

Read AGENTS.md, PRD, MVP, SESSION_HANDOVER.md, PROJECT_ARCHITECTURE.md and MODULE_MAP.md in docs/ (AGENTS.md is at root). Follow the directory contract; list exact paths before coding and update MODULE_MAP.md after implementation. Inspect existing implementation and reference HTML. First propose exact files, schema/routes, admin integration, tests and risks; wait for GO. After approval implement only this phase. Preserve Breeze and owner dashboard. Use existing dependencies; ask before changes requiring permission. Run isolated relevant tests and build, inspect diff and browser when available, update handover, then stop.

Task: Build full-width photographic slider for company, manufacturing, import, export; readable overlay, restrained fade, progress, pause/prev/next, mobile crop, first image prioritized. CMS controls localized text, CTAs, media, focal point, order, status, bounded timing and overlay.

Acceptance: One/zero/multiple slides, missing image fallback, reduced motion, keyboard, real image loads.

## Phase 09 — About

Read AGENTS.md, PRD, MVP, SESSION_HANDOVER.md, PROJECT_ARCHITECTURE.md and MODULE_MAP.md in docs/ (AGENTS.md is at root). Follow the directory contract; list exact paths before coding and update MODULE_MAP.md after implementation. Inspect existing implementation and reference HTML. First propose exact files, schema/routes, admin integration, tests and risks; wait for GO. After approval implement only this phase. Preserve Breeze and owner dashboard. Use existing dependencies; ask before changes requiring permission. Run isolated relevant tests and build, inspect diff and browser when available, update handover, then stop.

Task: Editorial split layout with photo and introduction, mission, vision, values; optional verified history and CTA. CMS manages all text/media/order/status. No invented figures.

Acceptance: Published edits appear in each locale; empty optional blocks hidden.

## Phase 10 — Business areas

Read AGENTS.md, PRD, MVP, SESSION_HANDOVER.md, PROJECT_ARCHITECTURE.md and MODULE_MAP.md in docs/ (AGENTS.md is at root). Follow the directory contract; list exact paths before coding and update MODULE_MAP.md after implementation. Inspect existing implementation and reference HTML. First propose exact files, schema/routes, admin integration, tests and risks; wait for GO. After approval implement only this phase. Preserve Breeze and owner dashboard. Use existing dependencies; ask before changes requiring permission. Run isolated relevant tests and build, inspect diff and browser when available, update handover, then stop.

Task: Distinct manufacturing/import/export module with large photos and varied compositions. CMS localized title/summary/detail, media, order/status, optional approved detail page.

Acceptance: Only published areas visible; direct draft URLs denied.

## Phase 11 — Services

Read AGENTS.md, PRD, MVP, SESSION_HANDOVER.md, PROJECT_ARCHITECTURE.md and MODULE_MAP.md in docs/ (AGENTS.md is at root). Follow the directory contract; list exact paths before coding and update MODULE_MAP.md after implementation. Inspect existing implementation and reference HTML. First propose exact files, schema/routes, admin integration, tests and risks; wait for GO. After approval implement only this phase. Preserve Breeze and owner dashboard. Use existing dependencies; ask before changes requiring permission. Run isolated relevant tests and build, inspect diff and browser when available, update handover, then stop.

Task: Separate partner-facing services; proposed sourcing, procurement, supply coordination and commercial support stay draft until approved. Use refined icons and varied layout; CMS text/media/CTA/order/status.

Acceptance: No unapproved claims; CRUD and visibility tested.

## Phase 12 — Products

Read AGENTS.md, PRD, MVP, SESSION_HANDOVER.md, PROJECT_ARCHITECTURE.md and MODULE_MAP.md in docs/ (AGENTS.md is at root). Follow the directory contract; list exact paths before coding and update MODULE_MAP.md after implementation. Inspect existing implementation and reference HTML. First propose exact files, schema/routes, admin integration, tests and risks; wait for GO. After approval implement only this phase. Preserve Breeze and owner dashboard. Use existing dependencies; ask before changes requiring permission. Run isolated relevant tests and build, inspect diff and browser when available, update handover, then stop.

Task: Informational catalog with category filters, search if useful, consistent real product photos and detail views. CMS category, localized name/description, verified specifications, manufacturer, gallery, featured/order/status. No prices/cart.

Acceptance: Category relations, search, draft exclusion, image handling, no commerce controls.

## Phase 13 — Quality

Read AGENTS.md, PRD, MVP, SESSION_HANDOVER.md, PROJECT_ARCHITECTURE.md and MODULE_MAP.md in docs/ (AGENTS.md is at root). Follow the directory contract; list exact paths before coding and update MODULE_MAP.md after implementation. Inspect existing implementation and reference HTML. First propose exact files, schema/routes, admin integration, tests and risks; wait for GO. After approval implement only this phase. Preserve Breeze and owner dashboard. Use existing dependencies; ask before changes requiring permission. Run isolated relevant tests and build, inspect diff and browser when available, update handover, then stop.

Task: Elegant quality commitments with approved text/photos. Optional credential display only with evidence and explicit approval; no fake GMP/ISO/WHO claims.

Acceptance: Unapproved content hidden; private evidence inaccessible.

## Phase 14 — Contact and inquiries

Read AGENTS.md, PRD, MVP, SESSION_HANDOVER.md, PROJECT_ARCHITECTURE.md and MODULE_MAP.md in docs/ (AGENTS.md is at root). Follow the directory contract; list exact paths before coding and update MODULE_MAP.md after implementation. Inspect existing implementation and reference HTML. First propose exact files, schema/routes, admin integration, tests and risks; wait for GO. After approval implement only this phase. Preserve Breeze and owner dashboard. Use existing dependencies; ask before changes requiring permission. Run isolated relevant tests and build, inspect diff and browser when available, update handover, then stop.

Task: Build business contact layout and form: name, company optional, email, phone optional, subject, message, privacy notice. Validate, throttle, persist, then optionally notify configured mail. Admin inbox with read/status; protect PII.

Acceptance: Valid submission persisted, invalid/spam rejected, mail failure does not lose inquiry, unauthorized inbox denied.

## Phase 15 — Footer

Read AGENTS.md, PRD, MVP, SESSION_HANDOVER.md, PROJECT_ARCHITECTURE.md and MODULE_MAP.md in docs/ (AGENTS.md is at root). Follow the directory contract; list exact paths before coding and update MODULE_MAP.md after implementation. Inspect existing implementation and reference HTML. First propose exact files, schema/routes, admin integration, tests and risks; wait for GO. After approval implement only this phase. Preserve Breeze and owner dashboard. Use existing dependencies; ask before changes requiring permission. Run isolated relevant tests and build, inspect diff and browser when available, update handover, then stop.

Task: Build distinctive pre-footer CTA and responsive four-column footer: logo/intro, quick links, activities/services, contact; legal links and copyright. CMS headings, menus, visibility, order and safe presets; central contacts reused.

Acceptance: All three locales, mobile stacking, no empty links, menu/contact updates synchronized.

## Phase 16 — Homepage composition

Read AGENTS.md, PRD, MVP, SESSION_HANDOVER.md, PROJECT_ARCHITECTURE.md and MODULE_MAP.md in docs/ (AGENTS.md is at root). Follow the directory contract; list exact paths before coding and update MODULE_MAP.md after implementation. Inspect existing implementation and reference HTML. First propose exact files, schema/routes, admin integration, tests and risks; wait for GO. After approval implement only this phase. Preserve Breeze and owner dashboard. Use existing dependencies; ask before changes requiring permission. Run isolated relevant tests and build, inspect diff and browser when available, update handover, then stop.

Task: Allowlisted section registry with order, visibility, localized headings/intro, item limits and safe layout variants. Keep header/footer independent; invalidate caches after updates.

Acceptance: Reorder/hide/restore visibility; draft content never exposed; no arbitrary code.

## Phase 17 — SEO and performance

Read AGENTS.md, PRD, MVP, SESSION_HANDOVER.md, PROJECT_ARCHITECTURE.md and MODULE_MAP.md in docs/ (AGENTS.md is at root). Follow the directory contract; list exact paths before coding and update MODULE_MAP.md after implementation. Inspect existing implementation and reference HTML. First propose exact files, schema/routes, admin integration, tests and risks; wait for GO. After approval implement only this phase. Preserve Breeze and owner dashboard. Use existing dependencies; ask before changes requiring permission. Run isolated relevant tests and build, inspect diff and browser when available, update handover, then stop.

Task: Localized metadata, canonical/hreflang, sitemap, robots, OG, semantic markup; optimize images/fonts, queries and caching. Audit keyboard and contrast.

Acceptance: Published-only sitemap, correct locale metadata, measured browser performance if available.

## Phase 18 — CMS coverage and QA

Read AGENTS.md, PRD, MVP, SESSION_HANDOVER.md, PROJECT_ARCHITECTURE.md and MODULE_MAP.md in docs/ (AGENTS.md is at root). Follow the directory contract; list exact paths before coding and update MODULE_MAP.md after implementation. Inspect existing implementation and reference HTML. First propose exact files, schema/routes, admin integration, tests and risks; wait for GO. After approval implement only this phase. Preserve Breeze and owner dashboard. Use existing dependencies; ask before changes requiring permission. Run isolated relevant tests and build, inspect diff and browser when available, update handover, then stop.

Task: Map every public business field to admin form, model, locale and test. Fix missing integrations after approval. Run security and regression review, browser screenshots all locales, check images, console, links and overflow.

Acceptance: Coverage matrix, exact test/build counts, findings with evidence, GO/NO-GO.

## Phase 19 — Handover

Read AGENTS.md, PRD, MVP, SESSION_HANDOVER.md, PROJECT_ARCHITECTURE.md and MODULE_MAP.md in docs/ (AGENTS.md is at root). Follow the directory contract; list exact paths before coding and update MODULE_MAP.md after implementation. Inspect existing implementation and reference HTML. First propose exact files, schema/routes, admin integration, tests and risks; wait for GO. After approval implement only this phase. Preserve Breeze and owner dashboard. Use existing dependencies; ask before changes requiring permission. Run isolated relevant tests and build, inspect diff and browser when available, update handover, then stop.

Task: Prepare deployment checklist, safe env guidance, public root, HTTPS, storage, mail, backup and verified restore plan, rollback, admin guide. No live deployment without approval.

Acceptance: Final release report and blockers; no fabricated test or deployment results.

## Reusable visual refinement prompt
Review the selected section in a real browser. Preserve CMS, translations, routes and behavior. Improve typography, spacing, contrast, photo crop, editorial composition and responsive RTL/LTR. Avoid generic repeated cards, excessive shadows, gradients and animations. Capture before/after screenshots if possible; report limitations and run regression tests.

## Mandatory architecture contract
# Project architecture and naming contract

## Principles
Keep installed Laravel, Breeze, existing asset stack and owner-supplied admin template. No Filament, reinstall, new package or authentication change without approval. Use conventional Laravel MVC with feature-oriented views; avoid empty scaffolding, generic repositories, duplicated models and unnecessary abstractions. Inspect actual Laravel version before registering routes or middleware. Existing Breeze auth views/components/routes remain where installed unless owner approves a tested migration. All new public and admin business views belong to frontend and backend respectively. Backend views are presentation, not PHP business logic.

## Target directory map (create only when needed)
```text
app/
  Http/
    Controllers/
      Frontend/  HomeController, ProductController, BusinessAreaController, ServiceController, ContactController, LegalPageController
      Backend/   DashboardController, SettingController, MenuController, SlideController, AboutController, BusinessAreaController, ServiceController, ProductCategoryController, ProductController, QualityController, MediaController, HomepageSectionController, FooterController, InquiryController, LegalPageController, SeoController
      Auth/      existing Breeze controllers unchanged
    Requests/
      Frontend/ StoreInquiryRequest
      Backend/ Products/StoreProductRequest, UpdateProductRequest (same pattern for other mutations)
    Middleware/ SetLocale, admin access middleware only if needed and approved
  Models/ User, Setting, Menu, MenuItem, Slide, About, BusinessArea, Service, ProductCategory, Product, Media, HomepageSection, QualityCommitment, Inquiry, Page
  Policies/ ProductPolicy, MediaPolicy, InquiryPolicy (and other required policies)
  Services/ MediaService, HomepageService, InquiryService (only if meaningful logic warrants them)
  View/Composers/ SiteLayoutComposer (optional, only for shared layout data)
resources/
  views/
    frontend/
      layouts/app.blade.php
      partials/header/{index,topbar,navbar,desktop-menu,mobile-menu,language-switcher}.blade.php
      partials/footer/{index,company-info,quick-links,business-links,contact-info,social-links,copyright}.blade.php
      partials/seo/{meta,structured-data}.blade.php
      home/index.blade.php
      home/sections/hero/{index,slide,controls}.blade.php
      home/sections/about/index.blade.php
      home/sections/business-areas/{index,card}.blade.php
      home/sections/services/{index,card}.blade.php
      home/sections/products/{index,filters}.blade.php
      home/sections/quality/index.blade.php
      home/sections/contact/{index,form}.blade.php
      home/sections/call-to-action/index.blade.php
      pages/{about,business-areas,services,products,contact,legal}/
      components/{button,section-heading,product-card,breadcrumb,pagination,responsive-image,empty-state,alert}.blade.php
    backend/
      layouts/app.blade.php
      partials/header/{index,user-menu}.blade.php
      partials/sidebar/{index,navigation}.blade.php
      partials/footer/index.blade.php
      dashboard/index.blade.php
      dashboard/widgets/
      settings/{general,branding,contact,social-links}.blade.php
      menus/ slides/ about/ business-areas/ services/ product-categories/
      products/{index,create,edit,show}.blade.php
      products/partials/{form,translations,gallery,seo-fields}.blade.php
      quality/ media/ homepage-sections/ footer/ inquiries/ legal-pages/ seo/ users/
      components/{page-header,translation-fields,media-picker,status-badge,validation-errors,flash-message,confirm-delete,empty-state}.blade.php
    auth/ layouts/ components/ (existing Breeze files, preserve)
  css/frontend/  css/backend/ (only if compatible with existing build)
  js/frontend/   js/backend/ (only if compatible with existing build)
routes/web.php
routes/frontend.php
routes/backend.php
routes/auth.php (existing)
database/migrations/ (flat, timestamped, descriptive)
database/factories/
database/seeders/
tests/Feature/Frontend/
tests/Feature/Backend/
tests/Feature/Auth/ (existing)
tests/Unit/
lang/ (or installed Laravel localization path)
public/ (static public assets and build output only)
storage/app/ (configured public/private disks)
docs/PROJECT_ARCHITECTURE.md
docs/MODULE_MAP.md
```
Brace notation is illustrative, not literal filenames. Blade partials use explicit @include paths; reusable views under frontend/components and backend/components use @include or explicitly registered Blade component namespaces, never assume automatic discovery there. Preserve existing Breeze component discovery. Do not split trivial markup into needless files. Reuse product-card in home and catalog. Hero product references, if approved, use the same published Product records and media, not duplicate product tables. No database queries in Blade; use controller data or a narrowly scoped composer for shared layout data.

## Routes and data
Use web.php as the entry point requiring frontend.php and backend.php exactly once; retain existing auth.php registration and middleware. Public locale group uses agreed validated prefixes and frontend.* names; admin uses /admin and backend.* names, auth plus verified admin authorization. Preserve existing route names relied on by Breeze, especially dashboard redirects; plan compatibility before moving any existing route. Avoid route collisions; use named routes, route model binding and explicit published-only lookup for public detail pages. Resource routes only for supported actions; singleton settings use edit/update. Verify route:list and auth regression tests. Models are shared, singular PascalCase; tables plural snake_case; foreign keys singular_id. Migrations remain in standard flat directory, with timestamps and clear names such as create_products_table; never rewrite applied migrations. Plan FK, unique localized slug rules, indexes, deletion and translation strategy before implementation. No duplicate tables for homepage content or footer contacts. Use explicit validation, authorization, escaped rendering, safe media disks and cache invalidation.

## Assets and localization
Keep existing Vite entry points and owner template assets; propose separate frontend/backend bundles only if compatible. No unnecessary global CSS conflicts, inline scripts or remote hotlinks. Use locally licensed images/fonts when available, responsive images, correct RTL/LTR. Technical labels in language files; business content in CMS. Keep private files outside public disk; never expose .env or credentials.

## Module traceability and acceptance
Maintain docs/MODULE_MAP.md with module, named routes, controllers/actions, requests, model/table/migrations, policy, frontend views, backend views, assets, tests and status. Example Products: frontend.products.index/show; backend.products.*; Frontend/ProductController; Backend/ProductController; Backend/Products requests; Product and ProductCategory; timestamped migrations; ProductPolicy; frontend/home/sections/products and frontend/pages/products; backend/products; feature tests on both sides. Use same vocabulary across all modules. Before each phase present exact file paths and route/schema changes; after approval implement only that phase, update module map and handover, run relevant tests/build, report evidence and stop. No empty directories or speculative classes. If existing structure conflicts, propose safe incremental relocation and wait for approval. Do not move Breeze files or owner template blindly.
