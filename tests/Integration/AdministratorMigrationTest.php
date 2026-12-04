<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

test('the administrator migration keeps pre-existing users ordinary and defaults new users to false', function () {
    // MariaDB ALTER TABLE can commit a transaction, so keep this fixture off the Feature transaction.
    Schema::create('users', function (Blueprint $table): void {
        $table->temporary();
        $table->id();
    });

    try {
        DB::table('users')->insert(['id' => 1]);
        $migration = require database_path('migrations/2026_12_02_000000_add_is_admin_to_users_table.php');
        $migration->up();
        DB::table('users')->insert(['id' => 2]);

        expect(DB::table('users')->orderBy('id')->pluck('is_admin')->all())->toBe([0, 0]);
    } finally {
        DB::statement('DROP TEMPORARY TABLE IF EXISTS users');
    }
});
