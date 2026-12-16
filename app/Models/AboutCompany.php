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
        'primary_image_alt' => 240,
        'secondary_image_alt' => 240,
        'collaboration_image_alt' => 240,
        'mission' => 2000,
        'vision' => 2000,
        'values' => 2000,
        'banner_title' => 160,
        'banner_subtitle' => 1000,
        'mission_title' => 160,
        'vision_title' => 160,
        'values_title' => 160,
        'why_eyebrow' => 120,
        'why_heading' => 160,
        'why_introduction' => 1000,
        'collaboration_heading' => 160,
        'collaboration_description' => 2000,
        'collaboration_primary_label' => 100,
        'collaboration_secondary_label' => 100,
        'seo_title' => 160,
        'seo_description' => 320,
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

    public const IMAGES = ['primary_image_id', 'secondary_image_id', 'banner_image_id', 'collaboration_image_id'];

    public const ICONS = ['target', 'eye', 'diamond', 'globe', 'handshake', 'box', 'calendar'];

    public const COLLABORATION_LINK_DESTINATIONS = ['frontend.contact', 'frontend.services.index', 'frontend.business-areas.index'];

    public $incrementing = false;

    protected $fillable = [
        'eyebrow_fa', 'eyebrow_ps', 'eyebrow_en',
        'heading_fa', 'heading_ps', 'heading_en',
        'introduction_fa', 'introduction_ps', 'introduction_en',
        'description_fa', 'description_ps', 'description_en',
        'mission_fa', 'mission_ps', 'mission_en',
        'vision_fa', 'vision_ps', 'vision_en',
        'values_fa', 'values_ps', 'values_en',
        'primary_image_alt_fa', 'primary_image_alt_ps', 'primary_image_alt_en',
        'secondary_image_alt_fa', 'secondary_image_alt_ps', 'secondary_image_alt_en',
        'collaboration_image_alt_fa', 'collaboration_image_alt_ps', 'collaboration_image_alt_en',
        'banner_title_fa', 'banner_title_ps', 'banner_title_en',
        'banner_subtitle_fa', 'banner_subtitle_ps', 'banner_subtitle_en',
        'mission_title_fa', 'mission_title_ps', 'mission_title_en',
        'vision_title_fa', 'vision_title_ps', 'vision_title_en',
        'values_title_fa', 'values_title_ps', 'values_title_en',
        'why_eyebrow_fa', 'why_eyebrow_ps', 'why_eyebrow_en',
        'why_heading_fa', 'why_heading_ps', 'why_heading_en',
        'why_introduction_fa', 'why_introduction_ps', 'why_introduction_en',
        'collaboration_heading_fa', 'collaboration_heading_ps', 'collaboration_heading_en',
        'collaboration_description_fa', 'collaboration_description_ps', 'collaboration_description_en',
        'collaboration_primary_label_fa', 'collaboration_primary_label_ps', 'collaboration_primary_label_en',
        'collaboration_secondary_label_fa', 'collaboration_secondary_label_ps', 'collaboration_secondary_label_en',
        'seo_title_fa', 'seo_title_ps', 'seo_title_en',
        'seo_description_fa', 'seo_description_ps', 'seo_description_en',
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
        'why_items', 'about_statistics',
        'mission_icon', 'vision_icon', 'values_icon',
        'banner_subtitle_visible', 'introduction_visible', 'introduction_cta_visible',
        'principles_visible', 'mission_visible', 'vision_visible', 'values_visible',
        'why_visible', 'about_statistics_visible', 'collaboration_visible',
        'collaboration_primary_visible', 'collaboration_secondary_visible',
        'collaboration_primary_destination', 'collaboration_secondary_destination',
        ...self::IMAGES, 'cta_destination', 'is_published', 'is_visible',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'is_visible' => 'boolean',
            'statistic_visible' => 'boolean',
            'why_items' => 'array',
            'about_statistics' => 'array',
            ...array_fill_keys([
                'banner_subtitle_visible', 'introduction_visible', 'introduction_cta_visible',
                'principles_visible', 'mission_visible', 'vision_visible', 'values_visible',
                'why_visible', 'about_statistics_visible', 'collaboration_visible',
                'collaboration_primary_visible', 'collaboration_secondary_visible',
            ], 'boolean'),
        ];
    }

    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('is_published', true)->where('is_visible', true);
    }

    #[Scope]
    protected function referencesImage(Builder $query, int $id): void
    {
        $query->where(function (Builder $images) use ($id): void {
            foreach (self::IMAGES as $index => $field) {
                $method = $index === 0 ? 'where' : 'orWhere';
                $images->{$method}($field, $id);
            }
        });
    }

    public function localized(string $field): ?string
    {
        return $this->getAttribute($field.'_'.app()->getLocale());
    }

    public function publishesImage(int $mediaId, string $locale): bool
    {
        if ((int) $this->primary_image_id === $mediaId || (int) $this->banner_image_id === $mediaId) {
            return true;
        }

        $whyItems = collect($this->why_items ?? [])->contains(
            fn ($item): bool => is_array($item) && ! empty($item['visible']) && filled($item['label_'.$locale] ?? null)
        );
        if ($this->why_visible && (int) $this->secondary_image_id === $mediaId
            && filled($this->getAttribute('why_heading_'.$locale)) && $whyItems) {
            return true;
        }

        $collaborationReady = $this->collaboration_visible
            && filled($this->getAttribute('collaboration_heading_'.$locale))
            && filled($this->getAttribute('collaboration_description_'.$locale));
        $collaborationUsesMedia = (int) $this->collaboration_image_id === $mediaId
            || ($this->collaboration_image_id === null && (int) $this->secondary_image_id === $mediaId);

        return $collaborationReady && $collaborationUsesMedia;
    }

    public function primaryImage(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'primary_image_id');
    }

    public function secondaryImage(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'secondary_image_id');
    }

    public function bannerImage(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'banner_image_id');
    }

    public function collaborationImage(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'collaboration_image_id');
    }
}
