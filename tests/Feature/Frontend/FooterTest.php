<?php

use App\Models\BusinessArea;
use App\Models\Menu;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;

test('administrators manage footer settings and the footer menu through existing screens', function () {
    $settings = route('backend.settings.update');
    $menus = route('backend.menus.store');
    $payload = ['identifier' => 'quick-links', 'location' => Menu::FOOTER, 'is_active' => true];

    $this->put($settings)->assertRedirect(route('login'));
    $this->post($menus, $payload)->assertRedirect(route('login'));
    $this->actingAs(User::factory()->create())->put($settings)->assertForbidden();
    $this->post($menus, $payload)->assertForbidden();

    $admin = User::factory()->create(['is_admin' => true]);
    $this->actingAs($admin)->get(route('backend.settings.edit'))->assertOk()->assertSee('panel-footer');
    $this->put($settings, [
        'brand_preset' => 'navy-gold',
        'footer_quick_heading_en' => 'Incomplete',
        'footer_contact_visible' => 'invalid',
    ])->assertSessionHasErrors(['footer_quick_heading_fa', 'footer_quick_heading_ps', 'footer_contact_visible']);

    $this->put($settings, [
        'brand_preset' => 'navy-gold',
        'footer_contact_visible' => '0',
        'footer_copyright_fa' => 'حقوق نمونه',
        'footer_copyright_ps' => 'د بېلګې حقوق',
        'footer_copyright_en' => 'Example rights',
    ])->assertRedirect(route('backend.settings.edit'))->assertSessionHasNoErrors();
    expect(Setting::current()->footer_contact_visible)->toBeFalse();

    Menu::create(['identifier' => 'main', 'location' => Menu::HEADER, 'is_active' => true]);
    $this->get(route('backend.menus.index'))->assertSee(route('backend.menus.create'));
    $this->post($menus, $payload)->assertRedirect();
    $menu = Menu::where('location', Menu::FOOTER)->sole();
    $item = ['label_fa' => 'خانه', 'label_ps' => 'کورپاڼه', 'label_en' => 'Footer home',
        'parent_id' => null, 'link_type' => 'route', 'destination' => 'frontend.home',
        'sort_order' => 0, 'is_active' => true, 'new_window' => false, 'is_cta' => false];
    $this->post(route('backend.menus.items.store', $menu), ['link_type' => 'external', 'destination' => 'javascript:alert(1)'] + $item)
        ->assertSessionHasErrors('destination');
    $this->post(route('backend.menus.items.store', $menu), $item)->assertRedirect()->assertSessionHasNoErrors();
    $this->post($menus, ['identifier' => 'duplicate'] + $payload)->assertSessionHasErrors('location');
    $this->get('/en')->assertSee('Footer home')->assertSee(now()->year.' · Example rights')
        ->assertDontSee('href="'.route('dashboard').'"', false);
});

test('the email form copy can be edited or reset independently in each language', function () {
    $settings = route('backend.email-form.update');
    $editor = route('backend.email-form.edit');
    $headingKey = 'footer_follow_up_heading_fa';
    $descriptionKey = 'footer_follow_up_description_fa';
    $buttonKey = 'footer_follow_up_button_label_fa';
    $heading = 'Follow-up <sample>';
    $description = 'Description <sample>';
    $button = 'Send <sample>';

    $this->get($editor)->assertRedirect(route('login'));
    $this->put($settings)->assertRedirect(route('login'));
    $this->actingAs(User::factory()->create())->get($editor)->assertForbidden();
    $this->put($settings)->assertForbidden();
    $this->actingAs(User::factory()->create(['is_admin' => true]));
    $this->get($editor)->assertOk()->assertHeader('Cache-Control', 'no-store, private')
        ->assertSee('name="'.$headingKey.'"', false)->assertSee('name="'.$descriptionKey.'"', false)
        ->assertSee('name="'.$buttonKey.'"', false);
    $this->put($settings, [
        $headingKey => str_repeat('A', 161),
        $descriptionKey => str_repeat('A', 361),
        $buttonKey => str_repeat('A', 49),
    ])->assertSessionHasErrors([$headingKey, $descriptionKey, $buttonKey]);
    $this->put($settings, [
        $headingKey => $heading, $descriptionKey => $description, $buttonKey => $button,
        'footer_follow_up_heading_ps' => 'Follow-up in Pashto', 'brand_preset' => 'navy',
    ])->assertRedirect($editor)->assertSessionHasNoErrors();
    expect(Setting::current()->brand_preset)->toBe('navy-gold');

    $this->get('/fa')->assertSee($heading)->assertDontSee($heading, false)
        ->assertSee($description)->assertDontSee($description, false)
        ->assertSee($button)->assertDontSee($button, false);
    $this->get('/ps')->assertSee('Follow-up in Pashto')->assertDontSee($heading);
    $this->get('/en')->assertSee(__('footer.cta_title', [], 'en'))->assertDontSee($heading)
        ->assertSee(__('footer.cta_hint', [], 'en'))->assertSee(__('footer.cta_submit', [], 'en'));

    $this->put($settings, [$headingKey => '', $descriptionKey => '', $buttonKey => ''])
        ->assertRedirect($editor)->assertSessionHasNoErrors();
    $this->get('/fa')->assertSee(__('footer.cta_title', [], 'fa'))
        ->assertSee(__('footer.cta_hint', [], 'fa'))->assertSee(__('footer.cta_submit', [], 'fa'));
    $this->get('/ps')->assertSee('Follow-up in Pashto');
});

test('the footer localizes settings and filters unpublished content and unusable links', function (string $locale) {
    Setting::current()->update([
        "footer_quick_heading_$locale" => 'Quick <sample>',
        "footer_business_heading_$locale" => 'Business sample',
        "footer_contact_heading_$locale" => 'Contact sample',
        "description_$locale" => 'Company introduction',
        "address_$locale" => 'Company address',
        'phone_primary' => '+1 202 555 0142',
        'email' => 'company@example.test',
        'map_url' => 'https://www.google.com/maps?q=sample',
        'contact_map_verified' => true,
        'linkedin_url' => 'https://example.test/company',
        'facebook_url' => 'javascript:alert(1)',
    ]);
    $menu = Menu::create(['identifier' => 'footer', 'location' => Menu::FOOTER, 'is_active' => true]);
    $item = ['label_fa' => 'دری', 'label_ps' => 'پښتو', 'label_en' => 'English',
        'link_type' => 'external', 'destination' => 'https://example.test/legal',
        'sort_order' => 0, 'is_active' => true, 'new_window' => true, 'is_cta' => false];
    $menu->items()->create($item);
    $menu->items()->create(['is_active' => false, 'destination' => 'https://example.test/disabled'] + $item);
    $menu->items()->create(['destination' => 'javascript:alert(2)'] + $item);
    $menu->items()->create(['link_type' => 'route', 'destination' => 'frontend.products.index'] + $item);

    foreach ([BusinessArea::class => 'area', Service::class => 'service'] as $model => $name) {
        foreach ([true, false] as $published) {
            $slug = $published ? $name : 'draft-'.$name;
            $record = ['is_published' => $published, 'show_on_homepage' => false, 'display_order' => 0];
            foreach (['fa', 'ps', 'en'] as $language) {
                $record += ["title_$language" => "$slug $language", "slug_$language" => "$slug-$language",
                    "summary_$language" => 'Summary', "description_$language" => '<p>Description</p>'];
            }
            $model::create($record);
        }
    }
    foreach ([BusinessArea::class => 'area-extra', Service::class => 'service-extra'] as $model => $name) {
        $record = ['is_published' => true, 'show_on_homepage' => false, 'display_order' => 1];
        foreach (['fa', 'ps', 'en'] as $language) {
            $record += ["title_$language" => "$name $language", "slug_$language" => "$name-$language",
                "summary_$language" => 'Summary', "description_$language" => '<p>Description</p>'];
        }
        $model::create($record);
    }

    $response = $this->get("/$locale/contact")->assertOk();
    $html = str($response->getContent())->after('<footer class="site-footer"')->before('</footer>')->toString();
    expect($html)->toContain('Quick &lt;sample&gt;', 'Business sample', 'Contact sample', 'Company introduction',
        'Company address', 'tel:+12025550142', 'mailto:company@example.test', 'https://www.google.com/maps?q=sample',
        'https://example.test/legal', $item["label_$locale"], 'rel="noopener noreferrer"',
        "/$locale/business-areas/area-$locale", "/$locale/services/service-$locale")
        ->not->toContain('draft-area', 'draft-service', 'area-extra', 'service-extra', 'example.test/disabled',
            'javascript:', "/$locale/products");
    $businessLinks = str($html)->after('<nav aria-labelledby="footer-business-heading">')->before('</nav>')->toString();
    expect(substr_count($businessLinks, '<li>'))->toBe(4);

    $company = str($html)->after('site-footer__company')->before('<nav')->toString();
    expect($company)->toContain('site-footer__social', 'href="https://example.test/company" aria-label="LinkedIn"',
        'role="img" aria-label="Facebook"', 'role="img" aria-label="Instagram"', 'role="img" aria-label="TikTok"', 'role="img" aria-label="X"');

    $contact = str($html)->after('class="site-footer__contact"')->toString();
    expect($contact)->toContain('site-footer__contact-icon', '<bdi dir="ltr">+1 202 555 0142</bdi>')
        ->not->toContain('https://example.test/company');

    $menu->update(['is_active' => false]);
    $this->get("/$locale/contact")->assertDontSee('footer-quick-heading', false)
        ->assertDontSee('id="footer-contact"', false);
    Setting::current()->update(array_fill_keys(Setting::FOOTER_VISIBILITY, false));
    $this->get("/$locale/contact")->assertDontSee('site-footer__grid', false)->assertSee(now()->year.' ·');
})->with(['fa', 'ps', 'en']);
