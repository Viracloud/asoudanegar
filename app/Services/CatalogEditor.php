<?php

namespace App\Services;

use App\Models\Media;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class CatalogEditor
{
    public function save(Product|ProductCategory $record, array $attributes): Product|ProductCategory
    {
        $gallery = $attributes['gallery'] ?? [];
        unset($attributes['gallery']);
        $attributes += array_fill_keys($record->getFillable(), null);

        try {
            return DB::transaction(function () use ($record, $attributes, $gallery) {
                $imageIds = $gallery;
                if ($attributes['image_id'] !== null) {
                    $imageIds[] = $attributes['image_id'];
                }

                $images = Media::query()->available()->whereKey($imageIds)->orderBy('id')->lockForUpdate()->get()->keyBy('id');
                foreach ($imageIds as $id) {
                    $image = $images->get($id);
                    if (! $image || ! isset(Media::FORMATS[$image->mime_type]) || ! Storage::disk('media')->exists($image->path)) {
                        $field = (int) $id === (int) $attributes['image_id'] ? 'image_id' : 'gallery';
                        throw ValidationException::withMessages([$field => __('cms.unavailable_image')]);
                    }
                }

                if ($record instanceof Product && $attributes['category_id'] !== null) {
                    $category = ProductCategory::query()->lockForUpdate()->find($attributes['category_id']);
                    if (! $category || ($attributes['is_published'] && ! $category->is_published)) {
                        throw ValidationException::withMessages(['category_id' => __('catalog.invalid_category')]);
                    }
                }

                $current = $record->exists
                    ? $record->newQuery()->lockForUpdate()->findOrFail($record->id)
                    : $record->newInstance();
                $current->fill($attributes)->save();
                if ($current instanceof Product) {
                    $positions = [];
                    foreach ($gallery as $position => $id) {
                        $positions[$id] = ['display_order' => $position];
                    }
                    $current->gallery()->sync($positions);
                }

                return $current;
            }, 3);
        } catch (UniqueConstraintViolationException $exception) {
            foreach (array_keys(config('locales.supported')) as $locale) {
                $field = 'slug_'.$locale;
                if (str_contains($exception->getMessage(), $record->getTable().'_'.$field.'_unique')) {
                    throw ValidationException::withMessages([$field => __('validation.unique', ['attribute' => __('catalog.slug')])]);
                }
            }

            throw $exception;
        }
    }
}
