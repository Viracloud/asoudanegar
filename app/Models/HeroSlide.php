<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HeroSlide extends Model
{
    public const FIELDS = ['headline' => 120, 'subtitle' => 100, 'description' => 5000, 'primary_label' => 60, 'secondary_label' => 60];

    public const ALIGNMENTS = ['start', 'center', 'end'];

    public const SLOTS = [1, 2, 3];

    public const IMAGE_FIELDS = ['desktop_image_id', 'mobile_image_id'];

    protected $fillable = [
        'headline_fa', 'headline_ps', 'headline_en', 'subtitle_fa', 'subtitle_ps', 'subtitle_en',
        'description_fa', 'description_ps', 'description_en',
        'primary_label_fa', 'primary_label_ps', 'primary_label_en', 'primary_type', 'primary_destination',
        'secondary_label_fa', 'secondary_label_ps', 'secondary_label_en', 'secondary_type', 'secondary_destination',
        'desktop_image_id', 'mobile_image_id', 'alignment', 'overlay', 'sort_order',
    ];

    protected $attributes = ['alignment' => 'start', 'overlay' => 65, 'sort_order' => 0];

    protected function casts(): array
    {
        return ['publication_slot' => 'integer', 'overlay' => 'integer', 'sort_order' => 'integer'];
    }

    public function localized(string $field, ?string $locale = null): ?string
    {
        return $this->getAttribute($field.'_'.($locale ?? app()->getLocale()));
    }

    public function desktopImage(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'desktop_image_id')->available();
    }

    public function mobileImage(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'mobile_image_id')->available();
    }

    #[Scope]
    protected function published(Builder $query): void
    {
        $query->whereNotNull('publication_slot');
    }

    #[Scope]
    protected function ordered(Builder $query): void
    {
        $query->orderBy('sort_order')->orderBy('id');
    }

    #[Scope]
    protected function referencesImage(Builder $query, int $id): void
    {
        $query->where(fn (Builder $query) => $query->where('desktop_image_id', $id)->orWhere('mobile_image_id', $id));
    }
}
