# Repository baseline — uploaded snapshot
Source: resources(1).zip. Static inspection only; no application code executed and no secrets or database contents read.

- Laravel v13.44.1; Breeze v2.4.2; Boost v2.10.4; Pest v5.3.7; PHPUnit 13.4.7 (composer.lock). PHP >=8.4.1 required by locked PHPUnit; actual CLI and Apache PHP unknown. Do not reinstall or upgrade dependencies automatically.
- package.json declares Vite ^8, Tailwind ^3, Alpine ^3 and Tailwind Vite plugin ^4; inspect actual build compatibility rather than changing dependencies.
- routes/web.php has welcome, dashboard (auth + verified), profile routes and auth.php include. auth.php has public registration GET/POST. User model does not implement MustVerifyEmail and has no administrator field. bootstrap/app.php middleware configuration is empty.
- The uploaded snapshot used SQLite :memory: with array cache/session/mail and sync queues. Phase 04 superseded that database setup with the dedicated MariaDB test profile in PROJECT_ARCHITECTURE.md.
- Raw template: resources/views/admin-panel/admin_panel_html/. Ten HTML pages; see ADMIN_TEMPLATE_MAP.md for actual direct asset references.
- Uploaded archive includes sensitive paths; do not read .env, database contents, logs, or nested .git. Do not distribute the uploaded archive in this kit.

## Local baseline commands (PowerShell)
Run these inspection commands from C:/xampp/htdocs/asoudanegar when their results are relevant. Diagnose ordinary command failures and report any unresolved blockers. Use AGENTS.md for implementation, migration and approval rules.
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
For current test commands, see the dedicated MariaDB profile in PROJECT_ARCHITECTURE.md. Use the guarded Pest entry point and verify the test account and schema before running migrations. Build with `npm.cmd run build`. Verify Apache PHP separately and record exit codes, counts and blockers.

## Administrator security
Preserve the administrator gate, protected route group, non-mass-assignable is_admin flag, disabled public registration, email verification and Breeze route compatibility. Verify guest, ordinary user, administrator, privilege escalation and registration behavior for relevant changes. Obtain explicit approval for material policy changes or credential provisioning. Use the database workflow in AGENTS.md for migrations.

## Phase 01 local verification — 2026-12-02

- PHP CLI 8.5.12, Composer 2.10.3, Laravel 13.44.1, Node 26.11.1, npm.cmd 11.20.0. Composer platform check passed. Isolated route listing returned 20 non-vendor routes.
- Pest 5.3.7 full suite: 25 total, 25 passed, 0 failed, 0 skipped, 0 errors, 61 assertions, 2.305 s, exit 0. Ran unchanged code, tests and dependencies in a temporary project copy without any dotenv files or database files. A separate preflight boot proved uncached configuration, SQLite PDO in-memory with no DB URL, array session/cache/mail, and sync queue. RefreshDatabase used the existing migrations only within SQLite memory. The initial dependency-junction attempt returned 1 pass and 24 harness errors because Pest resolved its root to the original dependency tree and failed to apply the feature base class. A physical dependency copy resolved the root mismatch.
- `npm.cmd run build`: Vite 8.4.0, exit 0, 4 modules, 1.58 s, no reported warnings or errors. Output: `public/build/manifest.json` (331 bytes), `assets/app-CXz51HeE.css` (35,616 bytes), `assets/app-Wv_9O73y.js` (54,318 bytes). Browser and Apache HTTP verification remain pending.
- Commands included `composer --no-plugins --no-scripts check-platform-reqs`, `npm.cmd ls --depth=0`, isolated Laravel `route:list --except-vendor`, `php installed/bin/pest --do-not-cache-result --colors=never` in the temporary copy, and `npm.cmd run build`.

## Database baseline

The uploaded baseline identified the XAMPP MariaDB 10.11.16 binary before any authenticated connection was attempted. Phase 04 subsequently verified the live server and dedicated development and test schemas. Use the current MySQL/MariaDB workflow in AGENTS.md and PROJECT_ARCHITECTURE.md. Production compatibility requires its own verification.

## Git readiness

The uploaded snapshot predated local Git initialization. The working repository now uses local commits after successful phase verification. Check the final diff and exclude credentials, private files, dumps, generated output and embedded repositories. Preserve licenses for tracked assets. Obtain explicit approval for remotes and pushes.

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
4. In the verified disposable schema, use the approved phase's guarded suite to check that the administrator migration defaults existing and new users to non-admin. Verify the access matrix, both administrator profile restrictions, synthetic provisioning with a hashed password and unverified account, unique-email rejection, ordinary account deletion and cookie replay. Use the intended server collation for duplicate email checks. Obtain explicit approval for destructive cleanup outside the normal guarded refresh. Administrator self-deletion remains forbidden.

### Local browser and email prerequisites

Before Phase 03 browser checks, separately approve the Apache/hosts changes specified above. Verify httpd -t, virtual host selection and mod_rewrite. Verify the named site's public root, expected route and asset status codes, 403 or 404 for non-public paths, and blocked localhost/asoudanegar access. Check unrelated XAMPP hosts after reload. Real verification and reset delivery, canonical URL, and the database listener/firewall scope remain pending.

## Phase 02-C execution checkpoint

The local MariaDB listener on port 3306 is bound to both 0.0.0.0 and ::. The earlier unauthenticated greeting reported MariaDB 10.11.16. PHP CLI has PDO MySQL support. No authorized local operator credential source was available to the execution process. Authenticated VERSION(), engine/collation support and schema/account availability remain pending. No database or account was created. No privileges or migrations were applied. The integration profile and tests remain pending this checkpoint.

Proposed targets remain asoudanegar_testing and asoudanegar_test@127.0.0.1 with schema-scoped SELECT, INSERT, UPDATE, DELETE, CREATE, ALTER and INDEX. DROP is conditional on verified disposal safety and an actual test need. Use an owner-authenticated local client with a hidden login prompt and no password passed in arguments or shared in chat. Return only the engine/collation support and conflict booleans. Verify any active SQL logging before using credentials in provisioning statements.

The independent SQLite regression passed 52 of 52 tests, 0 failed, 0 errors, 0 skipped, 215 assertions, 2.365 s. Preflight confirmed uncached SQLite :memory:, no DB URL, array session/cache/mail and sync queue. Frontend sources were unchanged and Vite was not rerun.

## Phase 02 closure — simplified database strategy

At Phase 02 closure, the owner accepted the existing XAMPP database for development and continued using isolated SQLite for that phase's regression tests. Phase 04 subsequently introduced the dedicated local MariaDB suite. Production engine verification remains a pre-release requirement.

The only new migration is database/migrations/2026_12_02_000000_add_is_admin_to_users_table.php. It adds a non-null boolean with a false default. Status on development and the effective schema name remain unverified because the protected environment was not read and no database connection was opened. After the owner confirms the actual local database and approves writes, check php artisan migrate:status and apply pending migrations with php artisan migrate. Review every pending entry before applying it. No development migration was run.

## P0 application runtime stability — 2026-12-17

### Local runtime and cause

The current local Apache is 2.4.65 on the threaded WinNT MPM. It loads XAMPP PHP 8.5.12 through `php8apache2_4.dll` and `php8ts.dll` (`apache2handler`). CLI PHP is the same 8.5.12 ZTS build and uses the same `C:\xampp\php\php.ini`, but runs as `cli`. Apache's document root is `C:\xampp\htdocs`; the Laravel application resolves to `C:\xampp\htdocs\asoudanegar` and is served at `/asoudanegar/public`. CLI and Apache resolved the same application root, application key presence, MySQL connection, `asoudanegar` schema, MariaDB 10.11.16 server, and database session driver. Configuration caching was inactive during ordinary local requests. The environment file exists, but its contents were not read. No relevant APP/DB values were inherited before Laravel boot in CLI or Apache; Laravel loads them during bootstrap.

The historical logs support a threaded environment-loading race. Apache logged 63 `MissingAppKeyException` events and matching header-already-sent errors across multiple worker threads (2 on Dec 11, 46 on Dec 12, and 15 on Dec 17). Laravel logged the same exception family and two unknown-database events where the framework's `laravel` fallback was selected. Laravel 13's `Illuminate\Support\Env` enables `PutenvAdapter` by default, and uncached bootstrap loads Dotenv on each request. The installed PHP dotenv 5.8.1 documentation warns that `getenv()` and `putenv()` are not thread-safe; PHP also documents that `putenv()` changes last only for the current request and are restored at request end ([phpdotenv guidance](https://github.com/phpdotenv/phpdotenv#putenv-and-getenv), [PHP `putenv()` manual](https://www.php.net/manual/en/function.putenv.php)). This combination matches the errors appearing across Apache threads. The failure was not deliberately fault-injected; the race is a strongly supported cause based on the local traces and runtime.

### Correction and verification

`bootstrap/app.php` now calls Laravel's supported `Env::disablePutenv()` only for Apache's `apache2handler` SAPI. Dotenv continues loading into `$_SERVER` and `$_ENV`. CLI and CLI-server behavior is unchanged. The Apache probe after the correction reported the application key present, consistent sources, the correct `asoudanegar` schema, and the database session driver. No `.env`, credential, PHP/Apache configuration, database record, or test schema was changed.

The post-correction loopback check made 100 bounded HTTP requests: all three homepages, all three Business Areas listings, all nine published localized detail URLs, the administrator login page, and the shared header/footer logos, three covers, and nine activity image endpoints. All 100 returned HTTP 200 with the expected HTML or image content type. The ten concurrent requests were limited to four at a time. Two extra login-page requests retained the same cookie and CSRF token. No new MissingAppKey, SQLSTATE 1049, header, media-delivery, or PHP fatal/warning entries were appended to the Laravel or Apache logs. A separate PHP error-log file was not present; mod_php errors were in Apache's error log.

An isolated configuration-cache run used a temporary private cache path and the existing application/database. The cached CLI server returned the same effective key and database configuration on ten probe requests and served a homepage with HTTP 200. The temporary cache and server were removed. This proves the standard cache path works, but does not establish configuration caching as the cause or correction; no cache remains active locally.

### Deployment procedure and remaining gates

For deployment, make the intended environment values available to the PHP runtime and keep the generated configuration cache private. After setting production configuration, run `php artisan config:cache`; Laravel rebuilds the cache from the active environment. Re-run that command after any environment or config change. Verify only safe facts (key presence, effective connection/schema, session driver, application root) and do not print secrets. Keep `bootstrap/cache/config.php` out of the public document root and out of version control. The actual production PHP SAPI, environment source, database target, and cache behavior remain unverified, so production deployment is **NO-GO** until those checks pass. The local Apache and PHP configuration were not changed.
