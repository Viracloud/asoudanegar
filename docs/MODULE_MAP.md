# Module map

## Database ownership

| Data | Owner |
|---|---|
| Site-wide configuration and previously stored page fields | Existing `Setting` model and `settings` singleton. New fields here must be site-wide. |
| Page-specific content and presentation | The matching domain table and model, such as `AboutCompany` and `about_companies` for About. Add a dedicated table only when new persistence is needed and no existing domain fits. |

See the [database responsibility policy](PROJECT_ARCHITECTURE.md#database-responsibility-separation) for schema and validation rules.

## Phase 04 localization

| Surface | Entry point | Implementation |
|---|---|---|
| Locale resolution | Web middleware | `config/locales.php`, `bootstrap/app.php`, `app/Http/Middleware/SetLocale.php` |
| Homepage | `frontend.root`, `frontend.home` | `routes/frontend.php`, `resources/views/frontend/home/index.blade.php`, `resources/views/frontend/components/language-selector.blade.php` |
| Public menu pages | `frontend.about`, `frontend.business-areas.*`, `frontend.services.*`, `frontend.products.*`, `frontend.contact` | `resources/views/frontend/about/`, `resources/views/frontend/pages/`, shared `.public-page-heading` and `.public-page-title` styles in `resources/css/frontend/site.css` |
| Admin preference | `backend.locale.update` | `routes/backend.php`, `app/Http/Controllers/Backend/LocaleController.php`, `app/Http/Requests/Backend/UpdateLocaleRequest.php`, `resources/views/backend/layouts/partials/header/language-switcher.blade.php` |
| Operational UI | Existing Arefin and Breeze routes | `lang/{fa,ps,en}/`, backend layouts and navigation, Breeze auth and profile views, `public/assets/backend/css/admin.css` |
| Afghan Dari terminology | Public and administrator interface copy | [Dari terminology standard](DARI_TERMINOLOGY.md), `lang/fa/`, shared validation catalogs and framework messages |
| Shared admin form design | Existing backend create, edit and singleton update screens | `resources/views/backend/components/form-heading.blade.php`, `cms-field.blade.php`, `localized-fields.blade.php`, `localized-content-fields.blade.php`; scoped `.admin-form` styles in `public/assets/backend/css/admin.css` and language-tab behavior in `public/assets/backend/js/cms.js` |
| Verification | Dedicated MariaDB and loopback browser | `phpunit.xml`, `tests/TestCase.php`, `tests/Support/MariaDbTestDatabase.php`, `tests/Feature/Frontend/LocalizationTest.php`, `tests/Integration/AdministratorMigrationTest.php` |

Phase 04 verification passed on the dedicated local MariaDB schema with 69 Pest tests and 868 assertions. Chrome verified 57 page views in three languages and four widths. See SESSION_HANDOVER.md for build, middleware, and fixture results.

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


## Phase 02 implementation

| Module | Routes | Controllers and requests | Data and authorization | Views | Tests | Status |
|---|---|---|---|---|---|---|
| Admin access | backend.dashboard, dashboard | Backend/DashboardController, compatibility closure in routes/web.php | User, users.is_admin, access-admin Gate, auth/can/verified middleware | backend/dashboard/index.blade.php | Feature/Backend/AdminAccessTest, Feature/Frontend/DashboardRedirectTest | Implemented and verified in SQLite |
| Provisioning | Local Artisan admin:create | app/Console/Commands/CreateAdmin.php | Explicit administrator assignment, unique email, hashed password, initially unverified | None | Feature/Backend/CreateAdminCommandTest | Implemented and tested with isolated fixtures |
| Public and Breeze access | frontend.home, existing account routes, registration removed | routes/frontend.php, routes/auth.php, existing auth controllers and ProfileController | MustVerifyEmail, signed URLs, throttle, administrator self-deletion and email-change restrictions | welcome and existing Breeze views | Feature/Auth/RegistrationTest and EmailVerificationTest, existing account regressions | Implemented and verified in SQLite |

## Phase 02-B account lifecycle

| Module | Routes | Enforcement | Interface | Regression coverage |
|---|---|---|---|---|
| Administrator profile | profile.edit, profile.update, profile.destroy, password.update | ProfileController uses the existing administrator gate and email verification to select the admin presentation. ProfileUpdateRequest rejects changed administrator email. ProfileController rejects administrator deletion with 403 before password validation. | Verified administrators use `backend/profile/edit.blade.php` with the shared admin layout. The existing Breeze profile remains available to unverified administrators with the same account controls. | `Feature/Backend/AdminAccessTest` covers presentation, verified and unverified requests, forged changes, name updates and password feedback. |
| Ordinary profile | profile.update, profile.destroy | Existing email validation and verification revocation, password confirmation for deletion, and cookie/session invalidation. | Existing Breeze profile controls. | Feature/ProfileTest includes replay of a remember-me cookie after deletion. |

## Phase 03 admin presentation

| Module | Routes | Views and assets | Coverage |
|---|---|---|---|
| Admin dashboard | backend.dashboard | backend/layouts/app, backend/layouts/partials, backend/dashboard/index, backend/components/dashboard-card; local Bootstrap, Arefin CSS and application CSS/JS | AdminAccessTest covers protected rendering, escaped identity, current navigation, profile access, CSRF form and logout |
| Account presentation | login, password.request, password.reset, verification.notice, password.confirm | Existing Breeze auth forms and guest layout; official logo; existing Vite/Tailwind | Existing auth tests and branded login regression with no registration link |

The protected backend route and Breeze profile restrictions remain in place. Future destinations are documented in ADMIN_TEMPLATE_MAP.md.

## Phase 03 final acceptance

The backend presentation and branded Breeze account pages passed the isolated Chrome viewport matrix. Final automated evidence: 54 Pest tests and 239 assertions with no failures, errors or skips. Phase 04 local development is ready for owner approval. See SESSION_HANDOVER.md for the remaining release gates.

## Phase 05 general settings and media

| Module | Named routes | Controllers and requests | Models, storage and authorization | Views, assets and verification |
|---|---|---|---|---|
| General Settings | `backend.settings.edit`, `backend.settings.update` | `Backend/SettingController`, `Backend/UpdateSettingRequest` | `Setting` and `settings`, fixed key 1, restrictive logo and favicon references, existing verified admin gate | `backend/settings/edit`, shared multilingual fields and direct image upload, `public/assets/backend/{css,js}/cms.*`, `SettingsAndMediaTest` |
| Media Library | `backend.media.index`, `store`, `edit`, `update`, `preview`, `destroy` | `Backend/MediaController`, `Backend/SaveMediaRequest`, `MediaService` | `Media` and `media`, private Laravel Storage disk, existing verified admin gate and `MediaPolicy` | `backend/media`, `lang/{fa,ps,en}/cms.php`, `SettingsAndMediaTest` |
| Public branding | `frontend.home`, `frontend.branding.image` | `Frontend/HomeController`, `Frontend/BrandImageController` | `Setting::current()`, selected logo and favicon | `frontend/home/index`, `frontend/partials/footer/index`, `SettingsAndMediaTest`, `LocalizationTest` |

The additive Phase 05 migrations are `2026_12_03_000000_create_media_table` and `2026_12_03_000001_create_settings_table`.

## Phase 06 public design foundation

| Module | Routes and controllers | Views and assets | Data, verification, and status |
|---|---|---|---|
| Public layout and homepage | `frontend.root`, `frontend.home`, `Frontend/HomeController` | `frontend/layouts/app`, `frontend/partials/{header,footer,seo}`, `frontend/home/index`, `resources/css/frontend/site.css` | Shared containers use explicit viewport-relative width and max-width sizing. Localized content remains within the reading viewport. The activities track shows one complete card below 1024 px and fits three at desktop widths. `DesignFoundationTest` and `LocalizationTest`. |
| Frontend components | Used by the public layout and homepage | `frontend/components` contains container, button, responsive-image, section-heading, information-card, language-selector, form-field, and empty-state | Registered under `x-site::`. Homepage, locale, and validation markup covered. |
| Public brand media | `frontend.branding.image`, `Frontend/BrandImageController` | `frontend/partials/header/index`, `frontend/partials/seo/meta`, `public/assets/frontend/images` | Existing settings relations and private media delivery. `DesignFoundationTest` and `SettingsAndMediaTest`. No schema changes. |

## Phase 07 dynamic header and menus

The public language dropdown centers all option labels. Each option retains its locale's text direction and destination.

| Module | Routes and controllers | Data and authorization | Interface and verification |
|---|---|---|---|
| Navigation menus | `backend.menus.*`, `Backend/MenuController`, `Backend/SaveMenuRequest` | `Menu`, `menus`, unique identifier and header placement, `MenuPolicy` and verified administrator group | `backend/menus/{index,edit}`, `lang/{fa,ps,en}/navigation.php`, `NavigationTest` |
| Menu items | `backend.menus.items.*`, `Backend/MenuItemController`, `Backend/SaveMenuItemRequest` | `MenuItem`, `menu_items`, scoped binding, restrictive same-menu parent constraint, transactional `MenuEditor` | `backend/menus/item`, localized fields, parent selector for submenus, aligned status/CTA columns, view/edit/delete actions, responsive RTL/LTR rows and safe deletion in `NavigationTest` |
| Public header | Shared public layout, `Frontend/HomeController`, `PublicNavigation` | The compact top bar displays contact links opposite the language selector and social icons. Contact links and the language selector label use small, regular-weight text. The top bar scrolls away and the main navigation stays at the top of the viewport. Keyboard focus inside the top bar reveals it. Social icons use existing General Settings links where available. The main row contains the logo and ordered CMS navigation. Both rows follow locale direction. | `frontend/partials/header`, `frontend/components/language-selector`, `resources/js/frontend/navigation.js`, `resources/css/frontend/site.css`, `NavigationTest`, browser verification |

Additive migrations: `2026_12_03_000002_create_menus_table` and `2026_12_03_000003_create_menu_items_table`.

## Phase 08 hero and slider

| Module | Routes and controllers | Data and authorization | Interface and verification |
|---|---|---|---|
| Slides | `backend.slides.*`, `Backend/HeroSlideController`, `Backend/SaveHeroSlideRequest` | `HeroSlide`, `hero_slides`, `HeroSlidePolicy`, existing verified administrator group, transactional `HeroSlideEditor`, allowlisted `RichTextSanitizer` | `backend/slides/{index,preview,edit}`, shared language tabs and direct image upload, independent subtitle and description visibility per slide, local TinyMCE description editor, `lang/{fa,ps,en}/hero.php`, `HeroSlideTest`, `HeroPublicationTest` |
| Playback | `backend.slides.playback`, `Backend/UpdateHeroPlaybackRequest` | `settings.hero_autoplay` and `settings.hero_interval`, existing verified administrator group | `backend/slides/index`, `HeroSlideTest` |
| Public hero | `frontend.home`, `Frontend/HomeController`, `PublicHero` | Published slides follow CMS order and use localized CTAs. The compact hero uses numbered controls at the trailing edge on desktop and beneath the image on mobile. Slide changes wait for image decoding. The opening and subsequent slides reveal the headline and rich-text description by grapheme, then fade in the buttons. The text stays in its final layout and reduced motion skips the effects. The existing CMS-controlled navy overlay keeps white text readable on bright photos in every environment. | `frontend/home/sections/hero`, responsive image component, frontend hero JavaScript and CSS, `HeroSlideTest` and loopback Chrome |
| Hero media | `frontend.hero.image`, `Frontend/HeroImageController`, `MediaService` | A published hero reference authorizes delivery. The optional English image is available through the English route and replaces both shared crops in English. All image references restrict deletion, including on drafts. | Private media disk, existing admin preview endpoint, `HeroSlideTest`. English mirrors the shared images when the English image is absent or unavailable. |

Additive migrations include `2026_12_03_000004_create_hero_slides_table`, `2026_12_03_000005_add_hero_playback_to_settings_table`, `2026_12_10_000000_change_hero_slide_descriptions_to_text` and `2026_12_17_000000_add_hero_slide_visibility_and_english_image`.

## Phase 09 About Company

| Module | Routes and controllers | Data and authorization | Interface and verification |
|---|---|---|---|
| Company profile editor | `backend.about.{edit,update,preview}`, `Backend/AboutCompanyController`, `Backend/UpdateAboutCompanyRequest` | `AboutCompany`, `about_companies`, `AboutCompanyPolicy` and the verified administrator route group; explicit writable fields, allowlisted icons and CTA routes | `resources/views/backend/about/edit.blade.php`, `sections/{banner,introduction,mission-vision-values,why,statistics,collaboration,seo}.blade.php`, `partials/{why-item,statistic-item}.blade.php`; shared language tabs and direct image upload; `public/assets/backend/{css/cms.css,js/cms.js}` |
| Homepage About and standalone About page | `frontend.home`, `frontend.about`, `Frontend/HomeController`, `PublicNavigation` | Published and visible singleton; the homepage section retains its existing fields and behavior. The standalone page resolves localized banner, introduction, principles, optional Why, statistics, collaboration and SEO content independently. Optional sections require visible, valid localized content. | Homepage `resources/views/frontend/home/sections/about.blade.php`; standalone `resources/views/frontend/about/index.blade.php` and `sections/{introduction,mission-vision-values,why,statistics,collaboration}.blade.php`; shared `frontend/layouts/app`, `frontend/partials/page-cover` and `frontend/partials/page-breadcrumb`; shared cover styling in `resources/css/frontend/site.css`; `lang/{fa,ps,en}/about.php`; `tests/Feature/Backend/AboutCompanyTest.php` |
| About images | Existing `frontend.about.image`, `Frontend/AboutImageController`, `MediaService` | Private Media Library uploads for primary, secondary, banner and collaboration images; restrictive foreign keys protect drafts and published references. Public delivery rechecks the published, visible, locale-ready section reference. | `resources/views/frontend/about/image.blade.php`, `icon.blade.php`; protected administrator media previews |

The standalone page reuses existing localized company introduction, description, mission, vision, values, primary and secondary images, CTA, and public media workflow. Additive migrations `2026_12_16_000000_add_standalone_about_presentation_fields_to_about_companies_table.php` and `2026_12_16_000100_add_about_image_alt_text_to_about_companies_table.php` add translated banner, principle-title, Why, collaboration and SEO fields; image alt text; JSON repeaters for Why items and About statistics; section and item visibility; allowlisted icons and CTA destinations; and two restrictive media references. Repeater content stays in JSON because it is small, fixed-page presentation data with no independent lifecycle or query needs. Optional Why, statistics and collaboration sections remain hidden until configured with approved content. The two migrations were applied additively to the verified local development schema after encrypted backups; the existing About record was checked for preservation. The focused feature suite was attempted but the test harness stopped before database access because the dedicated test password is unavailable; no database-backed tests ran.

The homepage section, localized About page and About image route require publication and visibility as applicable. The existing administrator preview and protected media preview remain in use. All full pages continue to extend the existing shared layouts; About-specific section partials contain only their own markup.

Migration `database/migrations/2026_12_11_000000_add_homepage_presentation_fields_to_about_companies_table.php` added the existing homepage-only translated panels, checklist, statistic, and overlay fields. The homepage About section was not redesigned in this phase.

Additive migration `2026_12_04_000000_create_about_companies_table` seeds an empty draft at ID 1.

## Phase 10 Business Areas

| Module | Routes and controllers | Data and authorization | Interface and verification |
|---|---|---|---|
| Business area records | backend.business-areas resource routes, BusinessAreaController, SaveBusinessAreaRequest | BusinessArea, business_areas, BusinessAreaPolicy, verified administrator middleware | Searchable paginated list, localized editor, authenticated preview, confirmed deletion, shared direct image upload, BusinessAreaTest |
| Section copy | backend.business-areas.section, UpdateBusinessAreaSectionRequest | Localized headings and introductions on the existing settings singleton | Business area index section form |
| Public activities | frontend.home and frontend.business-areas.index/show, HomeController, PublicNavigation | Published records only, order then ID, independent homepage toggle, localized canonical and alternate URLs | Homepage photo carousel with scroll snap, native swipe, keyboard controls and indicators via `activities-slider.js`. The full-width photo captions stack the title, summary, and action, with a backdrop sized to the caption and aligned desktop actions. Listing and `BusinessAreaTest`; the redesigned detail uses the shared cover, localized content, responsive 70/30 main/sidebar layout, current-area navigation and optional existing collaboration content |
| Detail presentation | frontend.business-areas.show, HomeController | Existing title, summary, description, primary/secondary media, published status and localized slugs; sidebar data is published-only | `frontend/pages/business-areas/show.blade.php`, `partials/detail-main.blade.php`, `partials/detail-sidebar.blade.php`, shared image and collaboration partials; no new database fields or gallery table; focused `BusinessAreaDetailTest` |
| Images | frontend.business-areas.image, BusinessAreaImageController, MediaService | Restrictive media references and synchronized validation protect draft and published records. Published references authorize public delivery. | Private media disk and protected administrator preview |

Additive migration: 2026_12_04_000001_create_business_areas_table. No automatic content seed.

## Phase 11 Services

| Module | Routes and classes | Data and authorization | Views and verification |
|---|---|---|---|
| Services editor and preview | `backend.services.*`, `Backend/ServiceController`, `SaveServiceRequest`, `UpdateServiceSectionRequest` | `Service`, `ServicePolicy`, verified administrator gate, language-specific unique slugs, display order and homepage flag | `backend/services`, shared localized fields, direct image upload and CMS assets, `ServiceTest` |
| Services on the public site | `frontend.home`, `frontend.services.index/show/image`, `HomeController`, `ServiceImageController`, `PublicNavigation` | Published service lookup, local slug and language alternates, optional contact CTA, homepage visibility independent of listing | `frontend/home/sections/services`, `frontend/pages/services`, shared pagination, `site.css`, Chrome and `ServiceTest` |
| Service detail | `frontend.services.show`, `HomeController::service` | Localized service title, summary, description, primary media and optional contact button. Sidebar uses the current locale's published service slugs in display order, then ID. | `frontend/pages/services/show` and `partials/detail-{main,sidebar}`, shared page-cover, breadcrumb, service image partial and detail styles in `site.css` |
| Schema and media | `2026_12_04_000002_create_services_table`, `MediaService` | Independent services table, localized TEXT descriptions and section copy, restricted image foreign key, public delivery requires a published service reference | Guarded MariaDB refresh, development migration and media protection coverage |

## Phase 12 Product Catalog

| Module | Routes and classes | Data and authorization | Views and verification |
|---|---|---|---|
| Categories | `backend.product-categories.*`, `Backend/ProductCategoryController`, `SaveCatalogRequest` | `ProductCategory`, `ProductCategoryPolicy`, verified administrators. Products restrict category deletion, including drafts. | `backend/catalog/{index,category-preview,edit}`, aligned view/edit/confirmed-delete row actions, `ProductCatalogTest` |
| Products | `backend.products.*`, `Backend/ProductController`, `SaveCatalogRequest`, `CatalogEditor` | `Product`, `ProductPolicy`, verified administrators. Private preview and atomic record and gallery writes. | `backend/catalog`, shared direct image upload and localized editor, `ProductCatalogTest` |
| Public catalog | `frontend.home`, `frontend.products.index/show`, `HomeController`, `PublicNavigation` | Published products in published categories. Localized category slugs and name search, featured precedence on the homepage and display order within each group. | `frontend/home/sections/products`, `frontend/pages/products`, shared product card and pagination, `site.css` |
| Products listing filters | `frontend.products.index`, `HomeController::products`, `Product::scopeSearch` | GET filters search all three name translations within the selected published category. Pagination carries active filters. The language selector keeps the search and maps the category slug to the target locale. | `frontend/pages/products/index`, shared catalog cover followed by the filter form, localized total and compact category context, shared product cards and pagination, `ProductCatalogTest` |
| Schema and media | `2026_12_04_000003_create_product_catalog_tables`, `frontend.products.image`, `CatalogImageController`, `MediaService` | `product_categories`, `products`, `product_gallery`. Per-language unique slugs and restrictive media references, including images used by drafts. Public image delivery checks current publication. | Guarded MariaDB refresh, development migration, media delivery tests and loopback Chrome |

## Phase 13 Quality and Commitments

| Module | Routes and classes | Data and authorization | Views and verification |
|---|---|---|---|
| Quality section and items | `backend.quality.*`, `QualityController`, `QualityCommitmentPolicy`, `SaveQualityCommitmentRequest`, `UpdateQualitySectionRequest` | Verified administrators, localized settings and ordered items, optional library image, private preview, complete translations on publication | `backend/quality` separates homepage settings and the item list. The item form groups translations, direct upload, conditional certificate evidence and publication. `QualityTest` covers rendering and publication. |
| Public quality section | `frontend.home#quality`, `frontend.quality.image`, `QualityImageController`, `PublicNavigation` | Visible section and published items with evidence and approval required for certificates. Evidence references remain private. Public image authorization follows current visibility. | `frontend/home/sections/quality`, `site.css`, `QualityTest` |
| Public content previews | Existing localized homepage, catalog, services, Business Areas and About routes | Saved localized summaries take priority. Cards link to complete detail pages, and quality descriptions expand in place. | `frontend/components/content-preview`, existing card partials, `site.css`, and `lang/{fa,ps,en}/frontend.php` |
| Homepage typography and actions | `frontend.home` and its shared pre-footer collaboration form | Homepage headings, previews, and actions use a consistent type scale. Card titles retain two-line previews and card summaries retain three lines. Actions use navy, outlined navy, or gold on carousel photos. | `frontend/home/sections`, shared button and product card components, `frontend/partials/footer/follow-up`, and `site.css` |
| Schema and media | `2026_12_04_000004_create_quality_commitments_table`, `MediaService` | Nullable TEXT translations, settings columns, ordered publication index and restrictive media foreign key. No seeded claims or credentials. | Guarded MariaDB refresh and media protection tests |

## Phase 14 Contact and Inquiries

| Module | Routes and classes | Data and authorization | Views and verification |
|---|---|---|---|
| Contact content | backend.settings.edit/update, UpdateSettingRequest, Setting | Localized cards display configured address, phone, email, website and social links. The location card links to the map when an administrator confirms a supported HTTPS URL. | General Settings, `frontend/pages/contact/information.blade.php`, shared contact and social icons |
| Public inquiry form | frontend.contact, frontend.contact.store, StoreInquiryRequest, Frontend/ContactController | Localized guest form beside the contact cards on desktop and below them on mobile. Ordinary validation errors preserve bounded input in encrypted session flash for one uncached render. Honeypot and attachment failures discard input. CSRF and the shared five-attempts-per-minute throttle apply. Submission is stored before optional company email notification. | `frontend/pages/contact/form.blade.php`, `site.css`, `ContactTest` |
| Pre-footer follow-up | frontend.contact.email, StoreInquiryRequest, Frontend/ContactController | Guests submit one email address. The existing inbox stores it as an unread inquiry with a localized follow-up subject and message. Both forms share CSRF, throttling, the honeypot and attachment rejection. | frontend/partials/footer/follow-up, lang/{fa,ps,en}/footer.php, site.css, ContactTest. The compact public card groups the email field with its button and stacks the controls on phones. |
| Email form management | backend.email-form.edit/update, EmailFormController, UpdateEmailFormRequest, InquiryPolicy | One administrator screen edits the localized heading, description and button, and lists email-only inquiries from the existing inbox. Private responses are not cached. | backend/email-form/edit, sidebar, ContactTest and FooterTest |
| Homepage updates | frontend.home, Frontend/HomeController | Up to three of the newest records from the published activities, services and products displayed on the homepage. Cards use the record's category, last update date, existing media and localized detail link. | frontend/home/sections/updates, lang/{fa,ps,en}/updates.php, ContactTest and loopback Chrome |
| Private inquiry inbox | backend.inquiries.*, Backend/InquiryController, InquiryPolicy | Verified administrator access, search by name/email/subject, pagination by newest ID, explicit read/unread and confirmed permanent deletion. Private responses disable caching. | backend/inquiries, ContactTest |
| Schema | 2026_12_05_000000_add_contact_settings_and_create_inquiries_table | Nullable localized settings, disabled map confirmation and alerts by default, separate inquiries table with no user-account requirement. No seeded inquiries. | Guarded MariaDB refresh and preserved development record counts |

## Shared admin row actions

Catalog products/categories, slides, business areas, services, quality items, media, inquiries and navigation menus use the shared `backend.components.row-actions` partial for aligned, accessible view/edit/delete icons where the resource supports each operation. Destructive icons open the resource's existing confirmation form; menu deletion stays disabled while items exist. Inquiry records are read-only, so their rows expose view and delete only. Menu item rows retain their specialized preview behavior and two-level hierarchy.

### Phase 15 — Dynamic footer

| Surface | Existing entry point | Data and checks |
| --- | --- | --- |
| Footer headings, visibility and copyright | `backend.settings.edit`, `backend.settings.update` | General Settings → Footer. The email form editor is linked from the Footer tab and the sidebar. Company introduction, logo, address, contact and social values come from the existing settings tabs. |
| Quick links | `backend.menus.*`, `backend.menus.items.*` | Choose the Footer location. The existing hierarchy, sort order, active flags and destination validation apply. Legal links can be entered as verified external URLs. |
| Public footer | `frontend/partials/footer`, `Frontend/HomeController`, `PublicNavigation`, `resources/css/frontend/site.css` | Responsive company and navigation columns. Social icons appear under the company introduction and link only to configured destinations. The business links show up to four published areas and services in CMS order. Contact information is excluded from the footer. The bottom row centers the copyright and guest login. Regression coverage is in `FooterTest`. |

## Localized company logo

| Module | Routes and handlers | Data and access | Views, assets and tests |
|---|---|---|---|
| Logo settings | `backend.settings.edit`, `backend.settings.update`, `SettingController`, `UpdateSettingRequest` | Existing settings singleton, verified administrator gate, four optional restrictive media references in `2026_12_05_000002_add_localized_logos_to_settings` | General Settings Branding tab, shared direct image upload, `SettingsAndMediaTest` |
| Localized branding | `frontend.branding.image`, `BrandImageController`, `HomeController`, layout composer in `AppServiceProvider` | Only the selected public brand media for the route locale, with bundled English and shared Dari/Pashto assets as the final fallback | Public header, mobile navigation and footer, Breeze guest layout, Arefin sidebar, `DesignFoundationTest`, `AdminAccessTest` |

## Shared dynamic page covers

`resources/views/frontend/partials/page-cover.blade.php` is the single cover partial; `resources/views/frontend/layouts/app.blade.php` renders it on About, Contact, Business Areas list/detail, Services list/detail, Products list/category-filter/detail, and excludes the homepage. `HomeController` passes the localized title, optional subtitle, image/focal point and localized breadcrumb hierarchy. A visible H1 and semantic shared breadcrumb are inside the cover. The shared `resources/css/frontend/site.css` sets the compact responsive minimum heights. Current records supply detail titles; category links only appear for published categories.

General Settings → Branding directly uploads the global cover (`settings.page_cover_id`) and module covers (`business_areas_cover_id`, `services_cover_id`, `products_cover_id`, `contact_cover_id`) through `backend.components.image-upload`. About keeps its dedicated banner image and localized content in the existing About editor. Business Areas and Services use their existing section settings/editor with subtitle visibility flags. Contact uses the existing localized contact fields plus a visibility flag. Products listing title/subtitle fields are in General Settings → Pages. `frontend.branding.image` exposes only the selected, referenced cover kinds, with availability rechecked by `MediaService`; focal points are edited in the protected Media Library. Fallback is module, global, existing licensed local industry image, then solid navy. Product thumbnails are not used as covers. Additive schema changes are in `database/migrations/2026_12_16_000200_add_internal_page_cover_settings_to_settings_table.php`; they were applied to verified local MariaDB schema `asoudanegar` after a round-trip-verified encrypted backup at `storage/app/private/asoudanegar-before-internal-covers-20261216-163820-07f2601c.sql.enc`. The settings row and media count were preserved, all four cover foreign keys point to `media` with `RESTRICT`, and `asoudanegar_testing` was not migrated. The older unrelated hero description migration remains pending. `SettingsAndMediaTest` and `InternalPageCoverTest` cover upload, rendering, hierarchy and reference protection.

## Company brochure download

| Surface | Routes and handlers | Data, access and storage | Views and verification |
|---|---|---|---|
| Public download | `frontend.brochure.download`, `Frontend\\BrochureController` | Localized URL, PDF delivered as an attachment from private media storage; path restricted to UUID-named brochure files | Public header download button, Dari/Pashto/English navigation labels |
| Admin upload | `backend.settings.edit`, `backend.settings.update`, `Backend\\SettingController`, `UpdateSettingRequest` | Existing settings singleton, `brochure_path` in `2026_12_12_000000_add_brochure_to_settings_table`; verified administrator gate, PDF MIME/extension/size validation, replacement and removal | General Settings Branding tab, private `media` disk |

## Direct image uploads

| Forms | Image fields | Shared implementation |
|---|---|---|
| General Settings | Default logo, English and shared Dari/Pashto logos and dark variants, favicon, global and module cover photos | `ContentImageRequest`, `MediaService`, `backend.components.image-upload` |
| Hero, About Company and Business Areas | Desktop and mobile hero images, primary and secondary content images | Existing media references, module editors and publication rules |
| Services, Product Categories, Products, Quality and Certificates | Service and category images, product primary image and gallery, quality and certificate images | Existing media references, with up to 12 ordered product gallery entries |

`DirectImageUploadTest` covers the admin routes, existing references, draft privacy, gallery changes, invalid files and rollback.

## Local design preview content

| Purpose | Entry point | Guardrails and data |
|---|---|---|
| Populate implemented public sections for local design review | `Database\Seeders\LocalDesignPreviewSeeder`, run with `php artisan db:seed --class=LocalDesignPreviewSeeder` | Local environment only; uncached MySQL configuration and live MariaDB identity must match `127.0.0.1:3306/asoudanegar`; missing required tables stop the run. Seed text is explicitly marked as unverified design-preview content. Existing non-empty localized settings and About content are preserved. |
| Preview imagery and sample sections | Existing industry reference plus three owner-supplied product preview images stored through `MediaService` on the private media disk; existing models and public publication scopes | Three extra localized sample products are clearly labelled as fictional and have no dosage or manufacturer claims. No external asset, real contact details, inquiry, account, partner or credential is seeded. Use only before local review and replace/remove preview entries before production. |

### Business Areas listing presentation (Phase 10 continuation)

The independent listing uses the existing frontend layout and the shared page-cover, breadcrumb, header, and footer. Its sections and card partials are under `resources/views/frontend/pages/business-areas/`. The current published query keeps ordering and 12-item pagination. The existing Business Areas editor at `resources/views/backend/business-areas/index.blade.php` manages cover copy, localized listing headings/descriptions, optional introduction and collaboration copy, visibility switches, CTA destinations, and direct image uploads through shared language tabs and `backend.components.image-upload`. Individual area CRUD, publication and ordering stay in the same module; cover image and SEO management link to existing General Settings.

Migration `2026_12_16_000300_add_business_areas_listing_presentation_to_settings_table.php` adds 33 localized text columns, two visibility flags, two restrictive media references and two CTA destination fields on `settings`. It also widens the existing Dari, Pashto and English address columns to nullable `TEXT` with values and collation preserved to avoid MariaDB row-size limits. It is applied in batch 22 on local `asoudanegar`. The encrypted pre-migration dump and baseline are under `storage/app/private/`; row hashes and application table counts were verified after migration.

## Public language selector and floating WhatsApp contact

The shared public header uses `frontend/components/language-selector.blade.php` with the existing locale-specific route parameters from `HomeController`. The public layout reads the validated WhatsApp URL from the existing site context. General Settings → Contact manages `settings.whatsapp` and `settings.whatsapp_floating_visible` through the existing protected settings form and `UpdateSettingRequest`. Migration `2026_12_21_000001_add_whatsapp_floating_visibility_to_settings_table.php` adds only the visibility flag. The public stylesheet owns responsive sizing and fixed placement.

The floating WhatsApp contact is 48 px on desktop and 44 px on mobile. The shared footer social list excludes WhatsApp.

At mobile widths, the public topbar uses a compact two-column grid with contact links and the three language options on one row.

The pre-footer email follow-up form uses compact heading and description typography in the shared public stylesheet, with a wider copy column on desktop.

The public site defaults to English via `config/locales.php`. Explicit locale routes and administrator session preferences retain their existing behavior.

Hero overlay opacity remains editable per slide, with direction-aware desktop gradients and a vertical mobile gradient to preserve photograph clarity away from the text.

About Company → Company introduction exposes the homepage image-overlay heading and link label in all three locales, plus the existing allowlisted destination. Saving this form preserves existing homepage-only fields absent from the editor.
