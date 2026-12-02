# Repository baseline — uploaded snapshot
Source: resources(1).zip. Static inspection only; no application code executed and no secrets or database contents read.

- Laravel v13.44.1; Breeze v2.4.2; Boost v2.10.4; Pest v5.3.7; PHPUnit 13.4.7 (composer.lock). PHP >=8.4.1 required by locked PHPUnit; actual CLI and Apache PHP unknown. Do not reinstall or upgrade dependencies automatically.
- package.json declares Vite ^8, Tailwind ^3, Alpine ^3 and Tailwind Vite plugin ^4; inspect actual build compatibility rather than changing dependencies.
- routes/web.php has welcome, dashboard (auth + verified), profile routes and auth.php include. auth.php has public registration GET/POST. User model does not implement MustVerifyEmail and has no administrator field. bootstrap/app.php middleware configuration is empty.
- phpunit.xml specifies testing, SQLite :memory:, array cache/session/mail and sync queue. Verify effective configuration and no external side effects before running tests. Existing tests include registration, verification, password reset, profile and authentication.
- Raw template: resources/views/admin-panel/admin_panel_html/. Ten HTML pages; see ADMIN_TEMPLATE_MAP.md for actual direct asset references.
- Uploaded archive includes sensitive paths; do not read .env, database contents, logs, or nested .git. Do not distribute the uploaded archive in this kit.

## Local baseline commands (PowerShell)
Run from C:/xampp/htdocs/asoudanegar. Inspect results; stop on failure. No composer setup, install, update, key generation, migration or destructive command.
```powershell
Get-Command php, composer, node, npm
php -v
php --ini
php -m
composer --version
composer check-platform-reqs
node -v
npm -v
git status --short
php artisan --version
php artisan route:list --except-vendor
```
Before tests, inspect phpunit.xml, tests/Pest.php, tests/TestCase.php and effective testing configuration without exposing secrets. Confirm SQLite in-memory and no production services. Then `php artisan test`. After approval and dependency inspection, `npm run build` (writes build artifacts). Verify Apache PHP separately locally. Record exact exit codes, counts and blockers. Never bypass platform requirements.

## Security decision gate
Propose minimal administrator authorization (e.g. is_admin boolean default false, not mass assignable; explicit gate and protected route group). Obtain approval before migration or auth edits. Decide whether to disable both public registration endpoints, how to provision first admin without hardcoded credentials, and whether email verification is required. Preserve login/logout/reset and dashboard route compatibility. Test guest, ordinary user, admin, privilege escalation and registration policy. If registration is intentionally disabled, update affected tests explicitly, not by deleting them. No CMS routes until authorization is proven.

## Phase 01 local verification — 2026-12-02

- PHP CLI 8.5.12, Composer 2.10.3, Laravel 13.44.1, Node 26.11.1, npm.cmd 11.20.0. Composer platform check passed. Isolated route listing returned 20 non-vendor routes.
- Pest 5.3.7 full suite: 25 total, 25 passed, 0 failed, 0 skipped, 0 errors, 61 assertions, 2.305 s, exit 0. Ran unchanged code, tests and dependencies in a temporary project copy without any dotenv files or database files. A separate preflight boot proved uncached configuration, SQLite PDO in-memory with no DB URL, array session/cache/mail, and sync queue. RefreshDatabase used the existing migrations only within SQLite memory. The initial dependency-junction attempt returned 1 pass and 24 harness errors because Pest resolved its root to the original dependency tree and failed to apply the feature base class. A physical dependency copy resolved the root mismatch.
- `npm.cmd run build`: Vite 8.4.0, exit 0, 4 modules, 1.58 s, no reported warnings or errors. Output: `public/build/manifest.json` (331 bytes), `assets/app-CXz51HeE.css` (35,616 bytes), `assets/app-Wv_9O73y.js` (54,318 bytes). Browser and Apache HTTP verification remain pending.
- Commands included `composer --no-plugins --no-scripts check-platform-reqs`, `npm.cmd ls --depth=0`, isolated Laravel `route:list --except-vendor`, `php installed/bin/pest --do-not-cache-result --colors=never` in the temporary copy, and `npm.cmd run build`.

## Database baseline

MySQL is the target for development and production. The XAMPP executable reported MariaDB Server 10.11.16 for Win64 using `C:/xampp/mysql/bin/mysqld.exe --no-defaults --version`. This proves the installed binary identity. The live server, effective Laravel development database name and production engine/version were not verified. The process inventory query was denied. No authenticated database connection was attempted. The permitted configuration declares mysql and mariadb connections with utf8mb4, utf8mb4_unicode_ci and a null engine override. The example uses an illustrative database name. Proposed names are asoudanegar and asoudanegar_testing; confirm both before connection changes. Verify the live endpoint via an independently approved read-only check of VERSION() and DATABASE() before selecting the compatibility target. See PROJECT_ARCHITECTURE.md for the integration safety gate.

## Git readiness

Git reported no repository at the workspace. The existing .gitignore covers the named dotenv variants, logs, common caches, vendor, node_modules and Vite output. Before initializing, approve additions for .env.* with !.env.example, local credentials/key and certificate patterns as applicable, bootstrap/cache generated PHP, private storage and runtime storage content while retaining tracked directory markers, SQLite/database files and dumps/backups, and nested .git metadata. Review the raw template as a distinct source inventory. Keep the required reference available locally while excluding demo pages, unused assets, and nested repositories from the future index. Preserve licenses for assets intentionally tracked. After separate approval, initialize a local repository, check ignore rules with git check-ignore, inspect a dry-run stage list and scan it for secrets, archives, runtime data and embedded repositories before staging. Remotes and publishing require separate authorization.

## Proposed Apache configuration

The existing localhost virtual host uses C:/xampp/htdocs. Apply the following under separate approval. Place the new named host after the existing localhost default, keep unrelated hosts unchanged, and make sure mod_rewrite is loaded and the vhosts include is active.

```apache
<VirtualHost *:80>
    ServerName asoudanegar.test
    DocumentRoot "C:/xampp/htdocs/asoudanegar/public"

    <Directory "C:/xampp/htdocs/asoudanegar/public">
        Options -Indexes +FollowSymLinks
        AllowOverride FileInfo Options
        Require local
    </Directory>
</VirtualHost>
```

Add the following inside the existing localhost virtual host. Also protect any other vhost or alias that maps the same project path.

```apache
<Directory "C:/xampp/htdocs/asoudanegar">
    AllowOverride None
    Require all denied
</Directory>
```

Add `127.0.0.1 asoudanegar.test` to the Windows hosts file after approval. Check Apache configuration with `httpd.exe -t`, vhost selection with `httpd.exe -S`, and mod_rewrite with `httpd.exe -M`. After an approved reload, use HTTP status-only checks for /, /login, /up, a built asset, /resources/, /storage/logs/, /.git/, and /.env on the named host. Verify /asoudanegar/ and sensitive paths return 403 or 404 on localhost. Confirm other XAMPP sites still resolve, including fartak.localhost. A first-vhost change can redirect unknown hosts, and applying the deny rule globally can block the new public host. No Apache or hosts changes were made.


A subsequent Get-Process check identified two running mysqld processes using the XAMPP executable path. This does not verify which endpoint the application uses or the version returned by that endpoint.
TCP 3306 was listening on 0.0.0.0 under one XAMPP mysqld process. Confirm firewall and intended listener scope before using that endpoint for integration. No network reachability or credentials were tested.
