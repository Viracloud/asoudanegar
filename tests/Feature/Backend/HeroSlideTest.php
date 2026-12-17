<?php

use App\Models\HeroSlide;
use App\Models\Setting;
use App\Models\User;
use App\Services\MediaService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function heroAdmin(array $attributes = []): User
{
    $user = User::factory()->create($attributes);
    $user->forceFill(['is_admin' => true])->save();

    return $user;
}

function heroData(array $attributes = []): array
{
    return $attributes + [
        'publish' => 0,
        'sort_order' => 10,
        'alignment' => 'start',
        'overlay' => 65,
        'headline_fa' => 'عنوان دری',
        'headline_ps' => 'پښتو سرلیک',
        'headline_en' => 'Company headline',
        'subtitle_fa' => 'عنوان فرعی',
        'subtitle_ps' => 'فرعي سرلیک',
        'subtitle_en' => 'Company subtitle',
        'description_fa' => 'توضیحات دری',
        'description_ps' => 'پښتو تشریح',
        'description_en' => 'Company description',
        'primary_label_fa' => 'فعالیت‌ها',
        'primary_label_ps' => 'فعالیتونه',
        'primary_label_en' => 'Learn about our business',
        'primary_type' => 'anchor',
        'primary_destination' => 'activities',
    ];
}

test('hero listing and mutations require a verified administrator', function () {
    $slide = HeroSlide::create();
    $path = "/admin/slides/{$slide->id}";

    $this->get('/admin/slides')->assertRedirect(route('login'));
    $this->post('/admin/slides', heroData())->assertRedirect(route('login'));
    $this->actingAs(User::factory()->create())->get("$path/edit")->assertForbidden();
    $this->put($path, heroData(['publish' => 1]))->assertForbidden();
    $this->put('/admin/slides/playback', ['hero_autoplay' => 1, 'hero_interval' => 5])->assertForbidden();
    $this->actingAs(heroAdmin(['email_verified_at' => null]))->delete($path)->assertRedirect(route('verification.notice'));
    $this->actingAs(heroAdmin())->get('/admin/slides')->assertOk()->assertSee(route('backend.slides.create'));
    $this->assertDatabaseHas('hero_slides', ['id' => $slide->id, 'publication_slot' => null]);
});

test('an administrator creates edits and deletes incomplete drafts without publishing them', function () {
    $draft = ['publish' => 0, 'sort_order' => 23, 'alignment' => 'center', 'overlay' => 70];
    $this->actingAs(heroAdmin())->get('/admin/slides/create')->assertOk();
    $this->post('/admin/slides', $draft + ['publication_slot' => 2])->assertRedirect('/admin/slides');
    $slide = HeroSlide::sole();
    $path = "/admin/slides/{$slide->id}";
    $this->get("$path/edit")->assertOk();
    $this->put($path, $draft + ['headline_en' => 'Private headline'])->assertRedirect('/admin/slides');
    expect($slide->fresh()->headline_en)->toBe('Private headline')
        ->and($slide->fresh()->publication_slot)->toBeNull();
    $this->get('/en')->assertOk()->assertDontSee('Private headline')->assertDontSee('data-hero-controls');
    $this->delete($path)->assertRedirect('/admin/slides');
    $this->assertModelMissing($slide);
});

test('publication requires translations and existing image files and bounds presentation inputs', function () {
    Storage::fake('media');
    $image = app(MediaService::class)->store(UploadedFile::fake()->image('desktop.png'), []);
    $this->actingAs(heroAdmin())->post('/admin/slides', heroData([
        'publish' => 1, 'desktop_image_id' => 9999, 'headline_ps' => '', 'subtitle_fa' => '',
        'description_en' => '', 'primary_label_ps' => '', 'alignment' => 'right;display:none',
        'overlay' => 59, 'sort_order' => 65536, 'secondary_label_en' => 'Other link',
    ]))->assertSessionHasErrors([
        'desktop_image_id', 'headline_ps', 'subtitle_fa', 'description_en', 'primary_label_ps', 'alignment',
        'overlay', 'sort_order', 'secondary_label_fa', 'secondary_label_ps', 'secondary_type', 'secondary_destination',
    ]);
    Storage::disk('media')->delete($image->path);
    $this->post('/admin/slides', heroData(['publish' => 1, 'desktop_image_id' => $image->id]))
        ->assertSessionHasErrors('desktop_image_id');
    expect(HeroSlide::count())->toBe(0);
});

test('hero links allow only supported navigation destinations', function ($type, $destination) {
    $this->actingAs(heroAdmin())->post('/admin/slides', heroData([
        'primary_type' => $type, 'primary_destination' => $destination,
    ]))->assertSessionHasErrors('primary_destination');
})->with([
    ['external', 'javascript:alert(1)'],
    ['external', 'https://user:password@example.test'],
    ['external', '//example.test'],
    ['route', 'backend.dashboard'],
    ['anchor', 'unavailable-section'],
    [null, 'data:text/html,test'],
]);

test('only three slides can publish and changing a published slide preserves its slot', function () {
    Storage::fake('media');
    $image = app(MediaService::class)->store(UploadedFile::fake()->image('desktop.png'), []);
    $data = heroData(['publish' => 1, 'desktop_image_id' => $image->id]);
    $this->actingAs(heroAdmin());
    foreach ([30, 10, 20] as $order) {
        $this->post('/admin/slides', ['sort_order' => $order] + $data)->assertRedirect('/admin/slides');
    }
    $this->post('/admin/slides', $data)->assertSessionHasErrors('publish');
    $first = HeroSlide::where('publication_slot', 1)->sole();
    $path = "/admin/slides/{$first->id}";
    $this->put($path, ['sort_order' => 5] + $data)->assertRedirect('/admin/slides');
    expect($first->fresh()->publication_slot)->toBe(1)
        ->and(HeroSlide::published()->ordered()->pluck('sort_order')->all())->toBe([5, 10, 20]);
    $this->put($path, ['publish' => 0] + $data)->assertRedirect('/admin/slides');
    $this->post('/admin/slides', $data)->assertRedirect('/admin/slides');
    expect(HeroSlide::published()->count())->toBe(3)->and(HeroSlide::count())->toBe(4);
});

test('public slides are sorted and localized and their images require a published reference', function () {
    Storage::fake('media');
    $service = app(MediaService::class);
    $desktop = $service->store(UploadedFile::fake()->image('desktop.png', 90, 50), []);
    $mobile = $service->store(UploadedFile::fake()->image('mobile.png', 60, 80), []);
    $draft = $service->store(UploadedFile::fake()->image('draft.png'), []);
    $this->actingAs(heroAdmin());
    $this->post('/admin/slides', heroData(['desktop_image_id' => $draft->id, 'headline_fa' => 'Draft-only title']))
        ->assertRedirect('/admin/slides');
    $publicData = heroData(['publish' => 1, 'desktop_image_id' => $desktop->id, 'mobile_image_id' => $mobile->id]);
    $this->post('/admin/slides', ['sort_order' => 30, 'headline_fa' => 'اسلاید بعدی'] + $publicData)
        ->assertRedirect('/admin/slides');
    $this->get('/fa')->assertOk()->assertDontSee('data-hero-controls')->assertSee('fetchpriority="high"', false);

    $this->post('/admin/slides', [
        'sort_order' => 5, 'headline_fa' => 'اسلاید اول', 'headline_en' => '<script>Review</script>',
        'primary_type' => 'route', 'primary_destination' => 'frontend.home',
        'secondary_type' => 'external', 'secondary_destination' => 'https://example.test/partner',
        'secondary_label_fa' => 'همکاری', 'secondary_label_ps' => 'همکاري', 'secondary_label_en' => 'Partner',
    ] + $publicData)->assertRedirect('/admin/slides');

    $this->get('/fa')->assertOk()->assertSeeInOrder(['اسلاید اول', 'اسلاید بعدی'])
        ->assertSee('https://example.test/partner')->assertSee('/fa/hero/images/'.$mobile->id)
        ->assertSee('<template data-hero-picture>', false)->assertSee('data-hero-controls')
        ->assertSeeInOrder(['aria-controls="hero-slide-1"', '>01</span>', 'aria-controls="hero-slide-2"', '>02</span>'], false)
        ->assertDontSee('data-hero-previous')->assertDontSee('data-hero-next')
        ->assertSee('خانه')->assertDontSee('frontend.home')->assertDontSee('Draft-only title')->assertDontSee($desktop->path);
    $this->get('/en')->assertOk()->assertSee('Home')->assertSee('<script>Review</script>')->assertDontSee('<script>Review</script>', false);
    $this->get('/ps')->assertOk()->assertSee('کورپاڼه')->assertSee('پښتو سرلیک')->assertSee('href="'.route('frontend.home', 'ps').'#activities"', false);

    $this->get('/en/hero/images/'.$desktop->id)->assertOk()->assertHeader('X-Content-Type-Options', 'nosniff');
    $this->get('/en/hero/images/'.$mobile->id)->assertOk()->assertHeader('Content-Type', 'image/png');
    $this->get('/en/hero/images/'.$draft->id)->assertNotFound();
    Setting::current()->update(['logo_id' => $draft->id]);
    $this->get('/en/branding/logo')->assertOk();
    $this->get('/en/hero/images/'.$draft->id)->assertNotFound();

    HeroSlide::published()->update(['publication_slot' => null]);
    $this->get('/en/hero/images/'.$desktop->id)->assertNotFound();
    $this->get('/en')->assertOk()->assertSee('id="intro-title"', false)->assertDontSee('data-hero-controls');
});

test('subtitle and description can be hidden independently without deleting translations', function () {
    Storage::fake('media');
    $image = app(MediaService::class)->store(UploadedFile::fake()->image('desktop.png'), []);
    $data = heroData(['publish' => 1, 'desktop_image_id' => $image->id]);
    $this->actingAs(heroAdmin())->post('/admin/slides', [
        'subtitle_visible' => 0, 'description_visible' => 1, 'subtitle_fa' => '',
    ] + $data)->assertRedirect('/admin/slides');

    $slide = HeroSlide::sole();
    $path = "/admin/slides/{$slide->id}";
    expect($slide->subtitle_visible)->toBeFalse()
        ->and($slide->description_visible)->toBeTrue()
        ->and($slide->subtitle_en)->toBe($data['subtitle_en']);
    foreach (['fa', 'ps', 'en'] as $locale) {
        $this->get("/$locale")->assertOk()->assertDontSee('class="hero__subtitle"', false)
            ->assertSee($data['description_'.$locale]);
    }
    $this->get($path)->assertDontSee($data['subtitle_en'])->assertSee($data['description_en']);
    $this->put($path, [
        'subtitle_visible' => 1, 'description_visible' => 0, 'description_ps' => '',
    ] + $data)->assertRedirect('/admin/slides');
    $this->get('/en')->assertSee($data['subtitle_en'])->assertDontSee('class="hero__description"', false);
    expect($slide->fresh()->description_en)->toBe($data['description_en']);
});

test('the optional English upload replaces both shared crops in English and falls back after removal', function () {
    Storage::fake('media');
    $service = app(MediaService::class);
    $desktop = $service->store(UploadedFile::fake()->image('desktop.png'), []);
    $mobile = $service->store(UploadedFile::fake()->image('mobile.png'), []);
    $data = heroData(['publish' => 1, 'desktop_image_id' => $desktop->id, 'mobile_image_id' => $mobile->id]);

    $this->actingAs(heroAdmin())->post('/admin/slides', [
        'english_image_id_upload' => UploadedFile::fake()->image('english.png'),
    ] + $data)->assertRedirect('/admin/slides');
    $slide = HeroSlide::sole();
    $english = $slide->englishImage;
    $path = "/admin/slides/{$slide->id}";
    $url = fn (string $locale, $image) => route('frontend.hero.image', ['locale' => $locale, 'media' => $image]);

    $this->get('/en')->assertOk()->assertSee($url('en', $english))
        ->assertDontSee($url('en', $desktop))->assertDontSee($url('en', $mobile))
        ->assertDontSee('hero__picture--mirrored');
    $this->get($url('en', $english))->assertOk();
    foreach (['fa', 'ps'] as $locale) {
        $this->get("/$locale")->assertOk()->assertSee($url($locale, $desktop))->assertSee($url($locale, $mobile))
            ->assertDontSee($url($locale, $english));
        $this->get($url($locale, $english))->assertNotFound();
    }
    $this->put($path, ['publish' => 0] + $data)->assertRedirect('/admin/slides');
    $this->get($url('en', $english))->assertNotFound();
    $this->delete(route('backend.media.destroy', $english))->assertSessionHasErrors('media');
    $this->put($path, ['remove_english_image_id' => 1] + $data)->assertRedirect('/admin/slides');
    expect($slide->fresh()->english_image_id)->toBeNull();
    $this->get('/en')->assertOk()->assertSee($url('en', $desktop))->assertSee($url('en', $mobile))
        ->assertSee('hero__picture--mirrored')->assertDontSee($url('en', $english));
});

test('desktop and mobile images stay protected while referenced by drafts', function () {
    Storage::fake('media');
    $service = app(MediaService::class);
    $desktop = $service->store(UploadedFile::fake()->image('desktop.png'), []);
    $mobile = $service->store(UploadedFile::fake()->image('mobile.png'), []);
    $this->actingAs(heroAdmin())->post('/admin/slides', heroData([
        'desktop_image_id' => $desktop->id, 'mobile_image_id' => $mobile->id,
    ]))->assertRedirect('/admin/slides');

    foreach ([$desktop, $mobile] as $image) {
        $this->get(route('backend.media.preview', $image))->assertOk();
        $this->delete(route('backend.media.destroy', $image))->assertSessionHasErrors('media');
        Storage::disk('media')->assertExists($image->path);
        expect($image->fresh()->deletion_started_at)->toBeNull();
    }
    $this->delete('/admin/slides/'.HeroSlide::sole()->id)->assertRedirect('/admin/slides');
    $this->delete(route('backend.media.destroy', $mobile))->assertRedirect('/admin/media');
    Storage::disk('media')->assertMissing($mobile->path);
});

test('autoplay defaults off and playback settings validate separately from general settings', function () {
    expect(Setting::current()->hero_autoplay)->toBeFalse()->and(Setting::current()->hero_interval)->toBe(7);
    $this->actingAs(heroAdmin())
        ->put('/admin/slides/playback', ['hero_autoplay' => 'sometimes', 'hero_interval' => 4])
        ->assertSessionHasErrors(['hero_autoplay', 'hero_interval']);
    $this->put('/admin/slides/playback', ['hero_autoplay' => 1, 'hero_interval' => 20, 'brand_preset' => 'navy'])
        ->assertRedirect('/admin/slides');
    $this->put('/admin/settings', ['brand_preset' => 'navy-gold', 'hero_interval' => 1])
        ->assertRedirect('/admin/settings');
    $settings = Setting::current();
    expect($settings->hero_autoplay)->toBeTrue()
        ->and($settings->hero_interval)->toBe(20)
        ->and($settings->brand_preset)->toBe('navy-gold');
});
