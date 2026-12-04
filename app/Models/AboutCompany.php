<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AboutCompany extends Model
{
    public const ID = 1;

    public const PAGE_ROUTE = 'frontend.about';

    public const REQUIRED_FIELDS = ['eyebrow', 'heading', 'introduction', 'description'];

    public const FIELDS = [
        'eyebrow' => 120,
        'heading' => 160,
        'introduction' => 1000,
        'description' => 10000,
        'mission' => 2000,
        'vision' => 2000,
        'values' => 2000,
        'cta_label' => 100,
    ];

    public const IMAGES = ['primary_image_id', 'secondary_image_id'];

    public $incrementing = false;

    protected $fillable = [
        'eyebrow_fa', 'eyebrow_ps', 'eyebrow_en',
        'heading_fa', 'heading_ps', 'heading_en',
        'introduction_fa', 'introduction_ps', 'introduction_en',
        'description_fa', 'description_ps', 'description_en',
        'mission_fa', 'mission_ps', 'mission_en',
        'vision_fa', 'vision_ps', 'vision_en',
        'values_fa', 'values_ps', 'values_en',
        'cta_label_fa', 'cta_label_ps', 'cta_label_en',
        ...self::IMAGES, 'cta_destination', 'is_published', 'is_visible',
    ];

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'is_visible' => 'boolean'];
    }

    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('is_published', true)->where('is_visible', true);
    }

    #[Scope]
    protected function referencesImage(Builder $query, int $id): void
    {
        $query->where(fn (Builder $images) => $images->where('primary_image_id', $id)->orWhere('secondary_image_id', $id));
    }

    public function localized(string $field): ?string
    {
        return $this->getAttribute($field.'_'.app()->getLocale());
    }

    public function primaryImage(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'primary_image_id');
    }

    public function secondaryImage(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'secondary_image_id');
    }
}
