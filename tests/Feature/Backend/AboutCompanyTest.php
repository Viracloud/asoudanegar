<?php

use App\Models\AboutCompany;
use App\Models\Media;
use App\Models\Menu;
use App\Models\Setting;
use App\Models\User;
use App\Services\MediaService;
use Illuminate\Database\QueryException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

function aboutAdmin(array $attributes = []): User
{
    $admin = User::factory()->create($attributes);
    $admin->forceFill(['is_admin' => true])->save();

    return $admin;
}

function aboutImage(string $name = 'about.png'): Media
{
    return app(MediaService::class)->store(UploadedFile::fake()->image($name), [
        'alt_fa' => 'تصویر شرکت', 'alt_ps' => 'د شرکت انځور', 'alt_en' => 'Company image',
    ]);
}

function aboutContent(Media $image, array $overrides = []): array
{
    $content = ['primary_image_id' => $image->id, 'is_visible' => 1, 'is_published' => 1];
    foreach (['fa', 'ps', 'en'] as $locale) {
        foreach (AboutCompany::REQUIRED_FIELDS as $field) {
            $content[$field.'_'.$locale] = "About {$field} {$locale}";
        }
    }

    return $overrides + $content;
}

test('only verified administrators can edit or preview About Company', function () {
    foreach (['/admin/about', '/admin/about/preview'] as $path) {
        $this->get($path)->assertRedirect(route('login'));
    }
    $this->put('/admin/about')->assertRedirect(route('login'));

    $this->actingAs(User::factory()->create())->get('/admin/about')->assertForbidden();
    $this->get('/admin/about/preview')->assertForbidden();
    $this->put('/admin/about')->assertForbidden();

    $this->actingAs(aboutAdmin(['email_verified_at' => null]))->get('/admin/about/preview')
        ->assertRedirect(route('verification.notice'));
    $this->put('/admin/about')->assertRedirect(route('verification.notice'));

    $this->actingAs(aboutAdmin())->get('/admin/about')->assertOk()->assertSee(route('backend.about.preview'))
        ->assertSee('name="overlay_destination"', false)
        ->assertSee('name="overlay_heading_en"', false)
        ->assertSee('name="overlay_link_label_en"', false);
});

test('the database enforces the seeded About Company singleton', function () {
    expect(AboutCompany::sole()->id)->toBe(AboutCompany::ID);
    expect(fn () => DB::table('about_companies')->insert(['id' => 2]))->toThrow(QueryException::class);
    expect(fn () => DB::table('about_companies')->insert(['id' => 1]))->toThrow(QueryException::class);
});

test('incomplete drafts are privately previewable and all referenced media are protected', function () {
    Storage::fake('media');
    $first = aboutImage();
    $second = aboutImage('secondary.png');
    $draft = [
        'is_published' => 0, 'is_visible' => 1, 'heading_en' => '<script>draft</script>',
        'primary_image_id' => $first->id, 'secondary_image_id' => $second->id, 'id' => 2,
    ];

    $this->actingAs(aboutAdmin())->withSession(['backend_locale' => 'en'])->put('/admin/about', $draft)
        ->assertRedirect('/admin/about');
    $this->get('/admin/about/preview')->assertOk()->assertHeader('Cache-Control', 'no-store, private')
        ->assertSee('<script>draft</script>')->assertDontSee('<script>draft</script>', false);
    expect(AboutCompany::sole()->id)->toBe(1);
    foreach ([$first, $second] as $image) {
        $this->get("/en/about/images/{$image->id}")->assertNotFound();
        $this->delete("/admin/media/{$image->id}")->assertSessionHasErrors('media');
        Storage::disk('media')->assertExists($image->path);
    }
    $this->get('/en')->assertDontSee('id="about"', false);
    $this->get('/en/about')->assertNotFound();

    Setting::current()->update(['logo_id' => $first->id]);
    $this->get('/en/branding/logo')->assertOk();
    $this->get("/en/about/images/{$first->id}")->assertNotFound();
});

test('publishing validates required translations, CTA labels, safe destinations and image availability', function () {
    Storage::fake('media');
    $image = aboutImage();
    $this->actingAs(aboutAdmin())->put('/admin/about', aboutContent($image, [
        'heading_fa' => '', 'description_ps' => '', 'eyebrow_en' => '', 'primary_image_id' => null,
        'secondary_image_id' => 99999, 'cta_label_en' => 'Read on', 'cta_destination' => 'javascript:alert(1)',
    ]))->assertSessionHasErrors([
        'heading_fa', 'description_ps', 'eyebrow_en', 'primary_image_id', 'secondary_image_id',
        'cta_label_fa', 'cta_label_ps', 'cta_destination',
    ]);
    Storage::disk('media')->delete($image->path);
    $this->put('/admin/about', aboutContent($image))->assertSessionHasErrors('primary_image_id');
    expect(AboutCompany::sole()->is_published)->toBeFalse();
});

test('published content and CTA are localized and disabling visibility withdraws the page and media', function () {
    Storage::fake('media');
    $image = aboutImage();
    $secondary = aboutImage('secondary.png');
    AboutCompany::sole()->update(['about_tab_label_en' => 'Existing homepage tab']);
    $content = aboutContent($image, [
        'overlay_destination' => 'frontend.contact',
        'overlay_heading_fa' => 'Overlay fa', 'overlay_heading_ps' => 'Overlay ps', 'overlay_heading_en' => 'Overlay en',
        'overlay_link_label_fa' => 'Contact fa', 'overlay_link_label_ps' => 'Contact ps', 'overlay_link_label_en' => 'Contact en',
        'secondary_image_id' => $secondary->id,
        'cta_destination' => AboutCompany::PAGE_ROUTE,
        'cta_label_en' => 'Read more', 'cta_label_fa' => 'بیشتر بخوانید', 'cta_label_ps' => 'نور ولولئ',
        'mission_en' => 'Company mission', 'description_en' => '<img src=x onerror=alert(1)>',
    ]);
    $this->actingAs(aboutAdmin())->put('/admin/about', $content)->assertRedirect('/admin/about')->assertSessionHasNoErrors();
    expect(AboutCompany::sole()->about_tab_label_en)->toBe('Existing homepage tab');
    $this->get('/en')->assertSee('Overlay en')->assertSee('Contact en')
        ->assertSee('href="'.route('frontend.contact', ['locale' => 'en']).'"', false);
    foreach (['en' => 'Read more', 'fa' => 'بیشتر بخوانید', 'ps' => 'نور ولولئ'] as $locale => $label) {
        $url = route('frontend.about', ['locale' => $locale]);
        $this->get("/{$locale}")->assertOk()->assertSeeInOrder(['id="about"', 'href="'.$url.'"'], false)->assertSee($label);
        $this->get($url)->assertOk()->assertSee("About heading {$locale}")
            ->assertSee('rel="canonical" href="'.$url.'"', false)
            ->assertSee('href="'.route('frontend.about', ['locale' => 'ps']).'" lang="ps-AF"', false);
        $this->get("/{$locale}/about/images/{$image->id}")->assertOk();
    }
    $this->get('/en/about')->assertSee('Company mission')->assertSee('<img src=x onerror=alert(1)>')
        ->assertDontSee('<img src=x onerror=alert(1)>', false)->assertDontSee("/en/about/images/{$secondary->id}");
    $this->get("/en/about/images/{$secondary->id}")->assertNotFound();
    $this->get('/fa/about')->assertDontSee('about-principles', false);
    $this->get('/invalid/about')->assertNotFound();

    $this->put('/admin/about', ['is_visible' => 0] + $content)->assertRedirect('/admin/about');
    $this->get('/en')->assertDontSee('id="about"', false)->assertDontSee('/en/about', false);
    $this->get('/en/about')->assertNotFound();
    $this->get("/en/about/images/{$image->id}")->assertNotFound();
    $this->get("/en/about/images/{$secondary->id}")->assertNotFound();
});

test('the standalone About page renders configured localized sections and approved repeaters', function () {
    Storage::fake('media');
    $primary = aboutImage('introduction.png');
    $secondary = aboutImage('why.png');
    $banner = aboutImage('banner.png');
    $collaboration = aboutImage('collaboration.png');
    $content = aboutContent($primary, [
        'secondary_image_id' => $secondary->id,
        'banner_image_id' => $banner->id,
        'collaboration_image_id' => $collaboration->id,
        'why_visible' => 1,
        'about_statistics_visible' => 1,
        'collaboration_visible' => 1,
        'collaboration_primary_visible' => 1,
        'collaboration_secondary_visible' => 1,
        'collaboration_primary_destination' => 'frontend.contact',
        'collaboration_secondary_destination' => 'frontend.services.index',
        'seo_title_en' => 'Company profile SEO',
        'seo_description_en' => 'A localized profile description.',
        'primary_image_alt_en' => 'Pharmaceutical products in a distribution warehouse',
    ]);

    foreach (['fa', 'ps', 'en'] as $locale) {
        $content['banner_title_'.$locale] = 'Banner title '.$locale;
        $content['banner_subtitle_'.$locale] = 'Banner subtitle '.$locale;
        $content['mission_title_'.$locale] = 'Purpose '.$locale;
        $content['mission_'.$locale] = 'Approved purpose '.$locale;
        $content['why_eyebrow_'.$locale] = 'Why eyebrow '.$locale;
        $content['why_heading_'.$locale] = 'Why heading '.$locale;
        $content['why_introduction_'.$locale] = 'Why introduction '.$locale;
        $content['collaboration_heading_'.$locale] = 'Collaboration heading '.$locale;
        $content['collaboration_description_'.$locale] = 'Collaboration description '.$locale;
        $content['collaboration_primary_label_'.$locale] = 'Contact '.$locale;
        $content['collaboration_secondary_label_'.$locale] = 'Services '.$locale;
    }
    $content['why_items'] = [[
        'label_fa' => 'Approved advantage fa', 'label_ps' => 'Approved advantage ps', 'label_en' => 'Approved advantage en',
        'visible' => 1,
    ], [
        'label_fa' => 'Hidden advantage fa', 'label_ps' => 'Hidden advantage ps', 'label_en' => 'Hidden advantage en',
        'visible' => 0,
    ]];
    $content['about_statistics'] = [[
        'value' => '12', 'prefix' => '+', 'suffix' => '',
        'label_fa' => 'Approved statistic fa', 'label_ps' => 'Approved statistic ps', 'label_en' => 'Approved statistic en',
        'icon' => 'globe', 'visible' => 1,
    ], [
        'value' => '999', 'prefix' => '', 'suffix' => '',
        'label_fa' => 'Hidden statistic fa', 'label_ps' => 'Hidden statistic ps', 'label_en' => 'Hidden statistic en',
        'icon' => 'box', 'visible' => 0,
    ]];

    $this->actingAs(aboutAdmin())->put('/admin/about', $content)->assertRedirect('/admin/about')->assertSessionHasNoErrors();

    foreach (['fa', 'ps', 'en'] as $locale) {
        $page = $this->get("/{$locale}/about")->assertOk()
            ->assertSeeInOrder(['class="about-introduction"', 'class="about-principles"', 'class="about-why"', 'class="about-statistics"', 'class="about-collaboration"'], false)
            ->assertSee('Banner title '.$locale)
            ->assertSee('Banner subtitle '.$locale)
            ->assertSee('Why heading '.$locale)
            ->assertSee('Approved advantage '.$locale)
            ->assertDontSee('Hidden advantage '.$locale)
            ->assertSee('Approved statistic '.$locale)
            ->assertDontSee('Hidden statistic '.$locale)
            ->assertSee('Collaboration heading '.$locale)
            ->assertSee('Contact '.$locale)
            ->assertSee('Services '.$locale)
            ->assertSee(route('frontend.contact', ['locale' => $locale]), false)
            ->assertSee(route('frontend.services.index', ['locale' => $locale]), false);
        if ($locale === 'en') {
            $page->assertSee('name="description" content="A localized profile description."', false)
                ->assertSee('alt="Pharmaceutical products in a distribution warehouse"', false);
        }
        $this->get("/{$locale}/about/images/{$banner->id}")->assertOk();
        $this->get("/{$locale}/about/images/{$secondary->id}")->assertOk();
        $this->get("/{$locale}/about/images/{$collaboration->id}")->assertOk();
    }
});

test('a configured navigation destination is available only while About Company is public', function () {
    Storage::fake('media');
    $image = aboutImage();
    $menu = Menu::query()->create(['identifier' => 'header', 'location' => Menu::HEADER, 'is_active' => true]);
    $this->actingAs(aboutAdmin())->post(route('backend.menus.items.store', $menu), [
        'label_fa' => 'درباره', 'label_ps' => 'پېژندنه', 'label_en' => 'Company details',
        'parent_id' => null, 'link_type' => 'route', 'destination' => AboutCompany::PAGE_ROUTE,
        'sort_order' => 0, 'is_active' => 1, 'new_window' => 0, 'is_cta' => 0,
    ])->assertSessionHasNoErrors();

    $this->get('/en')->assertDontSee('Company details');
    $this->put('/admin/about', aboutContent($image))->assertSessionHasNoErrors();
    $this->get('/en')->assertSee('Company details')->assertDontSee('about-principles', false);
    $this->get('/en/about')->assertSee('aria-current="page"', false);
    $this->put('/admin/about', ['is_visible' => 1, 'is_published' => 0])->assertSessionHasNoErrors();
    $this->get('/en')->assertDontSee('Company details');
});
