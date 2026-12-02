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

## Phase 02 verification — 2026-12-02

- Local Git baseline: 956fd522e3bf84632b12ca5dd36697563bba55b3. Reviewed 132 candidate paths and staged modes, with no gitlinks. The original Arefin source and its nested Git directory remain intact locally, excluded from the baseline. Project documentation and public reference files are tracked. No remote, push, or Phase 02 commit.
- Isolated Pest regression: 48 total, 48 passed, 0 failed, 0 skipped, 0 errors, 185 assertions, 2.171 s. Preflight confirmed SQLite :memory:, no connection URL or config cache, array mail/cache/session, and sync queue in a secret-free temporary copy. No real email or real account was created. Earlier retries addressed missing build assets in the copy and a logout-related persistence regression caught by unchanged account deletion coverage.
- Vite 8.4.0 built successfully in 677 ms. Laravel listed 19 non-vendor routes. The admin route showed web, auth, can:access-admin, and verified. Both registration routes are absent. Verification retains signing and throttling.
- Migration database/migrations/2026_12_02_000000_add_is_admin_to_users_table.php ran only in isolated SQLite. Development and production migration status is untouched. Pending MySQL/MariaDB verification requires an approved disposable schema, verified server version and DATABASE(), permissions restricted to that schema, InnoDB, and two independent connections with synchronized administrator deletions. With two administrators, one deletion must complete and the other must be denied, leaving one administrator. Confirm the default on pre-existing rows and the duplicate email race on that engine. Abort on any configuration mismatch. The previously observed 0.0.0.0:3306 listener still requires network/firewall scope verification.
- Before operational use, verify the canonical HTTPS URL and mail delivery for verification and password reset, run the approved public-root Apache setup and status checks from Phase 01, and verify that localhost cannot serve non-public project paths. Browser checks were not run.

## Phase 02-B verification and approval checkpoint — 2026-12-02

Pest passed 52 of 52 tests, 0 failed, 0 errors, 0 skipped, 215 assertions, 2.397 s. The test copy had no project dotenv file. The preflight verified uncached SQLite :memory: through PDO, no DB URL, array session/cache/mail, and sync queue. Vite 8.4.0 completed in 571 ms. No real mail, administrator, database account, or server configuration changes were made.

### MariaDB integration plan

1. With separate owner approval for the target and read-only inspection, use the identified local endpoint to confirm live VERSION(), intended host and port, and InnoDB support. The installed MariaDB 10.11.16 executable is baseline evidence, not a live version check. Confirm that the intended listener and firewall scope are suitable.
2. With explicit provisioning approval, an authorized operator creates the unused dedicated schema asoudanegar_testing with utf8mb4 and a supported collation, and creates a separate account restricted to the intended local client host. Use the owner's approved local credential mechanism outside the conversation and repository. Grant only the schema-scoped DDL and DML needed by Laravel migrations and fixtures, including CREATE, ALTER, DROP, INDEX, SELECT, INSERT, UPDATE and DELETE as needed. Grant no global, development, production or grant-option privileges. Record schema ownership and disposal authorization separately.
3. Before any test writes, inspect the effective isolated Laravel connection without printing credentials. Require the intended driver and endpoint, exact database, no DB URL override, no cached configuration, isolated mail/cache/session/queue, and no fallback. Run read-only VERSION(), DATABASE(), CURRENT_USER() and SHOW GRANTS against that connection, and confirm the account cannot modify development or production based on its effective grants. Abort on any mismatch.
4. With explicit approval to run migrations and fixture writes in that disposable schema, create a fixture on the baseline users schema, apply the administrator migration, and verify existing rows and newly inserted users default to non-admin. In the isolated harness, verify the access matrix, both administrator profile restrictions, provisioning with an unverified synthetic user and hashed password, unique-email rejection at database level, and ordinary account deletion and cookie replay. Use the intended server collation for duplicate email checks. Approve a reset strategy separately before any destructive cleanup. The previous concurrent administrator-delete check is superseded because the endpoint forbids all administrator deletions.

### Local browser and email prerequisites

Before Phase 03 browser checks, separately approve the Apache/hosts changes specified above. Verify httpd -t, virtual host selection and mod_rewrite. Verify the named site's public root, expected route and asset status codes, 403 or 404 for non-public paths, and blocked localhost/asoudanegar access. Check unrelated XAMPP hosts after reload. Real verification and reset delivery, canonical URL, and the database listener/firewall scope remain pending.

## Phase 02-C execution checkpoint

The local MariaDB listener on port 3306 is bound to both 0.0.0.0 and ::. The earlier unauthenticated greeting reported MariaDB 10.11.16. PHP CLI has PDO MySQL support. No authorized local operator credential source was available to the execution process. Authenticated VERSION(), engine/collation support and schema/account availability remain pending. No database or account was created. No privileges or migrations were applied. The integration profile and tests remain pending this checkpoint.

Proposed targets remain asoudanegar_testing and asoudanegar_test@127.0.0.1 with schema-scoped SELECT, INSERT, UPDATE, DELETE, CREATE, ALTER and INDEX. DROP is conditional on verified disposal safety and an actual test need. Use an owner-authenticated local client with a hidden login prompt and no password passed in arguments or shared in chat. Return only the engine/collation support and conflict booleans. Verify any active SQL logging before using credentials in provisioning statements.

The independent SQLite regression passed 52 of 52 tests, 0 failed, 0 errors, 0 skipped, 215 assertions, 2.365 s. Preflight confirmed uncached SQLite :memory:, no DB URL, array session/cache/mail and sync queue. Frontend sources were unchanged and Vite was not rerun.

## Phase 02 closure — simplified database strategy

The owner accepted the existing XAMPP database and current Laravel configuration for development. The earlier proposal to require a dedicated MariaDB schema during Phase 02 is superseded. SQLite remains the isolated regression database. MariaDB integration verification is deferred to the pre-release stage and was not run.

The only new migration is database/migrations/2026_12_02_000000_add_is_admin_to_users_table.php. It adds a non-null boolean with a false default. Status on development and the effective schema name remain unverified because the protected environment was not read and no database connection was opened. After the owner confirms the actual local database and approves writes, check php artisan migrate:status and apply pending migrations with php artisan migrate. Review every pending entry before applying it. No development migration was run.
