<?php

use App\Models\Setting;
use App\Services\MediaService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;

test('the guest homepage uses the public shell and local fallback branding', function () {
    $this->get('/en')->assertOk()
        ->assertSee('<html lang="en" dir="ltr">', false)
        ->assertSee('data-theme="navy-gold"', false)
        ->assertSee('href="#main-content"', false)
        ->assertSee('<h1 id="intro-title">Asouda Negar Trading Company</h1>', false)
        ->assertSee('assets/frontend/images/brand-logo-en.png')
        ->assertDontSee('assets/frontend/images/brand-logo-rtl.png')
        ->assertSee('assets/frontend/images/favicon.png')
        ->assertSee('assets/frontend/images/industry-600.jpg')
        ->assertSee('fetchpriority="high"', false)
        ->assertSee('href="'.route('login').'"', false)
        ->assertDontSee('assets/backend/')
        ->assertDontSee('href="#site-footer"', false)
        ->assertDontSee('name="description"', false);

    $this->assertGuest();
});

test('branding presets are allowlisted at render time and unsafe legacy URLs are omitted', function ($preset, $expected) {
    Setting::current()->update([
        'brand_preset' => $preset,
        'website_url' => 'javascript:example()',
        'facebook_url' => 'https://example.test/نقشه',
    ]);

    $this->get('/en')->assertOk()
        ->assertSee('data-theme="'.$expected.'"', false)
        ->assertSee('https://example.test/نقشه')
        ->assertDontSee('javascript:example()')
        ->assertDontSee('style=', false);
})->with([
    'two colors' => ['navy-gold', 'navy-gold'],
    'single color' => ['navy', 'navy'],
    'unrecognized setting' => ['"><style>x</style>', 'navy-gold'],
]);

test('localized settings feed the public content and metadata', function ($locale, $lang, $direction) {
    Setting::current()->update([
        'company_name_'.$locale => 'Company <name>',
        'slogan_'.$locale => 'A localized slogan',
        'description_'.$locale => 'A localized description',
        'seo_title_'.$locale => 'Title <escaped>',
        'seo_description_'.$locale => 'Metadata <escaped>',
    ]);

    $this->get('/'.$locale)->assertOk()
        ->assertSee('<html lang="'.$lang.'" dir="'.$direction.'">', false)
        ->assertSee('<h1 id="intro-title">Company &lt;name&gt;</h1>', false)
        ->assertSee('A localized slogan')
        ->assertSee('A localized description')
        ->assertSee('<title>Title &lt;escaped&gt;</title>', false)
        ->assertSee('name="description" content="Metadata &lt;escaped&gt;"', false);
})->with([
    'Dari' => ['fa', 'fa-AF', 'rtl'],
    'Pashto' => ['ps', 'ps-AF', 'rtl'],
    'English' => ['en', 'en', 'ltr'],
]);

test('only selected branding images are exposed through public routes', function () {
    Storage::fake('media');
    $service = app(MediaService::class);
    $logo = $service->store(UploadedFile::fake()->image('logo.png', 70, 40), []);
    $favicon = $service->store(UploadedFile::fake()->image('favicon.png'), []);
    $private = $service->store(UploadedFile::fake()->image('private.png'), []);
    Setting::current()->update(['logo_id' => $logo->id, 'favicon_id' => $favicon->id]);

    $this->get('/ps')->assertOk()
        ->assertSee('/ps/branding/logo')
        ->assertSee('/ps/branding/favicon')
        ->assertSee('width="70" height="40"', false)
        ->assertDontSee($logo->path)
        ->assertDontSee($favicon->path)
        ->assertDontSee($private->path);

    foreach (['logo' => $logo, 'favicon' => $favicon] as $kind => $media) {
        $this->get('/ps/branding/'.$kind)->assertOk()
            ->assertHeader('Content-Type', 'image/png')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertStreamedContent(Storage::disk('media')->get($media->path));
    }

    $this->get('/ps/branding/'.$private->id)->assertNotFound();
    $this->get(route('backend.media.preview', $private))->assertRedirect(route('login'));
    $this->get('/storage/'.$private->path)->assertForbidden();

    Setting::current()->update(['logo_id' => null, 'favicon_id' => null]);
    $this->get('/ps/branding/logo')->assertNotFound();
    $this->get('/ps/branding/favicon')->assertNotFound();
});

test('localized and dark branding resolve independently and fall back when files are missing', function () {
    Storage::fake('media');
    $service = app(MediaService::class);
    $makeLogo = fn (string $name) => $service->store(UploadedFile::fake()->image($name.'.png', 90, 30), []);
    $default = $makeLogo('default');
    $english = $makeLogo('english');
    $rtl = $makeLogo('rtl');
    $darkRtl = $makeLogo('dark-rtl');
    Setting::current()->update([
        'logo_id' => $default->id,
        'logo_en_id' => $english->id,
        'logo_rtl_id' => $rtl->id,
        'logo_dark_rtl_id' => $darkRtl->id,
    ]);

    foreach (['en' => $english, 'fa' => $rtl, 'ps' => $rtl] as $locale => $expected) {
        $this->get('/'.$locale.'/branding/logo')->assertOk()
            ->assertStreamedContent(Storage::disk('media')->get($expected->path));
    }

    $this->get('/en/branding/logo-dark')->assertNotFound();
    $this->get('/fa/branding/logo-dark')->assertOk()
        ->assertStreamedContent(Storage::disk('media')->get($darkRtl->path));
    $this->get('/fa')->assertSee('/fa/branding/logo-dark');
    $this->get('/en')->assertDontSee('/en/branding/logo-dark');

    expect(fn () => $service->delete($rtl))->toThrow(\Illuminate\Validation\ValidationException::class);
    Storage::disk('media')->delete($english->path);
    $this->get('/en/branding/logo')->assertOk()
        ->assertStreamedContent(Storage::disk('media')->get($default->path));
    Storage::disk('media')->delete($default->path);
    $this->get('/en')->assertOk()->assertSee('brand-logo-en.png');
});

test('the reusable form field associates its label and validation feedback', function () {
    $errors = new ViewErrorBag;
    $errors->put('default', new MessageBag(['email' => ['Enter an email address.']]));

    View::share('errors', $errors);
    $html = Blade::render('<x-site::form-field name="email" label="Email" type="email" required />');

    expect($html)->toContain(
        '<label for="email">Email</label>',
        'id="email" name="email" type="email"',
        'aria-invalid="true" aria-describedby="email-error"',
        'id="email-error">Enter an email address.',
    );
});
