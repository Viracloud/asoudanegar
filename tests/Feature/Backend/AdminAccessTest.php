<?php

use App\Models\User;

test('guests must sign in before accessing the admin endpoint', function () {
    $this->get('/admin')->assertRedirect(route('login'));
    expect(session('url.intended'))->toBe(route('backend.dashboard'));
    $this->get(route('profile.edit'))->assertRedirect(route('login'));
});

test('ordinary users cannot access the admin endpoint', function () {
    $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
    $this->getJson('/admin')->assertForbidden();
});

test('verified administrators can access the admin endpoint', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['is_admin' => true])->save();

    $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('مدیریت');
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

test('administrators cannot delete their account through a direct profile request', function (bool $verified) {
    $factory = User::factory();
    $admin = ($verified ? $factory : $factory->unverified())->create();
    $admin->forceFill(['is_admin' => true])->save();

    $other = User::factory()->create();
    $other->forceFill(['is_admin' => true])->save();

    $this->actingAs($admin)->get(route('profile.edit'))
        ->assertOk()
        ->assertViewIs($verified ? 'backend.profile.edit' : 'profile.edit')
        ->assertDontSee('حذف حساب')
        ->assertDontSee('name="_method" value="DELETE"', false);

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
        ->assertSee('Test <Administrator>، خوش آمدید.')
        ->assertDontSee('Test <Administrator>', false)
        ->assertSee('aria-current="page"', false)
        ->assertSee('href="'.route('profile.edit').'"', false)
        ->assertSee('href="'.route('frontend.home', ['locale' => 'fa']).'"', false)
        ->assertSee('method="POST" action="'.route('logout').'"', false)
        ->assertSee('name="_token"', false)
        ->assertSee(asset('assets/backend/css/bootstrap.min.css'))
        ->assertSee(asset('assets/backend/js/admin.js'))
        ->assertDontSee('Total Revenue')
        ->assertDontSee('admin_panel_html');

    $this->get(route('profile.edit'))->assertOk()
        ->assertViewIs('backend.profile.edit')
        ->assertSee(asset('assets/backend/css/bootstrap.min.css'))
        ->assertSee(asset('assets/backend/js/admin.js'))
        ->assertSee('aria-current="page"', false)
        ->assertSee('action="'.route('profile.update').'"', false)
        ->assertSee('action="'.route('password.update').'"', false)
        ->assertSee('value="'.$admin->email.'" disabled', false);
    $this->post(route('logout'))->assertRedirect('/');
    $this->get(route('backend.dashboard'))->assertRedirect(route('login'));
});

test('administrator password feedback renders in the admin profile', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['is_admin' => true])->save();
    $this->actingAs($admin)->from(route('profile.edit'));
    $sessionCookie = config('session.cookie');

    $response = $this->put(route('password.update'), [
        'current_password' => 'incorrect-password',
        'password' => 'new-password',
        'password_confirmation' => 'new-password',
    ])->assertRedirect(route('profile.edit'))->assertSessionHasErrorsIn('updatePassword', 'current_password');

    $this->withUnencryptedCookie($sessionCookie, $response->getCookie($sessionCookie, false)->getValue())
        ->get(route('profile.edit'))->assertOk()
        ->assertSee('id="current_password-error"', false)
        ->assertDontSee('incorrect-password');

    $this->put(route('password.update'), [
        'current_password' => 'password',
        'password' => 'new-password',
        'password_confirmation' => 'new-password',
    ])->assertRedirect(route('profile.edit'))->assertSessionHasNoErrors()->assertSessionHas('status', 'password-updated');

    $this->get(route('profile.edit'))->assertOk()
        ->assertSee(__('common.saved'))
        ->assertDontSee('password-updated');
    expect(\Illuminate\Support\Facades\Hash::check('new-password', $admin->fresh()->password))->toBeTrue();
});

test('the public login renders the company identity and no registration link', function () {
    $this->get(route('login'))->assertOk()
        ->assertSee('شرکت تجارتی آسوده نگار')
        ->assertSee(asset('assets/frontend/images/brand-logo-rtl.png'))
        ->assertSee('method="POST" action="'.route('login').'"', false)
        ->assertSee(route('password.request'))
        ->assertDontSee('href="'.url('/register').'"', false)
        ->assertDontSee('bootstrap.min.css');
});
