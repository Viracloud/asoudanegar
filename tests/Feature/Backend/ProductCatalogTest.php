<?php

use App\Models\Media;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\User;
use App\Services\MediaService;
use Illuminate\Database\QueryException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function catalogAdmin(array $attributes = []): User
{
    return User::factory()->create(['is_admin' => true] + $attributes);
}

function catalogImage(): Media
{
    return app(MediaService::class)->store(UploadedFile::fake()->image('catalog-test.png'), []);
}


function catalogCategory(array $overrides = []): array
{
    $fields = ['display_order' => 0, 'is_published' => 1];
    foreach (['fa', 'ps', 'en'] as $locale) {
        $fields['name_'.$locale] = 'Test category '.$locale;
        $fields['description_'.$locale] = 'Synthetic category '.$locale;
        $fields['slug_'.$locale] = 'category-'.$locale;
    }

    return $overrides + $fields;
}

function catalogProduct(array $overrides = []): array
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

test('catalog administration and preview require a verified administrator', function () {
    $draft = Product::create([]);
    $this->get(route('backend.products.show', $draft))->assertRedirect(route('login'));
    $this->actingAs(User::factory()->create())->post('/admin/product-categories')->assertForbidden();
    $this->get('/admin/products')->assertForbidden();
    $this->actingAs(catalogAdmin(['email_verified_at' => null]))->get('/admin/product-categories/create')
        ->assertRedirect(route('verification.notice'));
    $this->actingAs(catalogAdmin())->get('/admin/products/create')->assertOk();
    $this->get('/admin/product-categories/create')->assertOk();
});

test('category CRUD validates translations and slugs and protects categories containing drafts', function () {
    Storage::fake('media');
    $image = catalogImage();
    $this->actingAs(catalogAdmin())->post('/admin/product-categories', catalogCategory(['name_fa' => '', 'slug_ps' => '../invalid']))
        ->assertSessionHasErrors(['name_fa', 'slug_ps']);
    $this->post('/admin/product-categories', catalogCategory(['image_id' => $image->id]))->assertSessionHasNoErrors();
    $category = ProductCategory::sole();
    $this->post('/admin/product-categories', catalogCategory())->assertSessionHasErrors(['slug_fa', 'slug_ps', 'slug_en']);
    $this->delete(route('backend.media.destroy', $image))->assertSessionHasErrors('media');
    $this->get('/en/products/images/'.$image->id)->assertOk();
    $this->put(route('backend.product-categories.update', $category), catalogCategory([
        'display_order' => 12, 'is_published' => 0, 'image_id' => $image->id,
    ]))
        ->assertSessionHasNoErrors();
    $this->get('/en/products/images/'.$image->id)->assertNotFound();
    expect($category->refresh()->display_order)->toBe(12);
    $draft = Product::create(['category_id' => $category->id]);
    $this->delete(route('backend.product-categories.destroy', $category))->assertSessionHasErrors('category');
    expect(fn () => $category->delete())->toThrow(QueryException::class);
    $this->delete(route('backend.products.destroy', $draft))->assertRedirect('/admin/products');
    $this->delete(route('backend.product-categories.destroy', $category))->assertRedirect('/admin/product-categories');
    $this->assertModelMissing($category);
});

test('incomplete drafts can be searched and previewed privately and protect all referenced images', function () {
    Storage::fake('media');
    $primary = catalogImage();
    $gallery = catalogImage();
    $category = ProductCategory::create(catalogCategory());
    $this->actingAs(catalogAdmin())->withSession(['backend_locale' => 'en'])->post('/admin/products', [
        'name_en' => 'Searchable private draft', 'slug_en' => 'private-draft', 'is_published' => 0,
        'category_id' => $category->id, 'image_id' => $primary->id, 'gallery' => [$gallery->id],
        'is_featured' => 1, 'show_on_homepage' => 1, 'display_order' => 0,
    ])->assertSessionHasNoErrors();
    $draft = Product::sole();
    $this->get('/admin/products?search=Searchable&category='.$category->id)->assertOk()->assertSee('Searchable private draft');
    $this->get('/admin/products?search=Searchable&category=999999')->assertOk()->assertDontSee('Searchable private draft');
    $this->get(route('backend.products.show', $draft))->assertOk()->assertSee('Searchable private draft')
        ->assertHeader('Cache-Control', 'no-store, private');
    $this->get('/en/products/private-draft')->assertNotFound();
    $this->get('/en/products?search=Searchable')->assertDontSee('Searchable private draft');
    foreach ([$primary, $gallery] as $image) {
        $this->get('/en/products/images/'.$image->id)->assertNotFound();
        $this->delete(route('backend.media.destroy', $image))->assertSessionHasErrors('media');
        Storage::disk('media')->assertExists($image->path);
    }
    $this->delete(route('backend.products.destroy', $draft))->assertRedirect('/admin/products');
    $this->assertDatabaseMissing('product_gallery', ['product_id' => $draft->id]);
    $this->delete(route('backend.media.destroy', $gallery))->assertSessionHasNoErrors();
    $this->assertModelMissing($gallery);
});

test('publishing checks translations category slug storage and gallery integrity', function () {
    Storage::fake('media');
    $primary = catalogImage();
    $gallery = catalogImage();
    $category = ProductCategory::create(catalogCategory(['is_published' => 0]));
    $content = catalogProduct(['category_id' => $category->id, 'image_id' => $primary->id, 'gallery' => [$gallery->id]]);
    $this->actingAs(catalogAdmin())->post('/admin/products', ['name_en' => '', 'slug_fa' => '../bad', 'category_id' => 999999] + $content)
        ->assertSessionHasErrors(['name_en', 'slug_fa', 'category_id']);
    $this->post('/admin/products', $content)->assertSessionHasErrors('category_id');
    $category->update(['is_published' => 1]);
    $this->post('/admin/products', ['gallery' => [$primary->id, $primary->id]] + $content)
        ->assertSessionHasErrors(['gallery.0', 'gallery.1']);
    $this->post('/admin/products', ['gallery' => [999999]] + $content)->assertSessionHasErrors('gallery');
    $this->post('/admin/products', ['image_id' => null] + $content)->assertSessionHasErrors('image_id');
    $this->post('/admin/products', $content)->assertSessionHasNoErrors();
    $this->post('/admin/products', $content)->assertSessionHasErrors(['slug_fa', 'slug_ps', 'slug_en']);
    expect(fn () => Product::create(['slug_en' => 'catalog-record-en']))->toThrow(QueryException::class);
    $product = Product::sole();
    $this->put(route('backend.products.update', $product), ['gallery' => [], 'name_en' => 'Edited record'] + $content)
        ->assertSessionHasNoErrors();
    expect($product->refresh()->name_en)->toBe('Edited record');
    $this->assertDatabaseMissing('product_gallery', ['product_id' => $product->id]);
    Storage::disk('media')->delete($primary->path);
    $this->put(route('backend.products.update', $product), $content)->assertSessionHasErrors('image_id');
    $this->get('/en/products/images/'.$primary->id)->assertNotFound();
});

test('published details homepage and media use localized routes and follow category visibility', function () {
    Storage::fake('media');
    $primary = catalogImage();
    $gallery = catalogImage();
    $category = ProductCategory::create(catalogCategory());
    $product = Product::create(catalogProduct([
        'category_id' => $category->id, 'image_id' => $primary->id, 'dosage_form_en' => 'Synthetic specification',
    ]));
    $product->gallery()->attach($gallery, ['display_order' => 0]);
    Product::create(catalogProduct([
        'category_id' => $category->id, 'image_id' => $primary->id,
        'slug_en' => 'featured-en', 'slug_fa' => 'featured-fa', 'slug_ps' => 'featured-ps',
        'name_en' => 'Featured record', 'is_featured' => 1, 'display_order' => 9,
    ]));
    Product::create(catalogProduct([
        'category_id' => $category->id, 'image_id' => $primary->id,
        'slug_en' => 'catalog-only-en', 'slug_fa' => 'catalog-only-fa', 'slug_ps' => 'catalog-only-ps',
        'name_en' => 'Catalog only record', 'show_on_homepage' => 0,
    ]));
    $this->get('/en')->assertSeeInOrder(['Featured record', 'Catalog record en'])->assertDontSee('Catalog only record');
    $this->get('/en/products')->assertSee('Catalog only record');
    $this->get('/en/products/catalog-record-en')->assertOk()->assertSee('Synthetic specification')
        ->assertSee('<script>escaped</script>')->assertDontSee('<script>escaped</script>', false)
        ->assertSee('rel="canonical" href="'.url('/en/products/catalog-record-en').'"', false)
        ->assertSee('hreflang="ps-AF" href="'.url('/ps/products/catalog-record-ps').'"', false);
    $this->get('/ps/products/catalog-record-en')->assertNotFound();
    $this->get('/ps/products/catalog-record-ps')->assertOk()->assertSee('Catalog record ps')->assertDontSee('Synthetic specification');
    $this->get('/fa/products?category=category-fa')->assertSee('Catalog record fa')
        ->assertSee('hreflang="en" href="'.url('/en/products?category=category-en').'"', false);
    $this->get('/en/products/images/'.$gallery->id)->assertOk()->assertHeader('X-Content-Type-Options', 'nosniff');
    $this->actingAs(catalogAdmin())->put(route('backend.product-categories.update', $category), catalogCategory(['is_published' => 0]))
        ->assertSessionHasNoErrors();
    $this->get('/en')->assertDontSee('Catalog record en');
    $this->get('/en/products')->assertDontSee('Catalog record en');
    $this->get('/en/products/catalog-record-en')->assertNotFound();
    $this->get('/en/products/images/'.$gallery->id)->assertNotFound();
    $this->delete(route('backend.media.destroy', $gallery))->assertSessionHasErrors('media');
});

test('localized catalog search filters before pagination and preserves category and search', function () {
    Storage::fake('media');
    $image = catalogImage();
    $category = ProductCategory::create(catalogCategory());
    $other = ProductCategory::create(catalogCategory(['slug_fa' => 'other-fa', 'slug_ps' => 'other-ps', 'slug_en' => 'other-en']));
    foreach (range(1, 15) as $number) {
        Product::create(catalogProduct([
            'name_en' => 'Filter match '.str_pad((string) $number, 2, '0', STR_PAD_LEFT),
            'slug_en' => 'entry-en-'.$number, 'slug_fa' => 'entry-fa-'.$number, 'slug_ps' => 'entry-ps-'.$number,
            'category_id' => $number === 14 ? $other->id : $category->id, 'image_id' => $image->id,
            'display_order' => $number, 'is_published' => $number < 15,
        ]));
    }
    $url = '/en/products?category=category-en&search=Filter';
    $this->get($url)->assertOk()->assertSeeInOrder(['Filter match 01', 'Filter match 12'])
        ->assertDontSee('Filter match 13')->assertSee('search=Filter&amp;category=category-en&amp;page=2', false);
    $this->get($url.'&page=2')->assertOk()->assertSee('Filter match 13')->assertDontSee('Filter match 14')
        ->assertDontSee('Filter match 15');
    $this->get('/fa/products?search=Filter')->assertOk()->assertSee('Catalog record fa');
    $this->get('/en/products?search%5B%5D=Filter&category%5B%5D=category-en')->assertOk();
    $this->get('/en/products?category=unknown')->assertSee('No products found.');
    $this->get('/en/products?search=%25')->assertSee('No products found.');
});
