<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('admin creation normalizes email, hashes the password and leaves the account unverified', function () {
    $password = 'Fixture-Password-981';
    $this->artisan('admin:create')
        ->expectsQuestion('Name', '  Test Administrator  ')
        ->expectsQuestion('Email', '  ADMIN@example.test  ')
        ->expectsQuestion('Password', $password)
        ->expectsQuestion('Confirm password', $password)
        ->expectsConfirmation('Create this administrator?', 'yes')
        ->assertSuccessful();

    $admin = User::where('email', 'admin@example.test')->sole();
    expect($admin->name)->toBe('Test Administrator')
        ->and($admin->is_admin)->toBeTrue()
        ->and($admin->email_verified_at)->toBeNull()
        ->and($admin->password)->not->toBe($password)
        ->and(Hash::check($password, $admin->password))->toBeTrue();
});

test('admin creation rejects invalid account data', function () {
    $this->artisan('admin:create')
        ->expectsQuestion('Name', '')
        ->expectsQuestion('Email', 'invalid')
        ->assertFailed();
    $this->assertDatabaseCount('users', 0);
});

test('admin creation rejects weak or mismatched passwords', function (string $password, string $confirmation) {
    $this->artisan('admin:create')
        ->expectsQuestion('Name', 'Test Administrator')
        ->expectsQuestion('Email', 'admin@example.test')
        ->expectsQuestion('Password', $password)
        ->expectsQuestion('Confirm password', $confirmation)
        ->assertFailed();
    $this->assertDatabaseCount('users', 0);
})->with([
    ['weak', 'weak'],
    ['Fixture-Password-981', 'Fixture-Password-982'],
]);

test('admin creation rejects duplicates without promoting an existing account', function () {
    $user = User::factory()->create(['email' => 'admin@example.test']);

    $this->artisan('admin:create')
        ->expectsQuestion('Name', 'Test Administrator')
        ->expectsQuestion('Email', 'ADMIN@example.test')
        ->assertFailed();

    expect($user->fresh()->is_admin)->toBeFalse();
    $this->assertDatabaseCount('users', 1);
});

test('cancelling admin creation leaves the database unchanged', function () {
    $this->artisan('admin:create')
        ->expectsQuestion('Name', 'Test Administrator')
        ->expectsQuestion('Email', 'admin@example.test')
        ->expectsQuestion('Password', 'Fixture-Password-981')
        ->expectsQuestion('Confirm password', 'Fixture-Password-981')
        ->expectsConfirmation('Create this administrator?', 'no')
        ->assertSuccessful();

    $this->assertDatabaseCount('users', 0);
});

test('admin creation refuses noninteractive execution', function () {
    $this->artisan('admin:create', ['--no-interaction' => true])
        ->expectsOutput('Interactive input is required.')
        ->assertFailed();

    $this->assertDatabaseCount('users', 0);
});


test('admin creation handles a uniqueness violation after validation', function () {
    $existing = User::factory()->create(['email' => 'existing@example.test']);

    User::creating(function (User $user) use ($existing): void {
        if ($user->is_admin) {
            $user->email = $existing->email;
        }
    });

    $this->artisan('admin:create')
        ->expectsQuestion('Name', 'Test Administrator')
        ->expectsQuestion('Email', 'new@example.test')
        ->expectsQuestion('Password', 'Fixture-Password-981')
        ->expectsQuestion('Confirm password', 'Fixture-Password-981')
        ->expectsConfirmation('Create this administrator?', 'yes')
        ->expectsOutput('An account with this email already exists.')
        ->assertFailed();

    $this->assertDatabaseCount('users', 1);
    expect($existing->fresh()->is_admin)->toBeFalse();
});
