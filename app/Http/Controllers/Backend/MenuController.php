<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\SaveMenuRequest;
use App\Models\Menu;
use App\Services\MenuEditor;
use App\Services\PublicNavigation;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', Menu::class);

        $menus = Menu::query()->withCount('items')->orderBy('location')->get();

        return view('backend.menus.index', compact('menus'));
    }

    public function create(): View
    {
        Gate::authorize('create', Menu::class);

        return view('backend.menus.edit', ['menu' => new Menu(['location' => Menu::HEADER, 'is_active' => true])]);
    }

    public function store(SaveMenuRequest $request): RedirectResponse
    {
        $menu = new Menu;
        $this->save($request, $menu);

        return to_route('backend.menus.edit', $menu)->with('status', __('navigation.saved'));
    }

    public function edit(Menu $menu, PublicNavigation $navigation): View
    {
        Gate::authorize('update', $menu);

        $menuItems = $menu->items()->ordered()->get();
        $items = $menuItems->groupBy('parent_id');
        $previewUrls = $menuItems->mapWithKeys(fn ($item) => [
            $item->id => $navigation->resolve($item->link_type, $item->destination, app()->getLocale()),
        ]);

        return view('backend.menus.edit', compact('menu', 'items', 'previewUrls'));
    }

    public function show(Menu $menu): Response
    {
        Gate::authorize('viewAny', Menu::class);

        return response()->view('backend.menus.show', [
            'menu' => $menu->load(['items' => fn ($query) => $query->ordered()]),
        ])->header('Cache-Control', 'private, no-store');
    }

    public function update(SaveMenuRequest $request, Menu $menu): RedirectResponse
    {
        $this->save($request, $menu);

        return to_route('backend.menus.edit', $menu)->with('status', __('navigation.saved'));
    }

    public function destroy(Menu $menu, MenuEditor $editor): RedirectResponse
    {
        Gate::authorize('delete', $menu);
        $editor->deleteMenu($menu);

        return to_route('backend.menus.index')->with('status', __('navigation.deleted'));
    }

    private function save(SaveMenuRequest $request, Menu $menu): void
    {
        try {
            $menu->fill($request->validated())->save();
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['location' => __('navigation.duplicate_menu')]);
        }
    }
}
