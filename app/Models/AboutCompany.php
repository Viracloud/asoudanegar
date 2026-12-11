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

    public const LINK_DESTINATIONS = [self::PAGE_ROUTE, 'frontend.contact'];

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
        'about_tab_label' => 60,
        'vision_tab_label' => 60,
        'contact_tab_label' => 60,
        'contact_tab_description' => 2000,
        'statistic_label' => 120,
        'checklist_item_one' => 160,
        'checklist_item_two' => 160,
        'checklist_item_three' => 160,
        'overlay_heading' => 160,
        'overlay_link_label' => 100,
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
        'about_tab_label_fa', 'about_tab_label_ps', 'about_tab_label_en',
        'vision_tab_label_fa', 'vision_tab_label_ps', 'vision_tab_label_en',
        'contact_tab_label_fa', 'contact_tab_label_ps', 'contact_tab_label_en',
        'contact_tab_description_fa', 'contact_tab_description_ps', 'contact_tab_description_en',
        'statistic_label_fa', 'statistic_label_ps', 'statistic_label_en',
        'checklist_item_one_fa', 'checklist_item_one_ps', 'checklist_item_one_en',
        'checklist_item_two_fa', 'checklist_item_two_ps', 'checklist_item_two_en',
        'checklist_item_three_fa', 'checklist_item_three_ps', 'checklist_item_three_en',
        'overlay_heading_fa', 'overlay_heading_ps', 'overlay_heading_en',
        'overlay_link_label_fa', 'overlay_link_label_ps', 'overlay_link_label_en',
        'statistic_value', 'statistic_visible', 'overlay_destination',
        ...self::IMAGES, 'cta_destination', 'is_published', 'is_visible',
    ];

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'is_visible' => 'boolean', 'statistic_visible' => 'boolean'];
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
