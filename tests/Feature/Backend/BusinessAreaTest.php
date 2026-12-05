<?php

use App\Models\BusinessArea;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\Storage;

function businessAreaContent(int $imageId, array $overrides = []): array
{
    $fields = [
        'primary_image_id' => $imageId,
        'is_published' => 1,
        'show_on_homepage' => 1,
        'display_order' => 10,
    ];
    foreach (['fa' => 'فعالیت', 'ps' => 'سوداګري', 'en' => 'manufacturing'] as $locale => $slug) {
        $fields['title_'.$locale] = 'Area '.$locale;
        $fields['summary_'.$locale] = 'Summary '.$locale;
        $fields['description_'.$locale] = '<script>escaped</script>';
        $fields['slug_'.$locale] = $slug;
    }

    return $overrides + $fields;
}

test('business area management requires a verified administrator', function () {
    $this->get('/admin/business-areas')->assertRedirect(route('login'));
    $this->actingAs(User::factory()->create())->post('/admin/business-areas')->assertForbidden();
    $this->actingAs(aboutAdmin(['email_verified_at' => null]))->get('/admin/business-areas/create')
        ->assertRedirect(route('verification.notice'));
    $this->actingAs(aboutAdmin())->get('/admin/business-areas/create')->assertOk();
});

test('drafts are searchable and previewable privately and protect referenced media until deleted', function () {
    Storage::fake('media');
    $image = aboutImage();
    $this->actingAs(aboutAdmin())->withSession(['backend_locale' => 'en'])->post('/admin/business-areas', [
        'title_en' => 'Searchable draft', 'slug_en' => 'draft', 'is_published' => 0,
        'show_on_homepage' => 1, 'display_order' => 0, 'secondary_image_id' => $image->id,
    ])->assertSessionHasNoErrors();

    $area = BusinessArea::sole();
    $this->get('/admin/business-areas?search=Searchable')->assertOk()->assertSee('Searchable draft');
    $this->get('/admin/business-areas?search=missing')->assertOk()->assertDontSee('Searchable draft');
    $this->get(route('backend.business-areas.show', $area))->assertOk()->assertSee('Searchable draft')
        ->assertHeader('Cache-Control', 'no-store, private');
    $this->get('/en/business-areas/draft')->assertNotFound();
    $this->get('/en/business-areas/images/'.$image->id)->assertNotFound();
    $this->get('/en')->assertDontSee('class="home-activities"', false);
    $this->delete('/admin/media/'.$image->id)->assertSessionHasErrors(['media' => __('business-areas.referenced_image')]);
    $this->delete(route('backend.business-areas.destroy', $area))->assertRedirect('/admin/business-areas');
    $this->assertModelMissing($area);
    $this->assertModelExists($image);
});

test('publication requires translations and existing media and enforces localized slug uniqueness', function () {
    Storage::fake('media');
    $image = aboutImage();
    $this->actingAs(aboutAdmin())->post('/admin/business-areas', businessAreaContent($image->id, [
        'title_fa' => '', 'summary_ps' => '', 'slug_en' => '../bad', 'secondary_image_id' => 999999,
    ]))->assertSessionHasErrors(['title_fa', 'summary_ps', 'slug_en']);
    $this->post('/admin/business-areas', businessAreaContent(999999))->assertSessionHasErrors('primary_image_id');
    $this->post('/admin/business-areas', businessAreaContent($image->id))->assertSessionHasNoErrors();
    $this->post('/admin/business-areas', businessAreaContent($image->id))->assertSessionHasErrors(['slug_fa', 'slug_ps', 'slug_en']);

    expect(fn () => BusinessArea::query()->create(['slug_en' => 'manufacturing']))->toThrow(UniqueConstraintViolationException::class);
    Storage::disk('media')->delete($image->path);
    $this->put(route('backend.business-areas.update', BusinessArea::sole()), businessAreaContent($image->id))
        ->assertSessionHasErrors('primary_image_id');
});

test('published areas are ordered and localized and homepage visibility is independent', function () {
    Storage::fake('media');
    $image = aboutImage();
    $first = BusinessArea::query()->create(businessAreaContent($image->id, ['title_en' => 'First visible']));
    BusinessArea::query()->create(businessAreaContent($image->id, [
        'title_en' => 'Second visible', 'slug_en' => 'export', 'slug_fa' => 'صادرات',
        'slug_ps' => 'لېږد', 'display_order' => 20, 'show_on_homepage' => 0,
    ]));
    $homepage = $this->get('/en')->assertOk();
    expect(str($homepage->getContent())->before('</main>')->toString())
        ->toContain('First visible')->not->toContain('Second visible');
    $homepage->assertSee('Second visible');
    $this->get('/en/business-areas')->assertSeeInOrder(['First visible', 'Second visible']);
    $this->get('/en/business-areas/manufacturing')->assertOk()->assertSee('<script>escaped</script>')
        ->assertDontSee('<script>escaped</script>', false)
        ->assertSee(route('frontend.business-areas.show', ['locale' => 'ps', 'slug' => 'سوداګري']))
        ->assertSee('rel="canonical" href="'.url('/en/business-areas/manufacturing').'"', false);
    $this->get('/ps/business-areas/manufacturing')->assertNotFound();
    $this->get(route('frontend.business-areas.show', ['locale' => 'ps', 'slug' => 'سوداګري']))->assertOk()->assertSee('Area ps');
    $this->get('/en/business-areas/images/'.$image->id)->assertOk();
    $this->actingAs(aboutAdmin())->put(route('backend.business-areas.update', $first), businessAreaContent($image->id, ['is_published' => 0]))
        ->assertSessionHasNoErrors();
    $this->get('/en/business-areas/manufacturing')->assertNotFound();
    $this->get('/en/business-areas/images/'.$image->id)->assertOk();
});

test('administrator can manage localized section copy and use the listing in menus and CTAs', function () {
    $this->actingAs(aboutAdmin())->put('/admin/business-areas/section', [
        'activities_heading_fa' => 'فعالیت‌ها', 'activities_intro_fa' => null,
        'activities_heading_ps' => 'فعالیتونه', 'activities_intro_ps' => null,
        'activities_heading_en' => 'Activities heading', 'activities_intro_en' => '<img onerror=alert(1)>',
    ])->assertSessionHasNoErrors();
    $this->get('/en/business-areas')->assertOk()->assertSee('Activities heading')->assertSee('<img onerror=alert(1)>')
        ->assertDontSee('<img onerror=alert(1)>', false);
    $navigation = app(\App\Services\PublicNavigation::class);
    expect($navigation->resolve('route', BusinessArea::PAGE_ROUTE, 'en'))->toBeNull()
        ->and($navigation->resolve('route', BusinessArea::PAGE_ROUTE, 'en', validateOnly: true))->toBe(url('/en/business-areas'));
});
