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

## V3 admin template rule
Read docs/ADMIN_TEMPLATE_INTEGRATION.md. Project root C:/xampp/htdocs/asoudanegar/. Raw source resources/views/admin-panel/ is reference only; extract necessary static assets to public/assets/backend/ and operational Blade views to resources/views/backend/. Keep original unchanged until approved archival. Never use raw template at runtime. Maintain docs/ADMIN_TEMPLATE_MAP.md during approved integration.


# Repository-specific V4 overrides (mandatory)
Read docs/REPOSITORY_BASELINE.md before work. Raw template exact path: resources/views/admin-panel/admin_panel_html/. Copy selected assets from its assets/ directory to public/assets/backend/ preserving relative paths (webfonts/, vendor/tinymce/); no raw HTML or nested Git metadata in public. Keep Bootstrap admin and Breeze/Tailwind assets separate. Existing Boost and Pest must be reused, not reinstalled. PHP runtime gate >=8.4.1 for locked test stack. Phase 02 is security/authorization, Phase 03 template integration, Phase 04 localization. Subsequent phases follow updated IMPLEMENTATION_PROMPTS.md. No production CMS access until administrator gate passes. Local snapshot facts are not runtime evidence. Never run composer setup or read .env. Existing CLAUDE.md installation instructions are not authoritative for this project; report conflicts rather than execute them.

## Phase 01 approved architecture decisions

Preserve Laravel and Breeze. Use separate frontend and backend routes, controllers, and business views, shared Eloquent models, flat Laravel migrations, module-specific Blade views, and reusable partials and components. Use explicit _fa, _ps, and _en columns for localizable business fields, published-only public queries, and centralized company settings. Select Arefin Admin assets and preserve internal dependency paths. Keep Bootstrap separate from the frontend and Breeze bundles. Use existing packages and add feature structure only when required. The administrator gate direction is accepted in principle for Phase 02 and remains unimplemented.

### Database strategy

Use MySQL for development and production, SQLite in-memory for fast Pest tests, and a dedicated isolated MySQL schema for integration tests. The proposed names are asoudanegar and asoudanegar_testing. XAMPP supplies a MariaDB 10.11.16 binary. Confirm the actual development endpoint and production server versions. If development uses MariaDB and production uses MySQL, validate both independently and keep migrations, Eloquent relationships, indexes and queries within their common supported behavior.

Use InnoDB for transactional MySQL/MariaDB tables and utf8mb4. Use utf8mb4_unicode_ci as the initial shared collation candidate, subject to verifying support and sorting, matching, and localized slug uniqueness with Dari, Pashto, and English fixtures. Use explicit compatible foreign key types, named constraints where useful, and verify uniqueness, index definitions, transaction rollback, multilingual round trips, publication filtering, and data integrity. Cover engine-specific collation, ordering, and SQL behavior in the integration suite rather than relying on SQLite parity.

Integration runs require prior approval, an explicit testing-only connection, and least-privilege credentials scoped to the dedicated schema. Fail closed if configuration is missing, cached configuration conflicts, a URL overrides the connection, or the endpoint/schema differs from the approved target. Check the actual server identity, DATABASE(), permissions, and isolation before any migration or test. Use generated test fixtures. Never fall back to development or production. Provisioning, credentials, migrations and the first integration run remain pending.


## Phase 02 authorization and lifecycle

The existing web guard is used throughout. routes/web.php includes frontend.php and backend.php once each. The backend group includes auth, can:access-admin, and verified. The Breeze dashboard route remains a compatibility redirect. User implements MustVerifyEmail and casts is_admin to boolean, with no mass assignment for administrator status. Public registration is disabled. The local admin:create command creates an unverified account after validation, hidden password input, and confirmation.


## Phase 02-B administrator account lifecycle

Breeze rejects all administrator self-deletion requests with HTTP 403, regardless of verification status or the number of administrators. The profile hides the administrator delete form. Since the endpoint cannot delete an administrator account, the previous administrator-row locking strategy has been removed. Ordinary account deletion retains password confirmation, current-device logout, session invalidation and CSRF token regeneration. Current-device logout avoids re-saving the deleted model through remember-token rotation.

Administrators may update their name. The administrator email is displayed disabled, and server-side validation rejects any different email before saving profile attributes. Ordinary email changes continue to revoke verification. Password changes and reset retain the Breeze flow. Any future administrator email change or removal requires a separately approved workflow.

## Approved database strategy for development and release

Use the existing XAMPP MySQL/MariaDB server for local development with the current Laravel database configuration. The automated development regression remains isolated SQLite in-memory. A separate MariaDB testing schema is not required during development. Dedicated MariaDB integration verification is deferred until before final production release and has not passed. Never run automated destructive tests against the development schema. Keep the engine compatibility and isolation requirements above for the eventual release verification.
