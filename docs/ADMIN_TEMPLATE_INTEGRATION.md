# Admin template extraction contract

Project root: `C:/xampp/htdocs/asoudanegar/`.
Raw template: `resources/views/admin-panel/` (owner supplied; temporary reference only).

## Source inventory
Review the template files, asset dependencies, relative URLs and licenses relevant to the approved work. Identify demo-only files and conflicts with Breeze/Vite. Record the mapping in docs/ADMIN_TEMPLATE_MAP.md and proceed with extraction within the approved phase. If required source files are missing, report their exact paths and continue independent work.

## Approved extraction
Copy only required static assets to `public/assets/backend/` (css/, js/, images/, fonts/, icons/, plugins/ as needed). Preserve vendor dependency subtrees when flattening would break paths. Retain required license notices. Never copy the entire raw directory, demo HTML, PHP, secrets, source maps containing private code, caches or private files into public. Use `public/assets/frontend/` for public-site static assets; keep custom source CSS/JS in resources/css and resources/js with separate entry points when compatible with existing Vite. Avoid duplicate libraries. Uploaded media uses configured Storage disks, not static asset directories.

Convert required template markup to Blade under `resources/views/backend/`: layouts/app.blade.php; partials/header/index.blade.php; partials/sidebar/index.blade.php; partials/footer/index.blade.php; dashboard/index.blade.php; components/ and module folders. Use named routes, asset() or existing Vite helpers, shared includes, sections and stacks. Preserve original visual identity; remove demo content from operational views only. No runtime dependency on admin-panel. Keep raw files unchanged until owner approves archival outside production after verification. Do not delete or move them automatically.

## Integration and acceptance
Preserve Breeze auth routes, controllers, views and dashboard redirect compatibility. Require server-side administrator authorization and obtain explicit approval for material policy changes. Keep admin navigation separate from public CMS menus and link only to authorized, implemented routes. Verify guest and non-admin denial, admin access, logout, authentication regressions, assets, console, mobile sidebar, keyboard behavior, RTL/LTR and independence from raw template files. Require Laravel's public directory as the Apache document root before deployment. Record actual test, build and browser evidence and report blockers. Preserve raw source and obtain explicit approval before archival that risks data loss or moves files outside the workspace.


# Repository-specific V4 overrides (mandatory)
Read docs/REPOSITORY_BASELINE.md before work. Raw template exact path: resources/views/admin-panel/admin_panel_html/. Copy selected assets from its assets/ directory to public/assets/backend/ preserving relative paths (webfonts/, vendor/tinymce/); no raw HTML or nested Git metadata in public. Keep Bootstrap admin and Breeze/Tailwind assets separate. Existing Boost and Pest must be reused, not reinstalled. PHP runtime gate >=8.4.1 for locked test stack. Phase 02 is security/authorization, Phase 03 template integration, Phase 04 localization. Subsequent phases follow updated IMPLEMENTATION_PROMPTS.md. No production CMS access until administrator gate passes. Local snapshot facts are not runtime evidence. Never run composer setup or read .env. Existing CLAUDE.md installation instructions are not authoritative for this project; report conflicts rather than execute them.

## Phase 03 implemented architecture

The admin dashboard uses one Arefin-derived Bootstrap layout, a dashboard card component, and partials for the head, header, sidebar, alerts and scripts. Page CSS and JavaScript use local Blade stacks and never load Breeze bundles on the backend layout. Auth pages share the branded Breeze guest layout and continue to use the existing Vite/Tailwind assets. The backend group's auth, access-admin Gate and verified middleware remain unchanged. The administration sidebar supports logical start edges and local keyboard handling. Language selection remains a future phase.

For isolated browser verification, use the guarded loopback workflow below. Apache public-root and legacy URL checks remain deployment requirements. Review development migrations under the database workflow in AGENTS.md. Confirm the effective server, schema and pending migration impact before applying an approved phase's nondestructive migrations. Use the existing secure verification flow.

## Local browser verification

From the project root, use the loopback development server after development migration and local account prerequisites are satisfied:

```powershell
php artisan serve --host=127.0.0.1 --port=8000
```

Open http://127.0.0.1:8000. If port 8000 is already in use, select an available loopback port and keep the fixture URL and signed redirects consistent. Current fixture verification uses the dedicated MariaDB schema, the same connection safety guard as Pest, and an isolated loopback server with synthetic records and array mail. Use Laravel's signed verification endpoint, then stop the fixture server and remove only its synthetic records. The historical Phase 03 browser checks used a temporary SQLite fixture and a guarded server on port 8001.

This loopback workflow supersedes the earlier Apache prerequisite for isolated local visual verification. It does not address Apache exposure. Apache's public document root, legacy localhost paths and unrelated XAMPP hosts still require verification before release.
