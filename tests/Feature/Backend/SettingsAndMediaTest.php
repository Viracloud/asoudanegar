<?php

use App\Models\Media;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

function phaseFiveAdministrator(bool $verified = true): User
{
    $factory = $verified ? User::factory() : User::factory()->unverified();

    return tap($factory->create(), fn (User $user) => $user->forceFill(['is_admin' => true])->save());
}

function phaseFiveImage(string $name = 'company.png'): Media
{
    $upload = UploadedFile::fake()->image($name, 32, 24);

    return app(App\Services\MediaService::class)->store($upload, []);
}

test('the settings table enforces its fixed single row', function (int $id) {
    expect(Setting::current()->id)->toBe(1);
    expect(fn () => DB::table('settings')->insert(['id' => $id]))->toThrow(QueryException::class);
    expect(Setting::query()->count())->toBe(1);
})->with([1, 2]);

test('management and preview routes require a verified administrator', function () {
    Storage::fake('media');
    $media = phaseFiveImage();
    $actions = [
        ['GET', route('backend.settings.edit')],
        ['PUT', route('backend.settings.update')],
        ['GET', route('backend.media.index')],
        ['POST', route('backend.media.store')],
        ['GET', route('backend.media.edit', $media)],
        ['GET', route('backend.media.preview', $media)],
        ['PUT', route('backend.media.update', $media)],
        ['DELETE', route('backend.media.destroy', $media)],
    ];

    foreach ($actions as [$method, $url]) {
        $this->call($method, $url)->assertRedirect(route('login'));
    }

    $this->actingAs(User::factory()->create());
    foreach ($actions as [$method, $url]) {
        $this->call($method, $url)->assertForbidden();
    }

    $this->actingAs(phaseFiveAdministrator(false));
    foreach ($actions as [$method, $url]) {
        $this->call($method, $url)->assertRedirect(route('verification.notice'));
    }

    $this->get('/storage/'.$media->path)->assertForbidden();
    $this->get('/storage/app/media/'.$media->path)->assertForbidden();
    $this->get('/media/'.$media->path)->assertNotFound();
    $this->get('/en/branding/logo')->assertNotFound();
});

test('settings are edited once and rendered in the current public locale', function () {
    Storage::fake('media');
    $logo = phaseFiveImage('logo.png');
    $favicon = phaseFiveImage('icon.png');
    $logo->update(['alt_ps' => 'د شرکت نښان']);
    $this->actingAs(phaseFiveAdministrator());

    $this->get(route('backend.settings.edit'))->assertOk()->assertSee('enctype="multipart/form-data"', false)
        ->assertSee('name="logo_rtl_id_upload"', false)
        ->assertSee('name="logo_dark_en_id_upload"', false);
    $this->put(route('backend.settings.update'), [
        'brand_preset' => 'navy',
        'company_name_fa' => 'شرکت نمونه', 'company_name_ps' => 'ازمایښتي شرکت', 'company_name_en' => 'Example Company',
        'seo_title_fa' => 'عنوان نمونه', 'seo_title_ps' => 'ازمایښتي سرلیک', 'seo_title_en' => 'Example title',
        'seo_description_fa' => 'شرح نمونه', 'seo_description_ps' => 'ازمایښتي لنډیز', 'seo_description_en' => 'Text with <markup>',
        'logo_id' => $logo->id, 'favicon_id' => $favicon->id,
        'logo_rtl_id' => $logo->id, 'logo_dark_en_id' => $logo->id,
        'phone_primary' => '+93 700 000 000',
        'email' => 'company@example.test',
        'website_url' => 'https://example.test',
        'id' => 7,
    ])->assertRedirect(route('backend.settings.edit'))->assertSessionHasNoErrors();

    expect(Setting::current()->id)->toBe(1);
    $settings = Setting::current();
    expect($settings->logo->is($logo))->toBeTrue()
        ->and($settings->logoRtl->is($logo))->toBeTrue()
        ->and($settings->logoDarkEn->is($logo))->toBeTrue();
    $this->get('/fa')->assertOk()->assertSee('<title>عنوان نمونه</title>', false);
    $this->get('/ps')->assertOk()->assertSee('<title>ازمایښتي سرلیک</title>', false)->assertSee('د شرکت نښان');
    $this->get('/en')->assertOk()->assertSee('<title>Example title</title>', false)
        ->assertSee('Text with &lt;markup&gt;', false)->assertSee('Example Company')
        ->assertSee('tel:+93700000000')->assertSee('mailto:company@example.test')
        ->assertSee('/en/branding/favicon')->assertSee('/en/branding/logo');
    $this->get('/en/branding/logo')->assertOk()->assertHeader('Content-Type', 'image/png')
        ->assertHeader('X-Content-Type-Options', 'nosniff');

    $this->put(route('backend.settings.update'), [
        'brand_preset' => 'navy-gold', 'logo_id' => null, 'favicon_id' => null,
    ])->assertRedirect(route('backend.settings.edit'))->assertSessionHasNoErrors();
    $this->get('/en/branding/logo')->assertNotFound();
});

test('settings reject incomplete translations, unsafe links, invalid selections and arbitrary presets', function () {
    Storage::fake('media');
    phaseFiveImage();
    $this->actingAs(phaseFiveAdministrator())
        ->from(route('backend.settings.edit'))
        ->put(route('backend.settings.update'), [
            'company_name_fa' => 'شرکت',
            'seo_title_en' => ['array'],
            'facebook_url' => 'javascript:alert(1)',
            'map_url' => '//example.test',
            'website_url' => 'file:///C:/Windows/',
            'email' => 'invalid',
            'logo_id' => ['invalid image'],
            'favicon_id' => 10000,
            'brand_preset' => 'custom-css',
        ])->assertRedirect(route('backend.settings.edit'))
        ->assertSessionHasErrors([
            'company_name_ps', 'company_name_en', 'seo_title_en', 'seo_title_fa',
            'facebook_url', 'map_url', 'website_url', 'email', 'logo_id', 'favicon_id', 'brand_preset',
        ]);

    $this->get(route('backend.settings.edit'))->assertOk()->assertSee('value="شرکت"', false);
    expect(Setting::current()->company_name_fa)->toBeNull();
});

test('supported raster formats are decoded and stored behind a safe generated name', function (string $extension, string $mime) {
    Storage::fake('media');
    $image = imagecreatetruecolor(32, 24);
    ob_start();
    match ($extension) {
        'jpg' => imagejpeg($image),
        'png' => imagepng($image),
        'webp' => imagewebp($image),
    };
    $binary = ob_get_clean();

    $this->actingAs(phaseFiveAdministrator())
        ->post(route('backend.media.store'), [
            'image' => UploadedFile::fake()->createWithContent("company.{$extension}", $binary),
            'path' => 'untrusted.php',
        ])->assertSessionHasNoErrors()->assertRedirect();

    $media = Media::query()->sole();
    expect($media->path)->toMatch('/^[0-9a-f-]{36}\.'.preg_quote($extension, '/').'$/')
        ->and($media->original_name)->toBe("company.{$extension}")
        ->and($media->mime_type)->toBe($mime)
        ->and($media->width)->toBe(32)->and($media->height)->toBe(24)
        ->and($media->byte_size)->toBe(Storage::disk('media')->size($media->path));

    $this->get(route('backend.media.preview', $media))->assertOk()->assertHeader('Content-Type', $mime);
})->with([['jpg', 'image/jpeg'], ['png', 'image/png'], ['webp', 'image/webp']]);

test('invalid, spoofed and oversized uploads leave storage and the database empty', function (string $kind) {
    Storage::fake('media');
    $raster = UploadedFile::fake()->image('valid.png');
    $text = UploadedFile::fake()->createWithContent('fake.png', 'plain text');
    $upload = match ($kind) {
        'SVG' => UploadedFile::fake()->createWithContent('graphic.svg', '<svg xmlns="http://www.w3.org/2000/svg"/>'),
        'MIME' => new UploadedFile($text->getPathname(), 'fake.png', 'image/png', null, true),
        'extension' => new UploadedFile($raster->getPathname(), 'renamed.exe', 'image/png', null, true),
        'size' => UploadedFile::fake()->image('big.png')->size(config('media.max_kilobytes') + 1),
        'dimensions' => UploadedFile::fake()->image('wide.png', config('media.max_width') + 1, 2),
        'truncated' => UploadedFile::fake()->createWithContent('broken.png', substr(file_get_contents($raster->getPathname()), 0, 36)),
    };

    $this->actingAs(phaseFiveAdministrator())->from(route('backend.media.index'))
        ->post(route('backend.media.store'), ['image' => $upload])
        ->assertRedirect(route('backend.media.index'))->assertSessionHasErrors('image');

    $this->assertDatabaseCount('media', 0);
    expect(Storage::disk('media')->allFiles())->toBeEmpty();
})->with(['SVG', 'MIME', 'extension', 'size', 'dimensions', 'truncated']);

test('the library searches literal filename text and paginates results', function () {
    Storage::fake('media');
    $sample = phaseFiveImage('Pack%shot.png');
    foreach (range(1, 13) as $number) {
        $sample->replicate()->fill(['path' => Str::uuid().'.png', 'original_name' => "Pack{$number}.png"])->save();
    }

    $this->actingAs(phaseFiveAdministrator());
    $this->get(route('backend.media.index', ['q' => 'Pack']))->assertOk()
        ->assertSee('Pack13.png')->assertDontSee('Pack%shot.png')->assertSee('q=Pack');
    $this->get(route('backend.media.index', ['q' => 'Pack', 'page' => 2]))->assertOk()
        ->assertSee('Pack%shot.png')->assertDontSee('Pack13.png');
    $this->get(route('backend.media.index', ['q' => 'Pack%']))->assertOk()
        ->assertSee('Pack%shot.png')->assertDontSee('Pack1.png');
});

test('alternative text is editable and shown in the requested admin language', function () {
    Storage::fake('media');
    $media = phaseFiveImage();
    $this->actingAs(phaseFiveAdministrator())->withSession(['backend_locale' => 'ps'])
        ->put(route('backend.media.update', $media), [
            'alt_fa' => 'تصویر نمونه', 'alt_ps' => 'د بېلګې انځور', 'alt_en' => '<Example>',
            'source' => 'Synthetic fixture', 'license' => 'Test fixture', 'focal_x' => 20, 'focal_y' => 80,
            'mime_type' => 'text/html',
        ])->assertRedirect(route('backend.media.edit', $media))->assertSessionHasNoErrors();

    $this->get(route('backend.media.index'))->assertOk()
        ->assertSee('alt="د بېلګې انځور"', false)->assertSee('object-position: 20% 80%', false);
    $this->withSession(['backend_locale' => 'en'])->get(route('backend.media.edit', $media))
        ->assertOk()->assertSee('alt="&lt;Example&gt;"', false)->assertSee('Synthetic fixture');
    expect($media->fresh()->mime_type)->toBe('image/png');
});

test('the shared page cover can be uploaded once and removed to restore the stock photo', function () {
    Storage::fake('media');
    $stock = 'assets/frontend/images/industry-1200.jpg';
    $cover = '/en/branding/page-cover';

    $this->get('/en/contact')->assertOk()->assertSee('class="page-cover"', false)->assertSee($stock);
    $this->get($cover)->assertNotFound();

    $this->actingAs(phaseFiveAdministrator());
    $this->get(route('backend.settings.edit'))->assertOk()->assertSee('name="page_cover_id_upload"', false);
    $this->put(route('backend.settings.update'), [
        'brand_preset' => 'navy-gold',
        'page_cover_id_upload' => UploadedFile::fake()->image('cover.jpg', 960, 320),
    ])->assertRedirect(route('backend.settings.edit'))->assertSessionHasNoErrors();

    $media = Setting::current()->pageCover;
    expect($media)->toBeInstanceOf(Media::class);
    Storage::disk('media')->assertExists($media->path);

    $this->get('/en')->assertOk()->assertDontSee('class="page-cover"', false);
    foreach (['fa', 'ps', 'en'] as $locale) {
        foreach (['contact', 'business-areas', 'services', 'products'] as $page) {
            $this->get("/{$locale}/{$page}")->assertOk()
                ->assertSee("/{$locale}/branding/page-cover")->assertDontSee($stock);
        }
        $this->get("/{$locale}/branding/page-cover")->assertOk()->assertHeader('Content-Type', 'image/jpeg');
    }

    $this->put(route('backend.settings.update'), [
        'brand_preset' => 'navy-gold',
        'remove_page_cover_id' => true,
    ])->assertRedirect(route('backend.settings.edit'))->assertSessionHasNoErrors();

    expect(Setting::current()->page_cover_id)->toBeNull();
    Storage::disk('media')->assertExists($media->path);
    $this->get($cover)->assertNotFound();
    $this->get('/en/contact')->assertOk()->assertSee($stock);
});

test('a module cover uploads directly and is served only through its public cover route', function () {
    Storage::fake('media');
    $this->actingAs(phaseFiveAdministrator());
    $this->get(route('backend.settings.edit'))
        ->assertSee('name="business_areas_cover_id_upload"', false);

    $this->put(route('backend.settings.update'), [
        'brand_preset' => 'navy-gold',
        'business_areas_cover_id_upload' => UploadedFile::fake()->image('business-areas-cover.jpg', 960, 320),
    ])->assertRedirect(route('backend.settings.edit'))->assertSessionHasNoErrors();

    $media = Setting::current()->businessAreasCover;
    expect($media)->toBeInstanceOf(Media::class);
    $this->get(route('backend.settings.edit'))
        ->assertSee(route('backend.media.edit', $media));

    $this->get('/fa/business-areas')->assertOk()
        ->assertSee('/fa/branding/business-areas-cover')
        ->assertDontSee('assets/frontend/images/industry-1200.jpg');
    $this->get('/fa/branding/business-areas-cover')->assertOk()
        ->assertHeader('Content-Type', 'image/jpeg')
        ->assertStreamedContent(Storage::disk('media')->get($media->path));
    $this->get('/fa/branding/services-cover')->assertNotFound();

    $this->from(route('backend.media.edit', $media))->delete(route('backend.media.destroy', $media))
        ->assertRedirect(route('backend.media.edit', $media))->assertSessionHasErrors('media');
    Storage::disk('media')->assertExists($media->path);
});

test('a referenced image cannot be deleted through either the controller or the database', function (string $field) {
    Storage::fake('media');
    $media = phaseFiveImage();
    Setting::current()->update([$field => $media->id]);

    $this->actingAs(phaseFiveAdministrator())->from(route('backend.media.edit', $media))
        ->delete(route('backend.media.destroy', $media))
        ->assertRedirect(route('backend.media.edit', $media))->assertSessionHasErrors('media');
    expect(fn () => $media->delete())->toThrow(QueryException::class);
    Storage::disk('media')->assertExists($media->path);
    $this->assertDatabaseHas('media', ['id' => $media->id, 'deletion_started_at' => null]);
})->with([
    'logo_id', 'favicon_id', 'page_cover_id',
    'business_areas_cover_id', 'services_cover_id', 'products_cover_id', 'contact_cover_id',
]);

test('a failed insert removes the staged file', function () {
    Storage::fake('media');
    Media::creating(fn () => throw new RuntimeException('Simulated persistence failure.'));

    expect(fn () => phaseFiveImage())->toThrow(RuntimeException::class, 'Simulated persistence failure.');
    $this->assertDatabaseCount('media', 0);
    expect(Storage::disk('media')->allFiles())->toBeEmpty();
});

test('a failed write creates no media row', function () {
    $disk = Storage::fake('media');
    $failure = Mockery::mock($disk);
    $failure->shouldReceive('put')->once()->andReturnFalse();
    $failure->shouldReceive('delete')->once()->andReturnTrue();
    Storage::set('media', $failure);

    expect(fn () => phaseFiveImage())->toThrow(RuntimeException::class, 'Image storage write failed.');
    $this->assertDatabaseCount('media', 0);
    expect($disk->allFiles())->toBeEmpty();
});

test('a failed filesystem deletion is visible and safely retryable', function () {
    $disk = Storage::fake('media');
    $media = phaseFiveImage();
    $failure = Mockery::mock($disk);
    $failure->shouldReceive('delete')->once()->with($media->path)->andReturnFalse();
    Storage::set('media', $failure);

    $this->actingAs(phaseFiveAdministrator())->from(route('backend.media.index'))
        ->delete(route('backend.media.destroy', $media))
        ->assertRedirect(route('backend.media.index'))->assertSessionHasErrors('media');

    expect($media->fresh()->deletion_started_at)->not->toBeNull();
    $disk->assertExists($media->path);

    Storage::set('media', $disk);
    $this->put(route('backend.settings.update'), ['brand_preset' => 'navy', 'logo_id' => $media->id])
        ->assertSessionHasErrors('logo_id');
    $this->get(route('backend.media.preview', $media))->assertNotFound();
    $this->delete(route('backend.media.destroy', $media))->assertRedirect(route('backend.media.index'));
    $disk->assertMissing($media->path);
    $this->assertDatabaseMissing('media', ['id' => $media->id]);
});

test('a failed final database deletion leaves an unavailable row that can be retried', function () {
    $disk = Storage::fake('media');
    $media = phaseFiveImage();
    $fail = true;
    Media::deleting(function () use (&$fail) {
        if ($fail) {
            throw new RuntimeException('Simulated database deletion failure.');
        }
    });
    $service = app(App\Services\MediaService::class);

    expect(fn () => $service->delete($media))->toThrow(RuntimeException::class, 'Simulated database deletion failure.');
    expect($media->fresh()->deletion_started_at)->not->toBeNull();
    $disk->assertMissing($media->path);
    expect(Media::query()->available()->whereKey($media->id)->exists())->toBeFalse();

    $fail = false;
    $service->delete($media);
    $this->assertDatabaseMissing('media', ['id' => $media->id]);
});
