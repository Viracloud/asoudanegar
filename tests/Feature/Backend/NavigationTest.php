<?php

use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\QueryException;

function navigationAdmin(array $attributes = []): User
{
    $admin = User::factory()->create($attributes);
    $admin->forceFill(['is_admin' => true])->save();

    return $admin;
}

function navigationMenu(array $attributes = []): Menu
{
    return Menu::create($attributes + ['identifier' => 'main', 'location' => 'header', 'is_active' => true]);
}

function navigationItemData(array $attributes = []): array
{
    return $attributes + [
        'parent_id' => null,
        'label_fa' => 'پیوند دری',
        'label_ps' => 'پښتو تړونی',
        'label_en' => 'English link',
        'link_type' => 'route',
        'destination' => 'frontend.home',
        'sort_order' => 10,
        'is_active' => true,
        'new_window' => false,
        'is_cta' => false,
    ];
}

test('navigation routes preserve the verified administrator gate', function () {
    $menu = navigationMenu();
    $item = $menu->items()->create(navigationItemData());
    $path = "/admin/menus/{$menu->id}/items/{$item->id}";

    $this->get('/admin/menus')->assertRedirect(route('login'));
    $this->delete($path)->assertRedirect(route('login'));

    $this->actingAs(User::factory()->create())->get('/admin/menus')->assertForbidden();
    $this->put($path, navigationItemData())->assertForbidden();

    $this->actingAs(navigationAdmin(['email_verified_at' => null]))
        ->get('/admin/menus')->assertRedirect(route('verification.notice'));
    $this->delete($path)->assertRedirect(route('verification.notice'));

    $this->actingAs(navigationAdmin())->get('/admin/menus')->assertOk();
    $this->assertDatabaseHas('menu_items', ['id' => $item->id]);
});

test('an administrator manages the menu and leaf items using localized fields', function () {
    $this->actingAs(navigationAdmin())->get('/admin/menus/create')->assertOk();
    $menuData = ['identifier' => 'primary', 'location' => 'header', 'is_active' => true];
    $this->post('/admin/menus', $menuData)->assertRedirect();
    $menu = Menu::sole();
    $path = "/admin/menus/{$menu->id}";
    $this->post('/admin/menus', $menuData)->assertSessionHasErrors(['identifier', 'location']);
    $this->put($path, ['identifier' => 'main'] + $menuData)->assertRedirect("$path/edit");
    expect($menu->fresh()->identifier)->toBe('main');
    $this->get("$path/edit")->assertOk();
    $this->get("$path/items/create")->assertOk();

    $this->post("$path/items", navigationItemData(['label_ps' => '']))->assertSessionHasErrors('label_ps');
    $this->post("$path/items", navigationItemData())->assertRedirect("$path/edit");
    $item = $menu->items()->sole();
    $this->get("$path/items/{$item->id}/edit")->assertOk();
    $this->put("$path/items/{$item->id}", navigationItemData(['label_en' => 'Edited', 'sort_order' => 65535]))
        ->assertRedirect("$path/edit");
    $this->assertDatabaseHas('menu_items', [
        'id' => $item->id, 'label_en' => 'Edited', 'label_fa' => 'پیوند دری', 'label_ps' => 'پښتو تړونی', 'sort_order' => 65535,
    ]);

    $this->delete($path)->assertSessionHasErrors('delete');
    $this->delete("$path/items/{$item->id}")->assertRedirect("$path/edit");
    $this->delete($path)->assertRedirect('/admin/menus');
    expect(Menu::count())->toBe(0)->and(MenuItem::count())->toBe(0);
});

test('hierarchy operations reject cycles, excessive depth, foreign or missing parents and unsafe deletion', function () {
    $menu = navigationMenu();
    $other = navigationMenu(['identifier' => 'fixture', 'location' => 'fixture']);
    $foreign = $other->items()->create(navigationItemData());
    $parent = $menu->items()->create(navigationItemData());
    $child = $menu->items()->create(navigationItemData(['parent_id' => $parent->id]));
    $root = $menu->items()->create(navigationItemData());
    $path = "/admin/menus/{$menu->id}/items";

    $this->actingAs(navigationAdmin());
    foreach ([$child->id, $foreign->id, 9999] as $invalidParent) {
        $this->post($path, navigationItemData(['parent_id' => $invalidParent]))->assertSessionHasErrors('parent_id');
    }
    foreach ([$parent->id, $child->id, $root->id] as $invalidParent) {
        $this->put("$path/{$parent->id}", navigationItemData(['parent_id' => $invalidParent]))
            ->assertSessionHasErrors('parent_id');
    }

    $this->put("$path/{$foreign->id}", navigationItemData())->assertNotFound();
    $this->delete("$path/{$parent->id}")->assertSessionHasErrors('delete');
    $this->put("$path/{$child->id}", navigationItemData(['parent_id' => $root->id]))->assertRedirect();
    $this->delete("$path/{$parent->id}")->assertRedirect();
    expect($child->fresh()->parent_id)->toBe($root->id);
});

test('database constraints prevent direct cross-menu parent assignment and deleting a referenced parent', function () {
    $menu = navigationMenu();
    $other = navigationMenu(['identifier' => 'fixture', 'location' => 'fixture']);
    $parent = $menu->items()->create(navigationItemData());
    $menu->items()->create(navigationItemData(['parent_id' => $parent->id]));

    expect(fn () => $other->items()->create(navigationItemData(['parent_id' => $parent->id])))
        ->toThrow(QueryException::class);
    expect(fn () => $parent->delete())->toThrow(QueryException::class);
});

test('link and ordering validation reject unsafe or unavailable values', function ($invalid) {
    $menu = navigationMenu();
    $this->actingAs(navigationAdmin())
        ->post("/admin/menus/{$menu->id}/items", navigationItemData($invalid))
        ->assertSessionHasErrors(array_keys($invalid) === ['sort_order'] ? 'sort_order' : 'destination');
    expect($menu->items()->count())->toBe(0);
})->with([
    'unknown route' => [['destination' => 'frontend.unknown.index']],
    'private route' => [['destination' => 'backend.dashboard']],
    'route parameters' => [['destination' => 'frontend.home?locale=xx']],
    'unavailable section' => [['link_type' => 'anchor', 'destination' => 'services']],
    'open redirect attempt' => [['link_type' => 'anchor', 'destination' => '//evil.example']],
    'script scheme' => [['link_type' => 'external', 'destination' => 'javascript:alert(1)']],
    'protocol relative' => [['link_type' => 'external', 'destination' => '//example.test']],
    'user info' => [['link_type' => 'external', 'destination' => 'https://trusted.test@evil.test']],
    'backslash' => [['link_type' => 'external', 'destination' => 'https://trusted.test\@evil.test']],
    'invalid order' => [['sort_order' => -1]],
]);

test('public navigation uses localized destinations and omits inactive or unavailable branches', function () {
    $menu = navigationMenu();
    $path = "/admin/menus/{$menu->id}/items";
    $this->actingAs(navigationAdmin())
        ->post($path, navigationItemData(['link_type' => 'external', 'destination' => 'https://example.test/partner', 'new_window' => true]))
        ->assertRedirect("/admin/menus/{$menu->id}/edit");
    $parent = $menu->items()->create(navigationItemData(['label_en' => 'Parent <safe>', 'sort_order' => 5]));
    $menu->items()->create(navigationItemData(['parent_id' => $parent->id, 'link_type' => 'anchor', 'destination' => 'activities', 'label_en' => 'Activities child']));
    $menu->items()->create(navigationItemData(['label_en' => 'Unavailable section', 'link_type' => 'anchor', 'destination' => 'services']));
    $menu->items()->create(navigationItemData(['label_en' => 'Unavailable route', 'destination' => 'frontend.products.index']));
    $menu->items()->create(navigationItemData(['label_en' => 'Unsafe old link', 'link_type' => 'external', 'destination' => 'javascript:alert(1)']));
    $inactive = $menu->items()->create(navigationItemData(['label_en' => 'Inactive parent', 'is_active' => false]));
    $menu->items()->create(navigationItemData(['label_en' => 'Hidden child', 'parent_id' => $inactive->id]));
    $menu->items()->create(navigationItemData(['label_en' => 'Inactive child', 'parent_id' => $parent->id, 'is_active' => false]));

    $this->get('/en')->assertOk()
        ->assertSeeInOrder(['Parent &lt;safe&gt;', 'Activities child', 'English link'], false)
        ->assertSee('/en#activities')->assertSee('target="_blank" rel="noopener noreferrer"', false)
        ->assertDontSee('Unavailable section')->assertDontSee('Unavailable route')->assertDontSee('Unsafe old link')
        ->assertDontSee('Inactive parent')->assertDontSee('Hidden child')->assertDontSee('Inactive child');
    $this->get('/fa')->assertOk()->assertSee('پیوند دری')->assertSee('/fa#activities')->assertDontSee('English link');
    $this->get('/ps')->assertOk()->assertSee('پښتو تړونی')->assertSee('/ps#activities')->assertDontSee('English link');

    $this->put("$path/{$parent->id}", navigationItemData(['label_en' => 'Parent moved', 'sort_order' => 12]))->assertRedirect();
    $this->get('/en')->assertSeeInOrder(['English link', 'Parent moved']);
    $menu->update(['is_active' => false]);
    $this->get('/en')->assertDontSee('id="site-navigation"', false);
});

test('fallback appears only for an unconfigured header and links to the localized contact page', function () {
    $this->get('/en')->assertSee('id="site-navigation"', false)
        ->assertSee('aria-current="page" data-current-page', false)
        ->assertSee('/en#activities')->assertSee('/en/contact')->assertDontSee('/en#site-footer');

    Setting::current()->update(['phone_primary' => '+93 700 000 000', 'email' => 'contact@example.test']);
    $this->get('/ps')->assertSee('/ps/contact')->assertSeeInOrder([
        'site-topbar__contacts', 'tel:+93700000000', 'mailto:contact@example.test',
        'language-selector', 'site-navbar', 'site-nav-link--featured',
    ], false);

    $menu = navigationMenu();
    $this->get('/en')->assertDontSee('id="site-navigation"', false);
    $menu->delete();
    $this->get('/en')->assertSee('id="site-navigation"', false);
});

test('a featured link must be the only featured top-level leaf', function () {
    $menu = navigationMenu();
    $path = "/admin/menus/{$menu->id}/items";
    $this->actingAs(navigationAdmin())
        ->post($path, navigationItemData(['is_cta' => true]))->assertRedirect();
    $featured = $menu->items()->sole();
    $this->post($path, navigationItemData(['parent_id' => $featured->id]))->assertSessionHasErrors('parent_id');
    $this->post($path, navigationItemData(['is_cta' => true]))->assertSessionHasErrors('is_cta');
    $this->get('/en')->assertSeeInOrder([
        'language-selector', 'site-navbar', 'id="site-navigation"', 'site-nav-link--featured',
    ], false);
});

test('the top bar renders social icons and links only configured destinations', function () {
    Setting::current()->update([
        'facebook_url' => 'https://www.facebook.com/company-example',
        'instagram_url' => 'javascript:alert(1)',
    ]);

    $this->get('/en')->assertOk()->assertSeeInOrder([
        'language-selector', 'aria-hidden="true">|</span>', 'site-topbar__social',
        'href="https://www.facebook.com/company-example" aria-label="Facebook"',
        'role="img" aria-label="Instagram"', 'role="img" aria-label="TikTok"', 'role="img" aria-label="X"',
    ], false)->assertDontSee('javascript:alert(1)', false);
});
