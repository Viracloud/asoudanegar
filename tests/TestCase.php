<?php

namespace Tests;

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Bootstrap\LoadConfiguration;
use Illuminate\Foundation\Bootstrap\RegisterProviders;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;
use Tests\Support\MariaDbTestDatabase;

abstract class TestCase extends BaseTestCase
{
    public function createApplication(): Application
    {
        $app = require dirname(__DIR__).'/bootstrap/app.php';
        $this->traitsUsedByTest = class_uses_recursive(static::class);

        if ($app->configurationIsCached() || env('LARAVEL_PARALLEL_TESTING') || env('TEST_TOKEN')) {
            throw new RuntimeException('MariaDB tests require uncached configuration and serial execution.');
        }

        $app->loadEnvironmentFrom('.env.testing');
        $app->afterBootstrapping(LoadConfiguration::class, MariaDbTestDatabase::configure(...));
        $app->afterBootstrapping(RegisterProviders::class, MariaDbTestDatabase::verify(...));
        $app->make(Kernel::class)->bootstrap();

        return $app;
    }
}
