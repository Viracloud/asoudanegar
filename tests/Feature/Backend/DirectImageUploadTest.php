<?php

use App\Models\AboutCompany;
use App\Models\BusinessArea;
use App\Models\HeroSlide;
use App\Models\Media;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\QualityCommitment;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function uploadTestCategory(array $overrides = []): array
{
    $fields = ['display_order' => 0, 'is_published' => 1];
    foreach (['fa', 'ps', 'en'] as $locale) {
        $fields['name_'.$locale] = 'Test category '.$locale;
        $fields['description_'.$locale] = 'Synthetic category '.$locale;
        $fields['slug_'.$locale] = 'category-'.$locale;
    }

    return $overrides + $fields;
}

function uploadTestProduct(array $overrides = []): array
{
    $fields = ['display_order' => 0, 'is_published' => 1, 'is_featured' => 0, 'show_on_homepage' => 1];
    foreach (['fa', 'ps', 'en'] as $locale) {
        $fields['name_'.$locale] = 'Catalog record '.$locale;
        $fields['summary_'.$locale] = 'Synthetic summary '.$locale;
        $fields['description_'.$locale] = '<script>escaped</script>';
        $fields['slug_'.$locale] = 'catalog-record-'.$locale;
    }

    return $overrides + $fields;
}

test('administrators can upload directly from each content editor', function ($route, $model, $fields, $data, $update) {
    Storage::fake('media');
    $this->actingAs(User::factory()->create(['is_admin' => true]));
    $data = is_callable($data) ? $data() : $data;
    $formRoute = substr($route, 0, strrpos($route, '.')).($update ? '.edit' : '.create');
    foreach (['fa' => 'rtl', 'ps' => 'rtl', 'en' => 'ltr'] as $locale => $direction) {
        $form = $this->withSession(['backend_locale' => $locale])->get(route($formRoute))
            ->assertOk()->assertSee('enctype="multipart/form-data"', false)
            ->assertSee('dir="'.$direction.'"', false)->assertDontSee('cms.upload_limits');
        foreach ($fields as $field) {
            $form->assertSee('name="'.$field.'_upload"', false);
        }
    }

    foreach ($fields as $field) {
        $data[$field.'_upload'] = UploadedFile::fake()->image($field.'.png', 120, 60);
    }

    $this->post(route($route), $data + ($update ? ['_method' => 'PUT'] : []))->assertRedirect()->assertSessionHasNoErrors();
    $record = $model::sole();
    foreach ($fields as $field) {
        $image = Media::findOrFail($record->$field);
        expect($image->width)->toBe(120)->and($image->height)->toBe(60);
        Storage::disk('media')->assertExists($image->path);
        $this->get(route('backend.media.preview', $image))->assertOk();
    }
})->with([
    'settings and all brand images' => ['backend.settings.update', Setting::class, Setting::BRAND_MEDIA_FIELDS, ['brand_preset' => 'navy-gold'], true],
    'hero desktop and mobile' => ['backend.slides.store', HeroSlide::class, HeroSlide::IMAGE_FIELDS,
        ['publish' => 0, 'sort_order' => 0, 'alignment' => 'start', 'overlay' => 65], false],
    'about' => ['backend.about.update', AboutCompany::class, AboutCompany::IMAGES, ['is_published' => 0, 'is_visible' => 1], true],
    'business areas' => ['backend.business-areas.store', BusinessArea::class, BusinessArea::IMAGES,
        ['is_published' => 0, 'show_on_homepage' => 0, 'display_order' => 0], false],
    'services' => ['backend.services.store', Service::class, ['image_id'],
        ['is_published' => 0, 'show_on_homepage' => 0, 'display_order' => 0], false],
    'category' => ['backend.product-categories.store', ProductCategory::class, ['image_id'], fn () => uploadTestCategory(), false],
    'product' => ['backend.products.store', Product::class, ['image_id'],
        ['is_published' => 0, 'show_on_homepage' => 0, 'is_featured' => 0, 'display_order' => 0], false],
    'quality' => ['backend.quality.store', QualityCommitment::class, ['image_id'],
        ['is_published' => 0, 'is_certificate' => 0, 'display_order' => 0], false],
    'certificate' => ['backend.quality.store', QualityCommitment::class, ['image_id'],
        ['is_published' => 0, 'is_certificate' => 1, 'display_order' => 0], false],
]);

test('product editor preserves stored files and supports replacing and removing images and gallery entries', function () {
    Storage::fake('media');
    $this->actingAs(User::factory()->create(['is_admin' => true]));
    $publishedCategory = ProductCategory::create(uploadTestCategory());
    $data = uploadTestProduct(['category_id' => $publishedCategory->id]);
    $this->post(route('backend.products.store'), $data + [
        'image_id_upload' => UploadedFile::fake()->image('primary.png'),
        'gallery_uploads' => [UploadedFile::fake()->image('one.png'), UploadedFile::fake()->image('two.png')],
    ])->assertSessionHasNoErrors();
    $product = Product::sole();
    $original = $product->image;
    [$first, $second] = $product->gallery->modelKeys();
    $route = route('backend.products.update', $product);

    $this->post($route, $data + ['_method' => 'PUT'])->assertSessionHasNoErrors();
    expect($product->refresh()->image_id)->toBe($original->id)
        ->and($product->gallery->modelKeys())->toBe([$first, $second]);
    $this->post($route, $data + ['_method' => 'PUT', 'remove_image_id' => 1])->assertSessionHasErrors('image_id');

    $publishedCategory->update(['image_id' => $original->id]);
    $this->post($route, $data + [
        '_method' => 'PUT',
        'image_id_upload' => UploadedFile::fake()->image('replacement.png'),
        'gallery_remove' => [$first => 1],
        'gallery_uploads' => [UploadedFile::fake()->image('third.png')],
    ])->assertSessionHasNoErrors();
    $product->refresh();
    expect($product->image_id)->not->toBe($original->id)
        ->and($product->gallery->first()->id)->toBe($second)
        ->and($product->gallery->pluck('original_name')->all())->toBe(['two.png', 'third.png']);
    $replacement = $product->image;
    $this->post($route, ['is_published' => 0] + $data + ['_method' => 'PUT'])->assertSessionHasNoErrors();
    $this->get('/en/products/images/'.$replacement->id)->assertNotFound();
    $this->post($route, ['is_published' => 0] + $data + [
        '_method' => 'PUT', 'remove_image_id' => 1,
    ])->assertSessionHasNoErrors();
    expect($product->refresh()->image_id)->toBeNull();
    $this->assertModelExists($replacement);
    $this->delete(route('backend.media.destroy', $original))->assertSessionHasErrors('media');
    Storage::disk('media')->assertExists($original->path);
});

test('invalid and unauthorized direct uploads write no records or files', function () {
    Storage::fake('media');
    $url = route('backend.products.store');
    $data = uploadTestProduct(['is_published' => 0]);

    $this->post($url, $data + ['image_id_upload' => UploadedFile::fake()->image('valid.png')])
        ->assertRedirect(route('login'));
    $this->actingAs(User::factory()->create())->post($url, $data + [
        'image_id_upload' => UploadedFile::fake()->image('valid.png'),
    ])->assertForbidden();
    $this->actingAs(User::factory()->create(['is_admin' => true]))->post($url, $data + [
        'image_id_upload' => UploadedFile::fake()->image('photo.php'),
        'gallery_uploads' => [UploadedFile::fake()->createWithContent('fake.png', 'not an image')],
    ])->assertSessionHasErrors(['image_id_upload', 'gallery_uploads.0']);
    $this->post($url, $data + [
        'image_id_upload' => UploadedFile::fake()->image('unsafe:name.png'),
    ])->assertSessionHasErrors('image_id_upload');
    expect(Media::count())->toBe(0)->and(Storage::disk('media')->allFiles())->toBe([]);
});

test('direct uploads roll back files and records after downstream validation or write failure', function () {
    Storage::fake('media');
    $this->actingAs(User::factory()->create(['is_admin' => true]));
    $url = route('backend.products.store');
    $category = ProductCategory::create(uploadTestCategory(['is_published' => 0]));
    $this->post($url, uploadTestProduct(['category_id' => $category->id]) + [
        'image_id_upload' => UploadedFile::fake()->image('primary.png'),
        'gallery_uploads' => [UploadedFile::fake()->image('gallery.png')],
    ])->assertSessionHasErrors('category_id');
    expect(Media::count())->toBe(0)->and(Storage::disk('media')->allFiles())->toBe([]);

    Product::creating(function () {
        throw new RuntimeException('Simulated product write failure');
    });
    $this->post($url, uploadTestProduct(['is_published' => 0]) + [
        'image_id_upload' => UploadedFile::fake()->image('failed.png'),
    ])->assertServerError();
    expect(Product::count())->toBe(0)->and(Media::count())->toBe(0)
        ->and(Storage::disk('media')->allFiles())->toBe([]);
});

test('a failed gallery storage write removes earlier uploads from the same save', function () {
    $disk = Storage::fake('media');
    $storage = Mockery::mock(\Illuminate\Filesystem\FilesystemAdapter::class);
    $storage->shouldReceive('put')->once()->ordered()->andReturnUsing(
        fn ($path, $stream) => $disk->put($path, $stream)
    );
    $storage->shouldReceive('put')->once()->ordered()->andReturn(false);
    $storage->shouldReceive('delete')->twice()->andReturnUsing(fn ($path) => $disk->delete($path));
    Storage::shouldReceive('disk')->with('media')->andReturn($storage);

    $this->actingAs(User::factory()->create(['is_admin' => true]))->post(
        route('backend.products.store'),
        uploadTestProduct(['is_published' => 0]) + [
            'image_id_upload' => UploadedFile::fake()->image('primary.png'),
            'gallery_uploads' => [UploadedFile::fake()->image('gallery.png')],
        ],
    )->assertServerError();

    expect(Product::count())->toBe(0)->and(Media::count())->toBe(0)->and($disk->allFiles())->toBe([]);
});
