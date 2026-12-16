<?php

use App\Models\AboutCompany;
use App\Models\BusinessArea;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Service;

test('all public internal content routes use one localized cover and hierarchy-aware breadcrumbs', function () {
    $titles = [
        'fa' => ['about' => 'درباره شرکت', 'area' => 'حوزه فعالیت', 'service' => 'خدمت', 'category' => 'دسته محصول', 'product' => 'محصول'],
        'ps' => ['about' => 'د شرکت په اړه', 'area' => 'د فعالیت برخه', 'service' => 'خدمت', 'category' => 'د محصول کټګوري', 'product' => 'محصول'],
        'en' => ['about' => 'About the company', 'area' => 'Business area', 'service' => 'Service', 'category' => 'Product category', 'product' => 'Product'],
    ];

    $about = AboutCompany::query()->findOrFail(AboutCompany::ID);
    foreach (array_keys(config('locales.supported')) as $locale) {
        $about->setAttribute('banner_title_'.$locale, $titles[$locale]['about']);
    }
    $about->forceFill([
        'is_published' => true,
        'is_visible' => true,
        'introduction_visible' => false,
        'principles_visible' => false,
        'why_visible' => false,
        'about_statistics_visible' => false,
        'collaboration_visible' => false,
    ])->save();

    $localizedFields = [];
    foreach (array_keys(config('locales.supported')) as $locale) {
        $localizedFields += [
            'title_'.$locale => $titles[$locale]['area'],
            'summary_'.$locale => 'Summary',
            'description_'.$locale => 'Description',
            'slug_'.$locale => 'area-'.$locale,
        ];
    }
    $area = BusinessArea::query()->create($localizedFields + ['is_published' => true]);

    $localizedFields = [];
    foreach (array_keys(config('locales.supported')) as $locale) {
        $localizedFields += [
            'title_'.$locale => $titles[$locale]['service'],
            'summary_'.$locale => 'Summary',
            'description_'.$locale => 'Description',
            'slug_'.$locale => 'service-'.$locale,
        ];
    }
    $service = Service::query()->create($localizedFields + ['is_published' => true]);

    $localizedFields = [];
    foreach (array_keys(config('locales.supported')) as $locale) {
        $localizedFields += [
            'name_'.$locale => $titles[$locale]['category'],
            'description_'.$locale => 'Description',
            'slug_'.$locale => 'category-'.$locale,
        ];
    }
    $category = ProductCategory::query()->create($localizedFields + ['is_published' => true]);

    $localizedFields = [];
    foreach (array_keys(config('locales.supported')) as $locale) {
        $localizedFields += [
            'name_'.$locale => $titles[$locale]['product'],
            'summary_'.$locale => 'Summary',
            'description_'.$locale => 'Description',
            'slug_'.$locale => 'product-'.$locale,
        ];
    }
    $product = Product::query()->create($localizedFields + [
        'category_id' => $category->id,
        'is_published' => true,
    ]);

    foreach ($titles as $locale => $localized) {
        $paths = [
            "/{$locale}/about",
            "/{$locale}/contact",
            "/{$locale}/business-areas",
            "/{$locale}/business-areas/area-{$locale}",
            "/{$locale}/services",
            "/{$locale}/services/service-{$locale}",
            "/{$locale}/products",
            "/{$locale}/products?category=category-{$locale}",
            "/{$locale}/products/product-{$locale}",
        ];

        foreach ($paths as $path) {
            $response = $this->get($path)->assertOk()
                ->assertSee('<figure class="page-cover">', false)
                ->assertSee('<nav class="page-breadcrumb"', false)
                ->assertSee('aria-current="page"', false)
                ->assertSee('<html lang="'.config('locales.supported.'.$locale.'.lang').'" dir="'.config('locales.supported.'.$locale.'.dir').'">', false);

            expect(preg_match_all('/<h1\b/', $response->getContent()))->toBe(1);
        }

        $this->get("/{$locale}/about")
            ->assertSee('<h1 id="page-heading">'.$localized['about'].'</h1>', false);
        $this->get("/{$locale}/business-areas/area-{$locale}")
            ->assertSee('<h1 id="page-heading">'.$localized['area'].'</h1>', false)
            ->assertSee(route('frontend.business-areas.index', ['locale' => $locale]));
        $this->get("/{$locale}/services/service-{$locale}")
            ->assertSee('<h1 id="page-heading">'.$localized['service'].'</h1>', false)
            ->assertSee(route('frontend.services.index', ['locale' => $locale]));
        $this->get("/{$locale}/products?category=category-{$locale}")
            ->assertSee('<h1 id="page-heading">'.$localized['category'].'</h1>', false)
            ->assertSee(route('frontend.products.index', ['locale' => $locale]));
        $this->get("/{$locale}/products/product-{$locale}")
            ->assertSee('<h1 id="page-heading">'.$localized['product'].'</h1>', false)
            ->assertSee($localized['category'])
            ->assertSee(route('frontend.products.index', ['locale' => $locale]));
    }
});
