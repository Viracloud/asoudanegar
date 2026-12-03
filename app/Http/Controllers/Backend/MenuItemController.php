<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\SaveMenuItemRequest;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Services\MenuEditor;
use App\Services\PublicNavigation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class MenuItemController extends Controller
{
    public function create(Menu $menu): View
    {
        return $this->form($menu, new MenuItem(['is_active' => true, 'sort_order' => 0]));
    }

    public function store(SaveMenuItemRequest $request, Menu $menu, MenuEditor $editor): RedirectResponse
    {
        $editor->saveItem($menu, null, $request->validated());

        return to_route('backend.menus.edit', $menu)->with('status', __('navigation.saved'));
    }

    public function edit(Menu $menu, MenuItem $item): View
    {
        return $this->form($menu, $item);
    }

    public function update(SaveMenuItemRequest $request, Menu $menu, MenuItem $item, MenuEditor $editor): RedirectResponse
    {
        $editor->saveItem($menu, $item, $request->validated());

        return to_route('backend.menus.edit', $menu)->with('status', __('navigation.saved'));
    }

    public function destroy(Menu $menu, MenuItem $item, MenuEditor $editor): RedirectResponse
    {
        Gate::authorize('update', $menu);
        $editor->deleteItem($menu, $item);

        return to_route('backend.menus.edit', $menu)->with('status', __('navigation.deleted'));
    }

    private function form(Menu $menu, MenuItem $item): View
    {
        Gate::authorize('update', $menu);

        $parents = $menu->items()->whereNull('parent_id')->where('is_cta', false)
            ->whereKeyNot($item->id ?? 0)->ordered()->get();

        $types = PublicNavigation::TYPES;
        $destinations = [PublicNavigation::HOME_ROUTE, ...PublicNavigation::ANCHORS];
        $hasChildren = $item->exists && $item->children()->exists();

        return view('backend.menus.item', compact('menu', 'item', 'parents', 'types', 'destinations', 'hasChildren'));
    }
}
