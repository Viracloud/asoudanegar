<?php

namespace App\Services;

use App\Models\Menu;
use App\Models\MenuItem;
use Closure;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MenuEditor
{
    public function saveItem(Menu $menu, ?MenuItem $item, array $attributes): void
    {
        $this->edit($menu, function (Menu $lockedMenu) use ($item, $attributes) {
            $item = $item ? $lockedMenu->items()->findOrFail($item->id) : $lockedMenu->items()->make();
            $hasChildren = $item->exists && $item->children()->exists();
            $parentId = $attributes['parent_id'];
            $isCta = (bool) $attributes['is_cta'];

            if ($parentId !== null) {
                $parent = $lockedMenu->items()->find($parentId);
                if (! $parent || $parent->is($item) || $parent->parent_id !== null || $parent->is_cta || $hasChildren) {
                    throw ValidationException::withMessages(['parent_id' => __('navigation.invalid_parent')]);
                }
            }

            if ($isCta && ($parentId !== null || $hasChildren || $lockedMenu->items()
                ->where('is_cta', true)->whereKeyNot($item->id ?? 0)->exists())) {
                throw ValidationException::withMessages(['is_cta' => __('navigation.invalid_cta')]);
            }

            $item->fill($attributes)->save();
        });
    }

    public function deleteItem(Menu $menu, MenuItem $item): void
    {
        $this->edit($menu, function (Menu $lockedMenu) use ($item) {
            $item = $lockedMenu->items()->findOrFail($item->id);
            if ($item->children()->exists()) {
                throw ValidationException::withMessages(['delete' => __('navigation.item_has_children')]);
            }

            $item->delete();
        });
    }

    public function deleteMenu(Menu $menu): void
    {
        $this->edit($menu, function (Menu $lockedMenu) {
            if ($lockedMenu->items()->exists()) {
                throw ValidationException::withMessages(['delete' => __('navigation.menu_has_items')]);
            }

            $lockedMenu->delete();
        });
    }

    private function edit(Menu $menu, Closure $operation): void
    {
        DB::transaction(fn () => $operation(Menu::query()->lockForUpdate()->findOrFail($menu->id)), attempts: 3);
    }
}
