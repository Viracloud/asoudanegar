<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BusinessArea extends Model
{
    public const PAGE_ROUTE = 'frontend.business-areas.index';

    public const FIELDS = ['title' => 160, 'summary' => 500, 'description' => 12000, 'slug' => 160];

    public const IMAGES = ['primary_image_id', 'secondary_image_id'];

    protected $fillable = [
        'title_fa', 'title_ps', 'title_en', 'summary_fa', 'summary_ps', 'summary_en',
        'description_fa', 'description_ps', 'description_en', 'slug_fa', 'slug_ps', 'slug_en',
        ...self::IMAGES, 'display_order', 'is_published', 'show_on_homepage',
    ];

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'show_on_homepage' => 'boolean'];
    }

    public function primaryImage(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'primary_image_id');
    }

    public function secondaryImage(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'secondary_image_id');
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('display_order')->orderBy('id');
    }

    public function scopeReferencesImage(Builder $query, int $id): void
    {
        $query->where(fn (Builder $images) => $images->where('primary_image_id', $id)->orWhere('secondary_image_id', $id));
    }

    public function localized(string $field, ?string $locale = null): ?string
    {
        return $this->getAttribute($field.'_'.($locale ?? app()->getLocale()));
    }
}
