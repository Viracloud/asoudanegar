# Project architecture and naming contract

## Phase 04 localization

`config/locales.php` defines Dari (`fa`, `fa-AF`, RTL), Pashto (`ps`, `ps-AF`, RTL), and English (`en`, `en`, LTR). Dari is the default. `SetLocale` runs after session initialization in the web stack. The allowlisted URL segment determines public language. Nonlocalized web routes use the allowlisted `backend_locale` session value or the default. `POST /admin/language` uses the existing authenticated and verified administrator group and web CSRF controls. Its Form Request validates the locale and its handler redirects to the named admin dashboard.

`frontend.root` redirects `/` to `/fa`. Generate localized URLs with `route('frontend.home', ['locale' => $locale])`. The homepage emits its canonical link and reciprocal alternates. For future detail pages, pass the switcher a server-selected named route and per-locale parameters for published equivalents. A locale without a published equivalent links to its homepage. SEO alternates include only equivalent published pages.

Native Laravel catalogs live in `lang/{fa,ps,en}/`. The groups are `common`, `frontend`, `backend`, `profile`, `auth`, `validation`, and `passwords`. Keep corresponding keys and placeholders consistent. Document language and direction use the central metadata. Arefin uses logical properties in its scoped admin CSS alongside the existing Bootstrap base. Breeze retains its separate Tailwind bundle.

Use explicit language columns such as `title_fa`, `description_ps`, and `slug_en`. Resolve a known field and allowlisted locale to its column in the owning module. Resolve slugs under the public published scope and use per-language unique indexes where slugs identify content. Keep images, relationships, status, order, and publication timestamps shared. Omit absent optional fields.

Use Dari, Pashto, and English form tabs and an area for shared fields. Show errors on their corresponding language tab and report translation completeness. Drafts may omit translations. Validate all required translations before changing publication status. Phase 04 adds no CMS schema or publication endpoint.

## Principles
Keep installed Laravel, Breeze, existing asset stack and owner-supplied admin template. Keep Filament and framework reinstallation outside the established architecture. Obtain explicit approval for new external dependencies and material authentication or authorization policy changes. Use conventional Laravel MVC with feature-oriented views; avoid empty scaffolding, generic repositories, duplicated models and unnecessary abstractions. Inspect actual Laravel version before registering routes or middleware. Keep existing Breeze auth views, components and routes in their installed locations. All new public and admin business views belong to frontend and backend respectively. Backend views are presentation, not PHP business logic.

## Presentation responsibilities

Laravel MVC owns routing, persistence, authentication, authorization, validation and business rules. Keep controllers focused on orchestration. Prefer framework features and existing shared code. Add a backend abstraction only for a concrete responsibility such as shared business rules or transactional coordination.

Blade is the primary presentation layer. Full pages extend the appropriate shared layout. Sections and partials contain their own markup and simple presentation directives. Use anonymous components and includes to remove actual duplication. Keep queries and security decisions outside templates and keep HTML structures outside PHP controllers, models and services.

Use the existing native JavaScript assets for browser interactions such as tabs, navigation, sliders and image previews. CSS owns layout, responsive sizing, color, spacing, direction and visual states. Keep server-side validation and security checks authoritative. Use the shared direct image upload field with private media storage and retain regression coverage.

Report application source counts for production PHP, test PHP, Blade, custom JavaScript and custom CSS separately. Exclude dependencies, generated output and third-party assets from these counts. Treat measured repository counts and GitHub Linguist percentages as different measures. Avoid changes made solely to alter either metric.

### Public content previews

Use the shared `x-site::content-preview` Blade component for localized card summaries. Prefer the saved summary (or About introduction) and fall back to escaped plain text from the localized description. Apply visual line limits through `content-preview` in `resources/css/frontend/site.css`, so text wraps naturally in each locale and short copy uses its natural height.

Use up to two lines for card titles that link to full titles. Homepage product, service, Business Area and quality descriptions use up to three lines, and the About company introduction uses up to five. The catalog uses up to three description lines, and the service and Business Area listings use up to four. Reuse the existing grids, image ratios and flex card bodies with bottom-aligned actions.

Use `frontend.read_more` for links to the existing localized detail routes. The homepage quality section uses a native keyboard-accessible disclosure for the complete commitment description. Detail pages retain their full headings, descriptions and media. Keep contact details, form labels, legal notices, navigation and safety information outside the preview styles.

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
    Middleware/ SetLocale and administrator access middleware where required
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
      layouts/partials/header/{index,user-menu}.blade.php
      layouts/partials/sidebar/{index,navigation,icon}.blade.php
      layouts/partials/footer/index.blade.php
      dashboard/index.blade.php
      dashboard/widgets/
      settings/{general,branding,contact,social-links}.blade.php
      menus/ slides/ about/ business-areas/ services/ product-categories/
      products/{index,create,edit,show}.blade.php
      products/partials/{form,translations,gallery,seo-fields}.blade.php
      quality/ media/ homepage-sections/ footer/ inquiries/ legal-pages/ seo/ users/
      components/{page-header,translation-fields,image-upload,status-badge,validation-errors,flash-message,confirm-delete,empty-state}.blade.php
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
Maintain docs/MODULE_MAP.md with module, named routes, controllers/actions, requests, model/table/migrations, policy, frontend views, backend views, assets, tests and status. Example Products: frontend.products.index/show; backend.products.*; Frontend/ProductController; Backend/ProductController; Backend/Products requests; Product and ProductCategory; timestamped migrations; ProductPolicy; frontend/home/sections/products and frontend/pages/products; backend/products; feature tests on both sides. Use same vocabulary across all modules. Within an approved phase, plan the necessary file, route and schema changes, then implement and verify them under AGENTS.md. Update the module map and handover and record the verified local commit. Preserve existing Breeze and raw template locations. Seek approval for major structural changes. Create files and directories as needed for the approved work.

## V3 admin template rule
Read docs/ADMIN_TEMPLATE_INTEGRATION.md. Project root C:/xampp/htdocs/asoudanegar/. Raw source resources/views/admin-panel/ is reference only; extract necessary static assets to public/assets/backend/ and operational Blade views to resources/views/backend/. Keep original unchanged until approved archival. Never use raw template at runtime. Maintain docs/ADMIN_TEMPLATE_MAP.md during approved integration.


# Repository-specific V4 overrides (mandatory)
Consult docs/REPOSITORY_BASELINE.md for baseline or environment questions. Raw template exact path: resources/views/admin-panel/admin_panel_html/. Copy selected assets from its assets/ directory to public/assets/backend/ preserving relative paths (webfonts/, vendor/tinymce/); no raw HTML or nested Git metadata in public. Keep Bootstrap admin and Breeze/Tailwind assets separate. Existing Boost and Pest must be reused, not reinstalled. PHP runtime gate >=8.4.1 for locked test stack. Phase 02 is security/authorization, Phase 03 template integration, Phase 04 localization. Subsequent phases follow updated IMPLEMENTATION_PROMPTS.md. No production CMS access until administrator gate passes. Local snapshot facts are not runtime evidence. Never run composer setup or read .env. Existing CLAUDE.md installation instructions are not authoritative for this project; report conflicts rather than execute them.

## Phase 01 approved architecture decisions

Preserve Laravel and Breeze. Use separate frontend and backend routes, controllers, and business views, shared Eloquent models, flat Laravel migrations, module-specific Blade views, and reusable partials and components. Use explicit _fa, _ps, and _en columns for localizable business fields, published-only public queries, and centralized company settings. Select Arefin Admin assets and preserve internal dependency paths. Keep Bootstrap separate from the frontend and Breeze bundles. Use existing packages and add feature structure only when required. The administrator gate direction is accepted in principle for Phase 02 and remains unimplemented.

### Database strategy

Use MySQL/MariaDB exclusively for development, testing, and production. Local development uses `asoudanegar` on XAMPP MariaDB 10.11.16 at `127.0.0.1:3306`. Use `asoudanegar_testing` for Pest and synthetic browser fixtures after owner-approved provisioning. Production compatibility verification remains a pre-release requirement. If production uses MySQL, validate its engine-specific behavior independently.

Use InnoDB, utf8mb4, and utf8mb4_unicode_ci. Verify ordering, matching, localized slug uniqueness, index definitions, foreign keys, transaction rollback, multilingual round trips, publication filtering, and data integrity on the supported engines.

Routine integration runs within an approved phase use the verified testing-only connection and least-privilege account scoped to the dedicated schema. Fail closed on missing or cached configuration, a connection URL override, or a target mismatch. Verify the actual server identity, DATABASE(), grants and isolation before test migrations or fixtures. Use synthetic data and keep development and production outside the test connection list. Provisioning or credential changes require explicit approval.


## Phase 02 authorization and lifecycle

The existing web guard is used throughout. routes/web.php includes frontend.php and backend.php once each. The backend group includes auth, can:access-admin, and verified. The Breeze dashboard route remains a compatibility redirect. User implements MustVerifyEmail and casts is_admin to boolean, with no mass assignment for administrator status. Public registration is disabled. The local admin:create command creates an unverified account after validation, hidden password input, and confirmation.


## Phase 02-B administrator account lifecycle

Breeze rejects all administrator self-deletion requests with HTTP 403, regardless of verification status or the number of administrators. The profile hides the administrator delete form. Since the endpoint cannot delete an administrator account, the previous administrator-row locking strategy has been removed. Ordinary account deletion retains password confirmation, current-device logout, session invalidation and CSRF token regeneration. Current-device logout avoids re-saving the deleted model through remember-token rotation.

Administrators may update their name. The administrator email is displayed disabled, and server-side validation rejects any different email before saving profile attributes. Ordinary email changes continue to revoke verification. Password changes and reset retain the Breeze flow. Any future administrator email change or removal requires a separately approved workflow.

## Approved database strategy for development and release

### Database responsibility separation

- Reserve the `settings` singleton for genuinely global website configuration. Preserve its existing columns and data, including previously stored page fields. Add no new page-specific presentation or content fields and do not migrate or restructure existing settings solely for architectural cleanup.
- Reuse existing domain tables and Eloquent models whenever they already own the required data. When new page-specific data needs persistence and no existing domain fits, create only the necessary table and model, with explicit columns. `about_companies` is a practical example of page-owned content. Each page's needs determine whether it requires its own table or a singleton record.
- Use `TEXT` for long multilingual descriptions where appropriate. Keep media references as explicit foreign keys and preserve existing upload validation, private storage, protected previews, deletion checks, and public delivery controls. Use JSON only for bounded, structured, repeatable content with clear validation rules in a Form Request.
- Use conventional Laravel and Blade. Avoid generic page builders, EAV, and unnecessary repositories, DTOs, interfaces, or other architectural layers.
- Continue using the existing local MariaDB `asoudanegar` database. Before any future migration, inspect existing fields and evaluate MariaDB row-size limits for the proposed schema.

### Local database changes and isolated tests

Normal development uses the current Laravel application connection to local `asoudanegar`. Review additive migrations in scope, confirm the live MariaDB target and effective configuration, create a verified private backup, apply only the reviewed migrations, and verify the resulting structure and the original records. Do not run destructive commands, destructive seeders or database-dependent automated tests against development. When the isolated test schema is unavailable, continue authorized development and report the automated checks that could not run.

### Local MariaDB test profile

The dedicated schema and account were provisioned in Phase 04. Obtain explicit approval for account or credential changes. The account is `asoudanegar_test@127.0.0.1` with schema-level SELECT, INSERT, UPDATE, DELETE, CREATE, DROP, ALTER, INDEX, REFERENCES and CREATE TEMPORARY TABLES. Escape the underscore in the MariaDB grant scope as `asoudanegar\_testing` so it matches the literal schema name. Grant no roles, global privileges, or GRANT OPTION. Confirm the schema is disposable and reserved for this suite before enabling it.

Provide `TEST_DB_PASSWORD` locally and run `php vendor/bin/pest --do-not-cache-result` serially. The provisioned Windows account's password is stored in a user-scoped DPAPI file outside the repository. The same Windows user can load it into the current process without displaying it:

```powershell
$phaseVault = Join-Path $env:LOCALAPPDATA 'AsoudaNegar\phase04-testing.dpapi'
$phaseSecret = ConvertTo-SecureString ([IO.File]::ReadAllText($phaseVault))
$env:TEST_DB_PASSWORD = [System.Net.NetworkCredential]::new('', $phaseSecret).Password
try {
    php vendor/bin/pest --do-not-cache-result
} finally {
    Remove-Item Env:TEST_DB_PASSWORD -ErrorAction SilentlyContinue
}
```

`tests/TestCase.php` explicitly selects `.env.testing` if needed on another provisioned machine and rejects cached configuration. `tests/Support/MariaDbTestDatabase.php` replaces the connection list before provider boot with one fixed local MariaDB connection. It verifies the live database, account, server, schema collation, and restricted grants before Laravel runs refresh or transaction hooks. Missing configuration or mismatched identity stops database operations. Cache, session and mail use array drivers in Pest, with synchronous queue execution.

Feature tests refresh only the dedicated schema and roll back per-test transactions. The administrator migration regression uses a connection-local temporary table in the nontransactional integration suite, since MariaDB DDL can implicitly commit. Use the same verified dedicated schema for synthetic browser fixtures after provisioning, with an isolated loopback server and no real email. Run browser and Pest work sequentially.

## Hero publication and delivery

`hero_slides` uses explicit Dari, Pashto, and English columns. Drafts can be incomplete. Publishing requires the headline, visible subtitle and description fields, and a primary CTA in each language, plus a shared desktop media file. Subtitle and description visibility are independent per slide and default to visible in all three languages. Hiding a field keeps its saved translations. Adding a secondary CTA requires all its labels and a safe destination. Choose an existing public route, a rendered homepage anchor, or an HTTP(S) URL accepted by `PublicNavigation`. Display order uses ascending `sort_order` with the record ID as a stable tie-breaker.

A null `publication_slot` marks a draft. The unique slot and database check limit publication to slots 1 through 3. The editor locks selected media in ID order, followed by the existing settings singleton, then allocates the slot and writes the slide in one transaction. Each media foreign key restricts deletion. The media deletion service checks all three slide references before marking a file for removal.

Images are served from the private media disk through a localized endpoint that checks for a published hero reference on every request. The optional English image is served through the English endpoint and takes precedence over both shared crops at every screen size in English. If that file is absent, English uses the shared desktop and mobile crops with the existing mirrored orientation. Public delivery retains the shared media response headers. A missing primary image for the locale removes that slide from the homepage presentation. A missing shared mobile file falls back to the shared desktop image. The existing settings-backed introduction remains available when there are no displayable slides.

The first image uses an eager responsive picture with high fetch priority. Later slides hold their pictures in inert templates until first shown. Images reuse media focal points. Overlay values are bounded to 60–90 percent and alignment uses start, center, or end. The slider uses the normal frontend bundle setup without another dependency. Autoplay defaults to off with a seven-second interval, configurable from five to twenty seconds. Manual interaction pauses rotation until explicitly resumed, and reduced-motion preferences disable rotation and slide animation.

## Phase 05 settings and media

`Setting::current()` reads the singleton and eager loads the selected brand images. The settings migration seeds primary key 1 and enforces that key with a database check constraint. Localized values use explicit `_fa`, `_ps`, and `_en` columns. Administrators can omit optional values and supply all three translations when entering a localized field. Public pages receive settings from their controller. The current implementation reads from the database on each request.

The `media` table stores image metadata and the generated file path. Laravel Storage writes the raster file to the private `media` disk under `storage/app/media`. PHP GD with JPEG, PNG and WebP support decodes and re-encodes uploads. Fileinfo, the submitted extension, request size, decoded dimensions, and stored size are checked. Adjust the application limits in `config/media.php` and verify that PHP request limits accommodate the configured upload size. Admin library images use protected previews. The only public media routes expose the logo and favicon selected by current settings. The original filename is used for display and search.

Media selection locks the selected available rows before saving. Restrictive foreign keys protect references. Deletion first marks an unreferenced row unavailable while holding the same lock. The file is then removed before the row is deleted. A failed removal leaves the row unavailable and allows a retry from the library. Future media relationships should add a restrictive foreign key and participate in the same selection and reference checks before allowing deletion.

## Phase 06 public design foundation

The public shell is in `resources/views/frontend/layouts/app.blade.php`. Shared header, footer, and SEO markup live under `frontend/partials`. The homepage composition stays in `frontend/home/index.blade.php`. Anonymous components under `frontend/components` use the `x-site::` prefix. The language selector accepts a route and published per-locale route parameters. When introducing another public page, define its canonical and reciprocal links through the layout's `alternate-links` section.

`HomeController` reads localized branding and contacts from the settings singleton. A render-time allowlist maps the existing `navy-gold` and `navy` settings to CSS presets, with navy and gold as the fallback. Footer links reuse Laravel's HTTP and HTTPS validation. Selected logos, favicon and page covers use the allowlisted `frontend.branding.image` route; content images use their publication-scoped routes. The base public shell uses locally served logo and favicon renditions when optional settings are absent.

`resources/css/frontend/site.css` is the CSS-only public Vite entry. It defines fluid type and spacing, a 76rem container, a 48rem transition to the two-column introduction, CSS logical properties, and a reduced-motion mode. Build the Vite assets before serving the public site. The public bundle uses local Noto Sans and Noto Sans Arabic variable fonts from Google Fonts under the SIL Open Font License. The corresponding notices sit alongside the font sources. [Noto Sans](https://github.com/google/fonts/tree/main/ofl/notosans) · [Noto Sans Arabic](https://github.com/google/fonts/tree/main/ofl/notosansarabic)

Static renditions are under `public/assets/frontend/images`. The logo and favicon come from the owner-supplied official PNG in `docs/reference`. The 600px and 1200px photographs are renditions of the approved reference's industry stock photo. Its caption identifies it as stock imagery. [Pexels photo 9243745](https://www.pexels.com/photo/9243745/) · [Pexels license](https://www.pexels.com/license/)

## Phase 07 dynamic header and menus

The administrator navigation module is available at `backend.menus.*`, with scoped `backend.menus.items.*` routes. It uses the existing web, authentication, administrator and email verification middleware, plus a menu policy and Form Requests. The only supported placement is `header`. The menu identifier and placement are each unique. Menu items use explicit `label_fa`, `label_ps` and `label_en` fields. All three are required. The single optional featured link is a top-level item without children.

A restrictive composite foreign key requires a parent to belong to the same menu. The database also restricts deleting a referenced parent or a populated menu. Item writes and tree deletions lock the menu row in a transaction. The editor accepts only valid top-level parents, prevents cycles and third levels, and rejects moves that would invalidate the existing subtree. Lower display-order numbers appear first among siblings, with the record ID breaking ties. Move or remove child items before removing a parent. Remove all items before deleting their menu.

`PublicNavigation` loads the current header and its active items once per request and resolves each link before rendering. It publishes only the existing locale-aware `frontend.home` route, the existing `activities` and `site-footer` homepage anchors, and validated HTTP or HTTPS URLs. The contact anchor requires visible contact information. Inactive or unavailable parents suppress their full branch. Future internal destinations must be added to the resolver only after the corresponding public route or visible section exists. A missing menu supplies localized Home, Activities and, when available, Contact links. An inactive or empty configured menu suppresses the link list. Navigation changes are visible on the next request.

The shared public navigation list lives in `frontend/partials/header/navigation.blade.php` and is enhanced by `resources/js/frontend/navigation.js`. At widths below 1024px, the menu button controls a scrollable disclosure panel. On desktop the same markup presents a navigation row and dropdowns. Native links and buttons supply keyboard interaction, and Escape returns focus to the appropriate disclosure control. Without JavaScript, the complete list is visible. Branding, languages and contacts continue to come from the Phase 06 layout and settings.

## Phase 09 About Company

The company profile is a singleton seeded at ID 1 and constrained by the database. Explicit Dari, Pashto and English columns follow the settings convention. An administrator can save an incomplete draft. Publication requires an eyebrow, heading, introduction and full description in all three languages and an available primary image file. The standalone About page reuses those existing profile fields and adds translated banner titles/subtitles, principle card headings, image alt text, Why copy, collaboration copy and SEO metadata. It has independent section visibility, allowlisted icon and CTA choices, JSON repeaters for the fixed-page Why checklist and statistics, and optional banner/collaboration media references. General Settings remains the owner of company name, shared description, branding and contact details.

The homepage section, localized About page and About image route require publication and their relevant visibility controls. Navigation editors can select `frontend.about` ahead of publication. Public resolution withholds that destination until the page is available. The About page uses its own canonical and reciprocal language links. The administrator preview displays the saved version in the current backend language using protected media previews. Its existing `backend.about.edit`, `backend.about.update` and `backend.about.preview` routes use `AboutCompanyController` and `UpdateAboutCompanyRequest`; the public image route is `frontend.about.image` and uses `AboutImageController`.

Media writes lock selected rows in ID order and then lock the singleton within a transaction. The primary, secondary, banner and collaboration About image foreign keys restrict deletion, and the media deletion service checks all references regardless of publication status. Uploads use the existing private Media Library, direct image upload field, content validation and protected preview. Public About media requests recheck the visible published and locale-ready section reference. Branding and hero routes continue to authorize their own references.

The editor keeps all standalone content in the existing singleton form, grouped into Banner, Introduction, Mission/Vision/Values, Why, Statistics, Collaboration and SEO sections. Repeaters are simple JSON values, limited and validated by `UpdateAboutCompanyRequest`; icon names and route destinations use fixed allowlists. `resources/views/backend/about/sections/` and `partials/` contain only their local markup, while native repeater behavior lives in `public/assets/backend/js/cms.js` and styling in `public/assets/backend/css/cms.css`. The public page extends the existing frontend layout and reuses its header, footer and shared page-cover. `resources/views/frontend/partials/page-breadcrumb.blade.php` keeps breadcrumb markup shared; the cover partial places the localized title and breadcrumb in one compact content group. Internal covers share 180 px mobile, 224 px tablet and 272 px desktop minimum heights. They grow to fit longer copy. Typography, direction-aware overlay and the gold border are shared. About-only section partials live in `resources/views/frontend/about/sections/`, with public styles in `resources/css/frontend/site.css`. The homepage About partial and hero behavior remain unchanged.

## Shared internal page cover

`resources/views/frontend/partials/page-cover.blade.php` is the only internal page cover markup and is included by `resources/views/frontend/layouts/app.blade.php` for every public content route except the homepage. `resources/css/frontend/site.css` owns its shared sizes, title typography, responsive content growth, image crop, direction-aware navy overlay, transparent breadcrumb styling, focus outline and gold bottom border. `HomeController` supplies localized titles/subtitles, published detail-record titles, hierarchy breadcrumbs and image candidates. Breadcrumb links use existing localized named routes and only published category ancestors.

Cover images resolve in order from the About dedicated banner, the module cover, General Settings' global page cover, and the existing licensed local industry image; the navy surface remains when no valid image is available. Image responses use the selected public setting or About route, recheck availability, and preserve focal points. No product thumbnail is promoted into a banner.

About's existing banner editor retains its translated title/subtitle, visibility, direct upload and focal-point controls. Business Areas and Services reuse their localized section content and add subtitle visibility switches in their existing editors. Contact reuses the localized General Settings content and adds subtitle visibility. Products adds localized listing cover title/subtitle settings. General Settings → Branding manages the global and module cover images through the shared multipart upload and protected media preview; media metadata includes localized alt text and focal-point editing.

Standalone presentation fields are added by `2026_12_16_000000_add_standalone_about_presentation_fields_to_about_companies_table`; translated image alt text is added by `2026_12_16_000100_add_about_image_alt_text_to_about_companies_table`. Both migrations are additive and deliberately refuse rollback that would discard saved content. They were applied to the verified local `asoudanegar` schema after encrypted backups, and the existing About row was verified unchanged. Database-backed tests were not run in this phase; the dedicated test schema was not used.

## Business area publication and delivery

Business areas have explicit Dari, Pashto and English title, summary, description and slug columns. A nullable unique index per slug locale permits incomplete drafts. The publication request requires all translations and a primary image. Media records are checked while locked before saving, and files must exist before publication. Both image references use restrictive deletion rules.

Section headings and introductions live on the existing settings singleton. The module owns their validation and editor. Public area queries filter published records and use display order followed by ID for stable ordering. The homepage additionally filters by homepage visibility. Public details resolve the exact slug in the active locale and use the other saved slugs for language links and hreflang. The public image endpoint requires a published reference independently of homepage visibility.

The detail page reuses the shared page cover and the existing localized title, summary, description, primary and secondary media references. `HomeController` provides an ordered list of published localized destinations for the current-area sidebar, and only exposes the existing settings-backed collaboration section when its locale is ready. The contact card uses existing global phone and email settings. The editor remains the existing Business Areas CRUD form; this presentation adds no schema or gallery structure. Detail markup is split between `resources/views/frontend/pages/business-areas/partials/detail-main.blade.php` and `resources/views/frontend/pages/business-areas/partials/detail-sidebar.blade.php`, with its scoped layout in `resources/css/frontend/site.css`.

### Public footer

The shared public shell uses the General Settings singleton for branding, localized company introduction, contact details and social links. Footer settings add optional localized headings and copyright text, plus four column visibility flags. The year comes from the application clock. The existing menu location and item hierarchy support footer quick links and allowlisted destinations.

`HomeController` assembles footer data before rendering Blade. It uses the published and ordered scopes for business areas and services, with each detail link built from the current locale’s slug. The existing branding endpoint serves selected media. An empty or disabled column is omitted on the next request.

## Direct image uploads in admin forms

Use the shared `backend.components.image-upload` partial and multipart forms with the existing CMS script. Content requests validate each upload with the same raster rules as the Media Library. The write creates media rows and attaches their IDs in a single database transaction. If the write rolls back, the service removes new files written for that transaction. Unchanged references survive ordinary edits. Removal and replacement change references and leave existing media available for central management. Current restrictive foreign keys and published-reference delivery rules also apply to directly uploaded files.

The catalog accepts up to 12 gallery images including retained entries. Deployment PHP limits must accommodate the desired combined size of the primary image and gallery. At the current 5 MiB per-image cap, supporting 13 maximum-size files requires a `post_max_size` above 65 MiB to allow multipart overhead, and `max_file_uploads` of at least 13.

## Independent Business Areas listing presentation

The listing extends `resources/views/frontend/layouts/app.blade.php`, which supplies the shared header, `resources/views/frontend/partials/page-cover.blade.php`, breadcrumb, and footer. The page at `resources/views/frontend/pages/business-areas/index.blade.php` includes section partials for the introduction, listing, collaboration, and activity card. Controllers provide the ready section flags, settings, and published/ordered/paginated Business Areas; Blade contains no database queries. The homepage carousel and Business Area detail templates remain outside the listing redesign.

The existing backend Business Areas page composes section partials under `resources/views/backend/business-areas/sections/`, using shared localized fields and direct upload controls. It manages 33 localized presentation values, two optional section visibility flags, two image references, and two allowlisted collaboration destinations on the existing settings singleton. Shared MediaService upload, deletion reference checks, focal-point behavior, and public image authorization remain in use.

Migration `2026_12_16_000300_add_business_areas_listing_presentation_to_settings_table` is applied to local MariaDB `asoudanegar`. It adds 39 settings fields and changes the three existing localized address columns from nullable `VARCHAR(255)` to nullable `TEXT`, retaining values and collation to make room under MariaDB's row-size limit. The encrypted backup was decrypted successfully; post-migration hashes for pre-existing settings fields, Business Areas, and media match the baseline. The image foreign keys use `RESTRICT`; the testing database was not modified.
