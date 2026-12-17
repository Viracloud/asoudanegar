<?php

use App\Models\QualityCommitment;
use App\Models\User;
use App\Services\PublicNavigation;
use Illuminate\Support\Facades\Storage;

function qualitySection(array $overrides = []): array
{
    return $overrides + [
        'quality_visible' => 1,
        'quality_heading_fa' => 'کیفیت آزمایشی',
        'quality_heading_ps' => 'ازمایښتي کیفیت',
        'quality_heading_en' => 'Test quality',
        'quality_intro_fa' => 'معرفی آزمایشی',
        'quality_intro_ps' => 'ازمایښتي پېژندنه',
        'quality_intro_en' => 'Test introduction',
    ];
}

function qualityItem(array $overrides = []): array
{
    return $overrides + [
        'is_certificate' => 0, 'is_published' => 1, 'display_order' => 10,
        'title_fa' => 'تعهد آزمایشی', 'title_ps' => 'ازمایښتي ژمنه', 'title_en' => 'Test commitment',
        'description_fa' => 'متن آزمایشی', 'description_ps' => 'ازمایښتي متن', 'description_en' => '<script>escaped</script>',
    ];
}

test('quality management and preview require verified administrators', function () {
    $item = QualityCommitment::create(['title_en' => 'Draft']);
    $this->get('/admin/quality/'.$item->id)->assertRedirect(route('login'));
    $this->actingAs(User::factory()->create())->put('/admin/quality/section')->assertForbidden();
    $this->get('/admin/quality/'.$item->id)->assertForbidden();
    $this->actingAs(aboutAdmin(['email_verified_at' => null]))->get('/admin/quality')->assertRedirect(route('verification.notice'));
    $this->actingAs(aboutAdmin())->get('/admin/quality')->assertOk()
        ->assertSee('class="card mb-4 quality-section-settings"', false)
        ->assertSee(__('quality.save_section'))
        ->assertSee(__('quality.items'));
    $this->get('/admin/quality/create')->assertOk()
        ->assertSeeInOrder([
            'id="is_certificate"', 'id="quality-item-tab-fa"', 'name="image_id_upload"',
            'id="quality-certificate"', 'id="is_published"',
        ], false)
        ->assertSee(__('quality.save_item'));
});

test('incomplete quality drafts have a private preview and protect referenced media', function () {
    Storage::fake('media');
    $image = aboutImage();
    $this->actingAs(aboutAdmin())->post('/admin/quality', [
        'title_en' => 'Private quality draft', 'is_published' => 0, 'is_certificate' => 1,
        'certificate_evidence' => 'Private evidence reference',
        'display_order' => 0, 'image_id' => $image->id,
    ])->assertSessionHasNoErrors();

    $item = QualityCommitment::sole();
    $this->put('/admin/quality/section', qualitySection())->assertSessionHasNoErrors();
    $this->get('/admin/quality/'.$item->id)->assertOk()->assertHeader('Cache-Control', 'no-store, private')
        ->assertSee('Private quality draft')->assertSee('Private evidence reference');
    $this->get('/en')->assertDontSee('Private quality draft')->assertDontSee('id="quality"', false);
    $this->get('/en/quality/images/'.$image->id)->assertNotFound();
    $this->delete('/admin/media/'.$image->id)->assertSessionHasErrors('media');
    $this->delete('/admin/quality/'.$item->id)->assertRedirect('/admin/quality');
    $this->assertModelMissing($item);
    $this->assertModelExists($image);
});

test('publication requires all translations and usable media if selected', function () {
    Storage::fake('media');
    $image = aboutImage();
    $this->actingAs(aboutAdmin())->post('/admin/quality', qualityItem(['title_fa' => null, 'description_ps' => null]))
        ->assertSessionHasErrors(['title_fa', 'description_ps']);
    $this->put('/admin/quality/section', qualitySection(['quality_heading_en' => null]))
        ->assertSessionHasErrors('quality_heading_en');
    $this->post('/admin/quality', qualityItem(['image_id' => 999999]))->assertSessionHasErrors('image_id');
    Storage::disk('media')->delete($image->path);
    $this->post('/admin/quality', qualityItem(['image_id' => $image->id]))->assertSessionHasErrors('image_id');
    $this->post('/admin/quality', qualityItem())->assertSessionHasNoErrors();
});

test('visible published quality items appear in localized order with escaped text and conditional navigation', function () {
    $this->actingAs(aboutAdmin())->put('/admin/quality/section', qualitySection())->assertSessionHasNoErrors();
    $this->post('/admin/quality', qualityItem())->assertSessionHasNoErrors();
    $this->post('/admin/quality', qualityItem(['title_en' => 'First commitment', 'display_order' => 1]))->assertSessionHasNoErrors();
    $this->get('/en')->assertSeeInOrder(['Test quality', 'Test introduction', 'First commitment', 'Test commitment'])
        ->assertSee('<script>escaped</script>')->assertDontSee('<script>escaped</script>', false)
        ->assertSee('href="'.url('/en').'#quality"', false);
    $this->get('/fa')->assertSee('کیفیت آزمایشی')->assertSee('تعهد آزمایشی');
    $this->get('/ps')->assertSee('ازمایښتي کیفیت')->assertSee('ازمایښتي ژمنه');

    $this->put('/admin/quality/section', qualitySection(['quality_visible' => 0, 'quality_intro_en' => null]))
        ->assertSessionHasNoErrors();
    $this->get('/en')->assertDontSee('id="quality"', false)->assertDontSee('#quality');
    expect(app(PublicNavigation::class)->resolve('anchor', 'quality', 'en', validateOnly: true))->toBe(url('/en').'#quality');
});

test('certificates require evidence and explicit approval and their media follows publication and section visibility', function () {
    Storage::fake('media');
    $image = aboutImage();
    $certificate = qualityItem(['is_certificate' => 1, 'image_id' => $image->id]);
    $this->actingAs(aboutAdmin())->post('/admin/quality', $certificate + ['certificate_approved' => 0])
        ->assertSessionHasErrors(['certificate_approved', 'certificate_evidence']);

    $approved = ['certificate_approved' => 1, 'certificate_evidence' => 'Private evidence reference'] + $certificate;
    $this->post('/admin/quality', $approved)->assertSessionHasNoErrors();
    $item = QualityCommitment::sole();
    $this->assertTrue($item->certificate_approved);
    $url = '/en/quality/images/'.$image->id;
    $this->get($url)->assertNotFound();

    $this->put('/admin/quality/section', qualitySection())->assertSessionHasNoErrors();
    $this->get('/en')->assertSee('Test commitment')->assertDontSee('Private evidence reference');
    $this->get($url)->assertOk()->assertHeader('X-Content-Type-Options', 'nosniff');
    $this->put('/admin/quality/'.$item->id, ['is_published' => 0, 'certificate_approved' => 0] + $approved)
        ->assertSessionHasNoErrors();
    $this->get($url)->assertNotFound();
    $this->get('/en')->assertDontSee('id="quality"', false);

    $item->update(['is_published' => true]);
    $this->get($url)->assertNotFound();
    $this->get('/en')->assertDontSee('Test commitment');
});
