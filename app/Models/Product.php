<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Product extends Model
{
    public const FIELDS = ['name' => 160, 'summary' => 500, 'description' => 12000, 'slug' => 160, 'dosage_form' => 120, 'strength' => 120, 'manufacturer' => 160, 'country_of_origin' => 120, 'packaging' => 240];

    public const PAGE_ROUTE = 'frontend.products.index';

    public const SPECIFICATIONS = ['dosage_form', 'strength', 'manufacturer', 'country_of_origin', 'packaging'];

    protected $fillable = [
        'name_fa', 'name_ps', 'name_en',
        'summary_fa', 'summary_ps', 'summary_en',
        'description_fa', 'description_ps', 'description_en',
        'slug_fa', 'slug_ps', 'slug_en',
        'dosage_form_fa', 'dosage_form_ps', 'dosage_form_en',
        'strength_fa', 'strength_ps', 'strength_en',
        'manufacturer_fa', 'manufacturer_ps', 'manufacturer_en',
        'country_of_origin_fa', 'country_of_origin_ps', 'country_of_origin_en',
        'packaging_fa', 'packaging_ps', 'packaging_en',
        'category_id', 'image_id', 'is_featured', 'show_on_homepage', 'display_order', 'is_published',
    ];

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'is_featured' => 'boolean', 'show_on_homepage' => 'boolean'];
    }

    public function image(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'image_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class);
    }

    public function gallery(): BelongsToMany
    {
        return $this->belongsToMany(Media::class, 'product_gallery')->orderByPivot('display_order');
    }

    public function scopeSearch(Builder $query, string $search, array $locales): void
    {
        if ($search !== '') {
            $pattern = '%'.addcslashes($search, '\\%_').'%';
            $query->where(function (Builder $names) use ($pattern, $locales) {
                foreach ($locales as $locale) {
                    $names->orWhereLike('name_'.$locale, $pattern);
                }
            });
        }
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true)->whereHas('category', fn (Builder $category) => $category->published());
    }

    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('display_order')->orderBy('id');
    }

    public function localized(string $field, ?string $locale = null): ?string
    {
        return $this->getAttribute($field.'_'.($locale ?? app()->getLocale()));
    }
}
