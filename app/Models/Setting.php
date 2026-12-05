<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Setting extends Model
{
    public const ID = 1;

    public const LOCALIZED_FIELDS = [
        'company_name' => 160,
        'slogan' => 255,
        'description' => 1500,
        'address' => 255,
        'seo_title' => 160,
        'seo_description' => 320,
    ];

    public const PHONE_FIELDS = ['phone_primary', 'phone_secondary', 'whatsapp'];

    public const CONTACT_FIELDS = [
        'contact_heading' => 160,
        'contact_intro' => 1200,
        'business_hours' => 320,
    ];

    public const URL_FIELDS = ['website_url', 'map_url', 'facebook_url', 'instagram_url', 'linkedin_url', 'youtube_url'];

    public const BRAND_PRESETS = ['navy-gold', 'navy'];

    public $incrementing = false;

    protected $fillable = [
        'company_name_fa', 'company_name_ps', 'company_name_en',
        'slogan_fa', 'slogan_ps', 'slogan_en',
        'description_fa', 'description_ps', 'description_en',
        'address_fa', 'address_ps', 'address_en',
        'seo_title_fa', 'seo_title_ps', 'seo_title_en',
        'seo_description_fa', 'seo_description_ps', 'seo_description_en',
        'logo_id', 'favicon_id', 'brand_preset', 'email', 'hero_autoplay', 'hero_interval',
        'quality_visible', 'quality_heading_fa', 'quality_heading_ps', 'quality_heading_en',
        'quality_intro_fa', 'quality_intro_ps', 'quality_intro_en',
        'contact_heading_fa', 'contact_heading_ps', 'contact_heading_en',
        'contact_intro_fa', 'contact_intro_ps', 'contact_intro_en',
        'business_hours_fa', 'business_hours_ps', 'business_hours_en',
        'contact_map_verified', 'inquiry_notifications',
        ...self::PHONE_FIELDS, ...self::URL_FIELDS,
    ];

    protected function casts(): array
    {
        return [
            'hero_autoplay' => 'boolean', 'hero_interval' => 'integer', 'quality_visible' => 'boolean',
            'contact_map_verified' => 'boolean', 'inquiry_notifications' => 'boolean',
        ];
    }

    public static function isMapUrl(?string $url): bool
    {
        return $url !== null && filter_var($url, FILTER_VALIDATE_URL) !== false
            && preg_match('~\Ahttps://(?:(?:www\.)?google\.com/maps(?:[/?#]|\z)|(?:www\.)?openstreetmap\.org/(?:node|way|relation)/[0-9]+(?:[?#]|\z))~i', $url) === 1;
    }

    public static function current(): self
    {
        return static::query()->with(['logo', 'favicon'])->findOrFail(self::ID);
    }

    public function localized(string $field): ?string
    {
        return $this->getAttribute($field.'_'.app()->getLocale());
    }

    public function logo(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'logo_id');
    }

    public function favicon(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'favicon_id');
    }
}
