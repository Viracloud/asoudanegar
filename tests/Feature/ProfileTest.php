<?php

use App\Models\User;

test('profile page is displayed', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->get('/profile');

    $response->assertOk()
        ->assertViewIs('profile.edit')
        ->assertDontSee('assets/backend/css/bootstrap.min.css');
});

test('profile information can be updated', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->patch('/profile', [
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    $user->refresh();

    $this->assertSame('Test User', $user->name);
    $this->assertSame('test@example.com', $user->email);
    $this->assertNull($user->email_verified_at);
});

test('email verification status is unchanged when the email address is unchanged', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->patch('/profile', [
            'name' => 'Test User',
            'email' => $user->email,
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    $this->assertNotNull($user->refresh()->email_verified_at);
});

test('user can delete their account', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->delete('/profile', [
            'password' => 'password',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/');

    $this->assertGuest();
    $this->assertNull($user->fresh());
});

test('correct password must be provided to delete account', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->from('/profile')
        ->delete('/profile', [
            'password' => 'wrong-password',
        ]);

    $response
        ->assertSessionHasErrorsIn('userDeletion', 'password')
        ->assertRedirect('/profile');

    $this->assertNotNull($user->fresh());
});

test('a remember-me cookie cannot restore an ordinary account after deletion', function () {
    $user = User::factory()->create();
    $cookieName = auth('web')->getRecallerName();
    $recaller = implode('|', [$user->getKey(), $user->getRememberToken(), $user->getAuthPassword()]);

    $this->withCookie($cookieName, $recaller)->get('/profile')->assertOk();
    $this->delete('/profile', ['password' => 'password'])
        ->assertRedirect('/')
        ->assertCookieExpired($cookieName);

    $this->assertGuest();
    $this->assertModelMissing($user);

    app('auth')->forgetGuards();
    $this->withCookie($cookieName, $recaller)->get('/profile')->assertRedirect(route('login'));
    $this->assertGuest();
    $this->assertModelMissing($user);
});
