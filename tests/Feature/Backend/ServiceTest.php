<?php

use App\Models\Service;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\Storage;

function serviceContent(int $imageId, array $overrides = []): array
{
    $fields = [
        'image_id' => $imageId,
        'is_published' => 1,
        'show_on_homepage' => 1,
        'display_order' => 10,
    ];
    foreach (['fa' => 'فعالیت', 'ps' => 'سوداګري', 'en' => 'sample-service'] as $locale => $slug) {
        $fields['title_'.$locale] = 'Area '.$locale;
        $fields['summary_'.$locale] = 'Summary '.$locale;
        $fields['description_'.$locale] = '<script>escaped</script>';
        $fields['slug_'.$locale] = $slug;
    }

    return $overrides + $fields;
}

test('service management requires a verified administrator', function () {
    $this->get('/admin/services')->assertRedirect(route('login'));
    $this->actingAs(User::factory()->create())->post('/admin/services')->assertForbidden();
    $this->actingAs(aboutAdmin(['email_verified_at' => null]))->get('/admin/services/create')
        ->assertRedirect(route('verification.notice'));
    $this->actingAs(aboutAdmin())->get('/admin/services/create')->assertOk();
});

test('drafts are searchable and previewable privately and protect referenced media until deleted', function () {
    Storage::fake('media');
    $image = aboutImage();
    $this->actingAs(aboutAdmin())->withSession(['backend_locale' => 'en'])->post('/admin/services', [
        'title_en' => 'Searchable draft', 'slug_en' => 'draft', 'is_published' => 0,
        'show_on_homepage' => 1, 'display_order' => 0, 'image_id' => $image->id,
    ])->assertSessionHasNoErrors();

    $service = Service::sole();
    $this->get('/admin/services?search=Searchable')->assertOk()->assertSee('Searchable draft');
    $this->get('/admin/services?search=missing')->assertOk()->assertDontSee('Searchable draft');
    $this->get(route('backend.services.show', $service))->assertOk()->assertSee('Searchable draft')
        ->assertHeader('Cache-Control', 'no-store, private');
    $this->get('/en/services/draft')->assertNotFound();
    $this->get('/en/services/images/'.$image->id)->assertNotFound();
    $this->get('/en')->assertDontSee('class="services-section--home"', false);
    $this->delete('/admin/media/'.$image->id)->assertSessionHasErrors(['media' => __('services.referenced_image')]);
    $this->delete(route('backend.services.destroy', $service))->assertRedirect('/admin/services');
    $this->assertModelMissing($service);
    $this->assertModelExists($image);
});

test('publication requires translations and existing media and enforces localized slug uniqueness', function () {
    Storage::fake('media');
    $image = aboutImage();
    $this->actingAs(aboutAdmin())->post('/admin/services', serviceContent($image->id, [
        'title_fa' => '', 'summary_ps' => '', 'slug_en' => '../bad',
    ]))->assertSessionHasErrors(['title_fa', 'summary_ps', 'slug_en']);
    $this->post('/admin/services', serviceContent(999999))->assertSessionHasErrors('image_id');
    $this->post('/admin/services', serviceContent($image->id))->assertSessionHasNoErrors();
    $this->post('/admin/services', serviceContent($image->id))->assertSessionHasErrors(['slug_fa', 'slug_ps', 'slug_en']);

    expect(fn () => Service::query()->create(['slug_en' => 'sample-service']))->toThrow(UniqueConstraintViolationException::class);
    Storage::disk('media')->delete($image->path);
    $this->put(route('backend.services.update', Service::sole()), serviceContent($image->id))
        ->assertSessionHasErrors('image_id');
});

test('published services are ordered and localized and homepage visibility is independent', function () {
    Storage::fake('media');
    $image = aboutImage();
    $first = Service::query()->create(serviceContent($image->id, ['title_en' => 'First visible']));
    Service::query()->create(serviceContent($image->id, [
        'title_en' => 'Second visible', 'slug_en' => 'export', 'slug_fa' => 'صادرات',
        'slug_ps' => 'لېږد', 'display_order' => 20, 'show_on_homepage' => 0,
    ]));
    $homepage = $this->get('/en')->assertOk();
    expect(str($homepage->getContent())->before('</main>')->toString())
        ->toContain('First visible')->not->toContain('Second visible');
    $homepage->assertSee('Second visible');
    $this->get('/en/services')->assertSeeInOrder(['First visible', 'Second visible']);
    $this->get('/en/services/sample-service')->assertOk()->assertSee('<script>escaped</script>')
        ->assertDontSee('<script>escaped</script>', false)
        ->assertSee(route('frontend.services.show', ['locale' => 'ps', 'slug' => 'سوداګري']))
        ->assertSee('rel="canonical" href="'.url('/en/services/sample-service').'"', false);
    $this->get('/ps/services/sample-service')->assertNotFound();
    $this->get(route('frontend.services.show', ['locale' => 'ps', 'slug' => 'سوداګري']))->assertOk()->assertSee('Area ps');
    $this->get('/en/services/images/'.$image->id)->assertOk();
    $this->actingAs(aboutAdmin())->put(route('backend.services.update', $first), serviceContent($image->id, ['is_published' => 0]))
        ->assertSessionHasNoErrors();
    $this->get('/en/services/sample-service')->assertNotFound();
    $this->get('/en/services/images/'.$image->id)->assertOk();
});

test('administrator can manage localized section copy and use the listing in menus', function () {
    $this->actingAs(aboutAdmin())->put('/admin/services/section', [
        'services_heading_fa' => 'فعالیت‌ها', 'services_intro_fa' => null,
        'services_heading_ps' => 'فعالیتونه', 'services_intro_ps' => null,
        'services_heading_en' => 'Activities heading', 'services_intro_en' => '<img onerror=alert(1)>',
    ])->assertSessionHasNoErrors();
    $this->get('/en/services')->assertOk()->assertSee('Activities heading')->assertSee('<img onerror=alert(1)>')
        ->assertDontSee('<img onerror=alert(1)>', false);
    $navigation = app(\App\Services\PublicNavigation::class);
    expect($navigation->resolve('route', Service::PAGE_ROUTE, 'en'))->toBeNull()
        ->and($navigation->resolve('route', Service::PAGE_ROUTE, 'en', validateOnly: true))->toBe(url('/en/services'));
});

test('service lists paginate after filtering and retain their ordering', function () {
    Storage::fake('media');
    $image = aboutImage();
    foreach (range(22, 1) as $order) {
        Service::query()->create(serviceContent($image->id, [
            'title_en' => 'Matching service '.str_pad((string) $order, 2, '0', STR_PAD_LEFT),
            'slug_en' => 'sample-en-'.$order, 'slug_fa' => 'sample-fa-'.$order, 'slug_ps' => 'sample-ps-'.$order,
            'display_order' => $order, 'is_published' => $order <= 13,
        ]));
    }

    $listing = $this->get('/en/services')->assertSeeInOrder(['Matching service 01', 'Matching service 12']);
    expect(str($listing->getContent())->before('</main>')->toString())->not->toContain('Matching service 13');
    $listing->assertSee('Matching service 13');
    $this->get('/ps/services')->assertOk()->assertSee(__('pagination.next', [], 'ps'));
    $this->get('/en/services?page=2')->assertSee('Matching service 13')->assertDontSee('Matching service 14');
    $this->actingAs(aboutAdmin())->withSession(['backend_locale' => 'en'])
        ->get('/admin/services?search=Matching&page=2')->assertOk()
        ->assertSeeInOrder(['Matching service 21', 'Matching service 22'])->assertDontSee('Matching service 20');
});

test('the optional localized service contact button uses the existing contact section', function () {
    Storage::fake('media');
    $image = aboutImage();
    $this->actingAs(aboutAdmin())->post('/admin/services', serviceContent($image->id, [
        'cta_label_en' => 'Ask about this service', 'slug_ps' => '0',
    ]))->assertSessionHasNoErrors();

    $detail = '/en/services/sample-service';
    $this->get($detail)->assertOk()->assertDontSee('Ask about this service')
        ->assertSee(route('frontend.services.show', ['locale' => 'ps', 'slug' => '0']));
    $settings = \App\Models\Setting::current();
    $settings->email = 'contact@example.test';
    $settings->save();
    $this->get($detail)->assertOk()->assertSee('href="#site-footer"', false)->assertSee('Ask about this service');
});
