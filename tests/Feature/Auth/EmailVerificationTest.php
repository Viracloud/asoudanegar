<?php

use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\URL;

test('email verification screen can be rendered', function () {
    $user = User::factory()->unverified()->create();

    $response = $this->actingAs($user)->get('/verify-email');

    $response->assertStatus(200);
});

test('email can be verified', function () {
    $user = User::factory()->unverified()->create();

    Event::fake();

    $verificationUrl = URL::temporarySignedRoute(
        'verification.verify',
        now()->addMinutes(60),
        ['id' => $user->id, 'hash' => sha1($user->email)]
    );

    $response = $this->actingAs($user)->get($verificationUrl);

    Event::assertDispatched(Verified::class);
    expect($user->fresh()->hasVerifiedEmail())->toBeTrue();
    $response->assertRedirect(route('dashboard', absolute: false).'?verified=1');
});

test('email is not verified with invalid hash', function () {
    $user = User::factory()->unverified()->create();

    $verificationUrl = URL::temporarySignedRoute(
        'verification.verify',
        now()->addMinutes(60),
        ['id' => $user->id, 'hash' => sha1('wrong-email')]
    );

    $this->actingAs($user)->get($verificationUrl);

    expect($user->fresh()->hasVerifiedEmail())->toBeFalse();
});

test('a tampered verification signature is rejected', function () {
    $user = User::factory()->unverified()->create();
    $link = URL::temporarySignedRoute('verification.verify', now()->addMinutes(10), [
        'id' => $user->id,
        'hash' => sha1($user->email),
    ]);

    $this->actingAs($user)->get($link.'&tampered=1')->assertForbidden();

    expect($user->fresh()->hasVerifiedEmail())->toBeFalse();
});

test('a signed link cannot verify a different signed-in user', function () {
    $owner = User::factory()->unverified()->create();
    $other = User::factory()->unverified()->create();
    $link = URL::temporarySignedRoute('verification.verify', now()->addMinutes(10), [
        'id' => $owner->id,
        'hash' => sha1($owner->email),
    ]);

    $this->actingAs($other)->get($link)->assertForbidden();

    expect($owner->fresh()->hasVerifiedEmail())->toBeFalse()
        ->and($other->fresh()->hasVerifiedEmail())->toBeFalse();
});

test('verification resend is throttled and uses the verification notification', function () {
    \Illuminate\Support\Facades\Notification::fake();
    $user = User::factory()->unverified()->create();
    $this->actingAs($user)->from(route('verification.notice'));

    foreach (range(1, 6) as $attempt) {
        $this->post(route('verification.send'))->assertRedirect(route('verification.notice'));
    }

    $this->post(route('verification.send'))->assertTooManyRequests();
    \Illuminate\Support\Facades\Notification::assertCount(6);
    \Illuminate\Support\Facades\Notification::assertSentTo($user, \Illuminate\Auth\Notifications\VerifyEmail::class);
});

test('verification link requests are throttled', function () {
    $user = User::factory()->unverified()->create();
    $link = URL::temporarySignedRoute('verification.verify', now()->addMinutes(10), [
        'id' => $user->id,
        'hash' => sha1($user->email),
    ]);

    $this->actingAs($user);
    foreach (range(1, 6) as $attempt) {
        $this->get($link)->assertRedirect();
    }

    $this->get($link)->assertTooManyRequests();
});
