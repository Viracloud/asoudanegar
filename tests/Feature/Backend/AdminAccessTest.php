<?php

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

test('guests must sign in before accessing the admin endpoint', function () {
    $this->get('/admin')->assertRedirect(route('login'));
    expect(session('url.intended'))->toBe(route('backend.dashboard'));
});

test('ordinary users cannot access the admin endpoint', function () {
    $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
    $this->getJson('/admin')->assertForbidden();
});

test('verified administrators can access the admin endpoint', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['is_admin' => true])->save();

    $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Administration');
});

test('unverified administrators must verify before accessing the admin endpoint', function () {
    $admin = User::factory()->unverified()->create();
    $admin->forceFill(['is_admin' => true])->save();

    $this->actingAs($admin)->get('/admin')->assertRedirect(route('verification.notice'));
    $this->get(route('verification.notice'))->assertOk();
    $this->getJson('/admin')->assertForbidden();
});

test('users cannot mass assign administrator status or forge it through profile updates', function () {
    $user = User::factory()->create();
    expect((new User)->isFillable('is_admin'))->toBeFalse()
        ->and($user->fresh()->is_admin)->toBeFalse();

    $this->actingAs($user)->patch(route('profile.update'), [
        'name' => 'Updated Name',
        'email' => $user->email,
        'is_admin' => true,
        'email_verified_at' => now()->toDateTimeString(),
    ])->assertSessionHasNoErrors();

    expect($user->fresh()->is_admin)->toBeFalse();
    $this->get('/admin')->assertForbidden();
});

test('the new migration keeps pre-existing users ordinary and the column defaults to false', function () {
    $connection = config('database.default');
    config(['database.connections.admin_migration_test' => [
        'driver' => 'sqlite',
        'database' => ':memory:',
    ]]);

    try {
        DB::setDefaultConnection('admin_migration_test');
        Schema::create('users', function (Blueprint $table): void {
            $table->id();
        });
        DB::table('users')->insert(['id' => 1]);
        $migration = require database_path('migrations/2026_12_02_000000_add_is_admin_to_users_table.php');
        $migration->up();
        DB::table('users')->insert(['id' => 2]);

        expect(DB::table('users')->orderBy('id')->pluck('is_admin')->all())->toBe([0, 0]);
    } finally {
        DB::setDefaultConnection($connection);
        DB::purge('admin_migration_test');
    }
});

test('administrators cannot delete their account through a direct profile request', function (bool $verified) {
    $factory = User::factory();
    $admin = ($verified ? $factory : $factory->unverified())->create();
    $admin->forceFill(['is_admin' => true])->save();

    $other = User::factory()->create();
    $other->forceFill(['is_admin' => true])->save();

    $this->actingAs($admin)->get(route('profile.edit'))
        ->assertOk()
        ->assertDontSee('Delete Account');

    $this->deleteJson(route('profile.destroy'), ['password' => 'password'])
        ->assertForbidden();

    $this->assertAuthenticatedAs($admin);
    $this->assertModelExists($admin);
})->with([true, false]);

test('a forged administrator email change is rejected without altering verification', function (bool $verified) {
    $factory = User::factory();
    $admin = ($verified ? $factory : $factory->unverified())->create();
    $admin->forceFill(['is_admin' => true])->save();

    $this->actingAs($admin)->patchJson(route('profile.update'), [
        'name' => 'Forged Name',
        'email' => 'forged@example.test',
        'is_admin' => false,
        'email_verified_at' => now()->toDateTimeString(),
    ])->assertUnprocessable()->assertJsonValidationErrors('email');

    $admin->refresh();
    expect($admin->email)->not->toBe('forged@example.test')
        ->and($admin->name)->not->toBe('Forged Name')
        ->and($admin->is_admin)->toBeTrue()
        ->and($admin->hasVerifiedEmail())->toBe($verified);
})->with([true, false]);

test('administrators can update their name from the profile form', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['is_admin' => true])->save();
    $originalEmail = $admin->email;

    $this->actingAs($admin)->patch(route('profile.update'), ['name' => 'Updated Name'])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('profile.edit'));

    expect($admin->fresh()->name)->toBe('Updated Name')
        ->and($admin->fresh()->email)->toBe($originalEmail)
        ->and($admin->fresh()->hasVerifiedEmail())->toBeTrue();
});

test('the integrated dashboard renders the authenticated identity and functional account navigation', function () {
    $admin = User::factory()->create(['name' => 'Test <Administrator>']);
    $admin->forceFill(['is_admin' => true])->save();

    $this->actingAs($admin)->get(route('backend.dashboard'))
        ->assertOk()
        ->assertSee('Welcome, Test <Administrator>.')
        ->assertDontSee('Test <Administrator>', false)
        ->assertSee('aria-current="page"', false)
        ->assertSee('href="'.route('profile.edit').'"', false)
        ->assertSee('href="'.route('frontend.home').'"', false)
        ->assertSee('method="POST" action="'.route('logout').'"', false)
        ->assertSee('name="_token"', false)
        ->assertSee(asset('assets/backend/css/bootstrap.min.css'))
        ->assertSee(asset('assets/backend/js/admin.js'))
        ->assertDontSee('Total Revenue')
        ->assertDontSee('admin_panel_html');

    $this->get(route('profile.edit'))->assertOk();
    $this->post(route('logout'))->assertRedirect('/');
    $this->get(route('backend.dashboard'))->assertRedirect(route('login'));
});

test('the public login renders the company identity and no registration link', function () {
    $this->get(route('login'))->assertOk()
        ->assertSee('Asouda Negar Trading Company')
        ->assertSee(asset('assets/backend/images/asouda-negar-logo.png'))
        ->assertSee('method="POST" action="'.route('login').'"', false)
        ->assertSee(route('password.request'))
        ->assertDontSee('href="'.url('/register').'"', false)
        ->assertDontSee('bootstrap.min.css');
});
