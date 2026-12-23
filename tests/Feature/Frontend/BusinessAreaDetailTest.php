<?php

use App\Models\BusinessArea;
use App\Models\Setting;

function businessAreaDetailTestRecord(bool $published = true): BusinessArea
{
    $attributes = [
        'display_order' => 10,
        'is_published' => $published,
        'show_on_homepage' => false,
    ];

    foreach (array_keys(config('locales.supported')) as $locale) {
        $attributes += [
            'title_'.$locale => ($published ? 'Business area ' : 'Unpublished business area ').$locale,
            'summary_'.$locale => 'Localized introduction '.$locale,
            'description_'.$locale => "First paragraph {$locale}.\nSecond paragraph.",
            'slug_'.$locale => 'business-area-'.$locale.($published ? '' : '-draft'),
        ];
    }

    return BusinessArea::query()->create($attributes);
}

test('business area details render localized content and published navigation only', function () {
    businessAreaDetailTestRecord();
    businessAreaDetailTestRecord(published: false);

    foreach (config('locales.supported') as $locale => $metadata) {
        $response = $this->get('/'.$locale.'/business-areas/business-area-'.$locale)
            ->assertOk()
            ->assertSee('Business area '.$locale)
            ->assertSee('Localized introduction '.$locale)
            ->assertSee('First paragraph '.$locale)
            ->assertSee('Second paragraph.')
            ->assertSee('aria-current="page"', false)
            ->assertSee('<html lang="'.$metadata['lang'].'" dir="'.$metadata['dir'].'">', false)
            ->assertDontSee('Unpublished business area '.$locale);

        expect(preg_match_all('/<h1\b/', $response->getContent()))->toBe(1);
    }

    $this->get('/en/business-areas/business-area-en-draft')->assertNotFound();
});

test('business area details reuse configured collaboration and global contact settings', function () {
    businessAreaDetailTestRecord();

    $settings = Setting::query()->findOrFail(Setting::ID);
    $attributes = [
        'business_areas_collaboration_visible' => true,
        'business_areas_collaboration_primary_destination' => 'frontend.contact',
        'phone_primary' => '+93700000000',
        'email' => 'business@example.test',
    ];

    foreach (array_keys(config('locales.supported')) as $locale) {
        $attributes += [
            'business_areas_collaboration_heading_'.$locale => 'Collaboration heading '.$locale,
            'business_areas_collaboration_description_'.$locale => 'Collaboration description '.$locale,
            'business_areas_collaboration_primary_label_'.$locale => 'Contact us '.$locale,
        ];
    }

    $settings->forceFill($attributes)->save();

    $this->get('/en/business-areas/business-area-en')
        ->assertOk()
        ->assertSee('Collaboration heading en')
        ->assertSee('Collaboration description en')
        ->assertSee('business@example.test')
        ->assertSee('tel:+93700000000', false)
        ->assertSee(route('frontend.contact', ['locale' => 'en']));
});
