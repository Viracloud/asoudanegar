<?php

use App\Models\User;
use Illuminate\Support\Facades\URL;

test('dashboard redirects ordinary users to the public home regardless of verification', function () {
    $user = User::factory()->unverified()->create();
    $home = route('frontend.home', ['locale' => 'fa']);

    $this->actingAs($user)->get(route('dashboard'))->assertRedirect($home);
    $this->get($home)->assertOk();
});

test('dashboard redirects a verified administrator to the protected dashboard', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['is_admin' => true])->save();

    $this->actingAs($admin)->get(route('dashboard'))->assertRedirect(route('backend.dashboard'));
    $this->get(route('backend.dashboard'))->assertOk();
});

test('admin verification preserves the intended route and completes without a loop', function () {
    $admin = User::factory()->unverified()->create();
    $admin->forceFill(['is_admin' => true])->save();

    $this->actingAs($admin)->get(route('dashboard'))->assertRedirect(route('verification.notice'));
    $this->get('/admin')->assertRedirect(route('verification.notice'));
    $this->get(route('verification.notice'))->assertOk();

    $link = URL::temporarySignedRoute('verification.verify', now()->addMinutes(10), [
        'id' => $admin->id,
        'hash' => sha1($admin->email),
    ]);

    $this->get($link)->assertRedirect(route('backend.dashboard'));
    $this->get('/admin')->assertOk();
});
