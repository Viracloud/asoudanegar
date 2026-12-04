<?php

use App\Models\User;
use Illuminate\Support\Arr;

test('the public URL determines language, direction and localized navigation', function ($locale, $lang, $dir) {
    $response = $this->withSession(['backend_locale' => 'en'])
        ->get(route('frontend.home', ['locale' => $locale]));

    $response->assertOk()
        ->assertSee('<html lang="'.$lang.'" dir="'.$dir.'">', false)
        ->assertSee('<link rel="canonical" href="'.route('frontend.home', ['locale' => $locale]).'">', false)
        ->assertSee('aria-current="page"', false);

    foreach (config('locales.supported') as $code => $language) {
        $url = route('frontend.home', ['locale' => $code]);
        $response->assertSee('hreflang="'.$language['lang'].'" href="'.$url.'"', false)
            ->assertSee('href="'.$url.'" lang="'.$language['lang'].'"', false);
    }

    expect(app()->getLocale())->toBe($locale);
})->with([
    'Dari' => ['fa', 'fa-AF', 'rtl'],
    'Pashto' => ['ps', 'ps-AF', 'rtl'],
    'English' => ['en', 'en', 'ltr'],
]);

test('unsupported and nonexistent public routes return 404', function ($url) {
    $this->get($url)->assertNotFound();
})->with(['/de', '/ar', '/FA', '/ps/login']);

test('Breeze uses Dari by default and ignores an invalid session preference', function () {
    $this->withSession(['backend_locale' => ['de']])->get(route('login'))
        ->assertOk()->assertSee('<html lang="fa-AF" dir="rtl">', false)->assertSee('ورود');
});

test('a verified administrator can change backend language without overriding the public URL', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['is_admin' => true])->save();

    $this->actingAs($admin)->get(route('backend.dashboard'))
        ->assertOk()->assertSee('<html lang="fa-AF" dir="rtl">', false);

    $this->post(route('backend.locale.update'), ['locale' => 'ps', 'redirect' => 'https://example.invalid'])
        ->assertRedirect(route('backend.dashboard'))
        ->assertSessionHas('backend_locale', 'ps');

    $this->get(route('backend.dashboard'))->assertOk()
        ->assertSee('<html lang="ps-AF" dir="rtl">', false)->assertSee('ډشبورډ');
    $this->get(route('profile.edit'))->assertOk()->assertSee('<html lang="ps-AF" dir="rtl">', false);
    $this->get('/en')->assertOk()->assertSee('<html lang="en" dir="ltr">', false);
    $this->get('/')->assertRedirect('/fa');
    $this->get(route('backend.dashboard'))->assertOk()->assertSee('<html lang="ps-AF" dir="rtl">', false);
});

test('an invalid locale cannot change the existing preference', function ($invalid) {
    $admin = User::factory()->create();
    $admin->forceFill(['is_admin' => true])->save();

    $this->actingAs($admin)->withSession(['backend_locale' => 'en'])
        ->post(route('backend.locale.update'), ['locale' => $invalid])
        ->assertRedirect(route('backend.dashboard'))
        ->assertSessionHasErrors('locale')
        ->assertSessionHas('backend_locale', 'en');
})->with(['unknown' => ['de'], 'array' => [['ps']], 'path' => ['../ps'], 'empty' => ['']]);

test('only verified administrators may submit the language preference', function () {
    $url = route('backend.locale.update');

    $this->post($url, ['locale' => 'ps'])->assertRedirect(route('login'));
    $this->actingAs(User::factory()->create())->post($url, ['locale' => 'ps'])->assertForbidden();
    $unverified = User::factory()->unverified()->create();
    $unverified->forceFill(['is_admin' => true])->save();
    $this->actingAs($unverified)->post($url, ['locale' => 'ps'])
        ->assertRedirect(route('verification.notice'))->assertSessionMissing('backend_locale');
    $this->get($url)->assertMethodNotAllowed();
});

test('operational translations have matching nonempty values and placeholders', function () {
    foreach (['common', 'frontend', 'backend', 'profile', 'auth', 'validation', 'passwords', 'cms', 'pagination'] as $group) {
        $english = Arr::dot(require lang_path("en/{$group}.php"));

        foreach (array_keys(config('locales.supported')) as $locale) {
            $translations = Arr::dot(require lang_path("{$locale}/{$group}.php"));
            expect(array_keys($translations))->toBe(array_keys($english));

            foreach ($english as $key => $message) {
                preg_match_all('/:[a-z_]+/', $message, $expected);
                preg_match_all('/:[a-z_]+/', $translations[$key], $actual);
                expect(trim($translations[$key]))->not->toBeEmpty()
                    ->and($actual[0])->toEqualCanonicalizing($expected[0]);
            }
        }
    }
});
