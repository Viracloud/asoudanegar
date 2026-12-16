<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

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

    public const FOOTER_FIELDS = [
        'footer_quick_heading' => 160,
        'footer_business_heading' => 160,
        'footer_contact_heading' => 160,
        'footer_copyright' => 160,
    ];

    public const EMAIL_FORM_FIELDS = [
        'footer_follow_up_heading' => 160,
        'footer_follow_up_description' => 360,
        'footer_follow_up_button_label' => 48,
    ];

    public const FOOTER_VISIBILITY = [
        'footer_company_visible',
        'footer_quick_visible',
        'footer_business_visible',
        'footer_contact_visible',
    ];

    public const PHONE_FIELDS = ['phone_primary', 'phone_secondary', 'whatsapp'];

    public const CONTACT_FIELDS = [
        'contact_heading' => 160,
        'contact_intro' => 1200,
        'business_hours' => 320,
    ];

    public const PRODUCT_PAGE_FIELDS = [
        'products_heading' => 160,
        'products_intro' => 500,
    ];

    public const COVER_VISIBILITY_FIELDS = [
        'activities_intro_visible',
        'services_intro_visible',
        'products_intro_visible',
        'contact_intro_visible',
    ];

    public const SOCIAL_URL_FIELDS = ['facebook_url', 'instagram_url', 'linkedin_url', 'youtube_url'];

    public const URL_FIELDS = ['website_url', 'map_url', ...self::SOCIAL_URL_FIELDS];

    public const BRAND_PRESETS = ['navy-gold', 'navy'];

    public $incrementing = false;

    public const LOCALIZED_LOGO_FIELDS = ['logo_en_id', 'logo_rtl_id', 'logo_dark_en_id', 'logo_dark_rtl_id'];

    public const PAGE_COVER_MEDIA_FIELDS = [
        'page_cover_id',
        'business_areas_cover_id',
        'services_cover_id',
        'products_cover_id',
        'contact_cover_id',
    ];

    public const BRAND_MEDIA_FIELDS = [
        'logo_id', ...self::LOCALIZED_LOGO_FIELDS, 'favicon_id', ...self::PAGE_COVER_MEDIA_FIELDS,
    ];

    protected $fillable = [
        'company_name_fa', 'company_name_ps', 'company_name_en',
        'slogan_fa', 'slogan_ps', 'slogan_en',
        'description_fa', 'description_ps', 'description_en',
        'address_fa', 'address_ps', 'address_en',
        'seo_title_fa', 'seo_title_ps', 'seo_title_en',
        'seo_description_fa', 'seo_description_ps', 'seo_description_en',
        ...self::BRAND_MEDIA_FIELDS, 'brochure_path', 'brand_preset', 'email', 'hero_autoplay', 'hero_interval',
        'quality_visible', 'quality_heading_fa', 'quality_heading_ps', 'quality_heading_en',
        'quality_intro_fa', 'quality_intro_ps', 'quality_intro_en',
        'contact_heading_fa', 'contact_heading_ps', 'contact_heading_en',
        'contact_intro_fa', 'contact_intro_ps', 'contact_intro_en',
        'products_heading_fa', 'products_heading_ps', 'products_heading_en',
        'products_intro_fa', 'products_intro_ps', 'products_intro_en',
        'business_hours_fa', 'business_hours_ps', 'business_hours_en',
        'contact_map_verified', 'inquiry_notifications',
        ...self::COVER_VISIBILITY_FIELDS,
        'footer_follow_up_heading_fa', 'footer_follow_up_heading_ps', 'footer_follow_up_heading_en',
        'footer_follow_up_description_fa', 'footer_follow_up_description_ps', 'footer_follow_up_description_en',
        'footer_follow_up_button_label_fa', 'footer_follow_up_button_label_ps', 'footer_follow_up_button_label_en',
        'footer_quick_heading_fa', 'footer_quick_heading_ps', 'footer_quick_heading_en',
        'footer_business_heading_fa', 'footer_business_heading_ps', 'footer_business_heading_en',
        'footer_contact_heading_fa', 'footer_contact_heading_ps', 'footer_contact_heading_en',
        'footer_copyright_fa', 'footer_copyright_ps', 'footer_copyright_en',
        ...self::FOOTER_VISIBILITY,
        ...self::PHONE_FIELDS, ...self::URL_FIELDS,
    ];

    protected function casts(): array
    {
        return [
            'hero_autoplay' => 'boolean', 'hero_interval' => 'integer', 'quality_visible' => 'boolean',
            'contact_map_verified' => 'boolean', 'inquiry_notifications' => 'boolean',
            ...array_fill_keys([...self::FOOTER_VISIBILITY, ...self::COVER_VISIBILITY_FIELDS], 'boolean'),
        ];
    }

    public static function isMapUrl(?string $url): bool
    {
        return $url !== null && filter_var($url, FILTER_VALIDATE_URL) !== false
            && preg_match('~\Ahttps://(?:(?:www\.)?google\.com/maps(?:[/?#]|\z)|(?:www\.)?openstreetmap\.org/(?:node|way|relation)/[0-9]+(?:[?#]|\z))~i', $url) === 1;
    }

    public static function current(): self
    {
        return static::query()->with(['logo', 'logoEn', 'logoRtl', 'logoDarkEn', 'logoDarkRtl', 'favicon'])->findOrFail(self::ID);
    }

    public function localized(string $field): ?string
    {
        return $this->getAttribute($field.'_'.app()->getLocale());
    }

    public function logo(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'logo_id');
    }

    public function logoEn(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'logo_en_id');
    }

    public function logoRtl(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'logo_rtl_id');
    }

    public function logoDarkEn(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'logo_dark_en_id');
    }

    public function logoDarkRtl(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'logo_dark_rtl_id');
    }

    public function brandLogoMedia(string $locale, bool $dark = false): ?Media
    {
        if ($dark) {
            $candidates = [$locale === 'en' ? $this->logoDarkEn : $this->logoDarkRtl];
        } else {
            $candidates = [$locale === 'en' ? $this->logoEn : $this->logoRtl, $this->logo];
        }

        foreach ($candidates as $media) {
            if ($media && ! $media->deletion_started_at && Storage::disk('media')->exists($media->path)) {
                return $media;
            }
        }

        return null;
    }

    /** @return array{src: string, width: int, height: int, alt: ?string, dark: bool} */
    public function brandLogo(string $locale, bool $dark = false): array
    {
        $media = $dark ? $this->brandLogoMedia($locale, dark: true) : null;
        $hasDarkVariant = $media !== null;
        $media ??= $this->brandLogoMedia($locale);

        if ($media) {
            return [
                'src' => route('frontend.branding.image', ['locale' => $locale, 'kind' => $hasDarkVariant ? 'logo-dark' : 'logo']),
                'width' => $media->width,
                'height' => $media->height,
                'alt' => $media->alt(),
                'dark' => $hasDarkVariant,
            ];
        }

        $variant = $locale === 'en' ? 'en' : 'rtl';

        return [
            'src' => asset("assets/frontend/images/brand-logo-{$variant}.png"),
            'width' => 840,
            'height' => $variant === 'en' ? 284 : 258,
            'alt' => null,
            'dark' => false,
        ];
    }

    public function favicon(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'favicon_id');
    }

    public function pageCover(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'page_cover_id');
    }

    public function businessAreasCover(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'business_areas_cover_id');
    }

    public function servicesCover(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'services_cover_id');
    }

    public function productsCover(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'products_cover_id');
    }

    public function contactCover(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'contact_cover_id');
    }
}
