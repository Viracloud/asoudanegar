<?php

namespace Tests\Support;

use Illuminate\Foundation\Application;
use RuntimeException;
use Throwable;

final class MariaDbTestDatabase
{
    private const CONNECTION = 'mariadb_testing';

    private const DATABASE = 'asoudanegar_testing';

    private const ACCOUNT = 'asoudanegar_test';

    private const PRIVILEGES = [
        'SELECT', 'INSERT', 'UPDATE', 'DELETE', 'CREATE', 'DROP', 'ALTER', 'INDEX',
        'REFERENCES', 'CREATE TEMPORARY TABLES',
    ];

    public static function configure(Application $app): void
    {
        $password = env('TEST_DB_PASSWORD');

        if (! $app->environment('testing') || $app->configurationIsCached()
            || ! is_string($password) || trim($password) === '') {
            throw new RuntimeException('MariaDB verification requires the testing environment and its dedicated password.');
        }

        $app['config']->set([
            'database.default' => self::CONNECTION,
            'database.connections' => [
                self::CONNECTION => [
                    'driver' => 'mariadb',
                    'host' => '127.0.0.1',
                    'port' => 3306,
                    'database' => self::DATABASE,
                    'username' => self::ACCOUNT,
                    'password' => $password,
                    'charset' => 'utf8mb4',
                    'collation' => 'utf8mb4_unicode_ci',
                    'engine' => 'InnoDB',
                    'prefix' => '',
                    'strict' => true,
                ],
            ],
            'cache.default' => 'array',
            'session.driver' => 'array',
            'mail.default' => 'array',
            'queue.default' => 'sync',
            'app.key' => 'base64:'.base64_encode(random_bytes(32)),
        ]);
    }

    public static function verify(Application $app): void
    {
        $db = $app['db']->connection();
        $config = $db->getConfig();

        if ($db->getName() !== self::CONNECTION || $db->getDriverName() !== 'mariadb'
            || $db->getDatabaseName() !== self::DATABASE || ($config['host'] ?? null) !== '127.0.0.1'
            || ($config['port'] ?? null) !== 3306 || ($config['username'] ?? null) !== self::ACCOUNT
            || ! empty($config['url']) || ! empty($config['unix_socket'])
            || ! empty($config['read']) || ! empty($config['write'])) {
            throw new RuntimeException('Unexpected MariaDB test connection. Database operations stopped.');
        }

        try {
            $schema = $db->selectOne('
                SELECT DATABASE() AS schema_name, CURRENT_USER() AS account, VERSION() AS version,
                       @@port AS port, DEFAULT_COLLATION_NAME AS collation_name
                FROM information_schema.SCHEMATA
                WHERE SCHEMA_NAME = DATABASE()
            ');
            $grants = $db->getPdo()->query('SHOW GRANTS')->fetchAll(\PDO::FETCH_COLUMN);
        } catch (Throwable) {
            throw new RuntimeException('Could not verify the dedicated MariaDB database and account.');
        }

        if ($schema?->schema_name !== self::DATABASE || $schema->account !== self::ACCOUNT.'@127.0.0.1'
            || (int) $schema->port !== 3306 || ! str_contains($schema->version, 'MariaDB')
            || $schema->collation_name !== 'utf8mb4_unicode_ci' || ! self::hasRestrictedGrants($grants)) {
            throw new RuntimeException('MariaDB test database identity or account privileges are unsafe.');
        }
    }

    private static function hasRestrictedGrants(array $grants): bool
    {
        $scope = ' ON `asoudanegar\_testing`.* TO ';
        $privileges = [];

        foreach ($grants as $grant) {
            if (str_contains($grant, ' WITH GRANT OPTION')) {
                return false;
            }

            if (str_starts_with($grant, 'GRANT USAGE ON *.* TO ')) {
                continue;
            }

            if (! str_starts_with($grant, 'GRANT ') || ! str_contains($grant, $scope)) {
                return false;
            }

            [$list] = explode($scope, substr($grant, strlen('GRANT ')), 2);
            $privileges = [...$privileges, ...explode(', ', $list)];
        }

        return ! array_diff(self::PRIVILEGES, $privileges) && ! array_diff($privileges, self::PRIVILEGES);
    }
}
