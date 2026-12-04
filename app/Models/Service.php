<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Service extends Model
{
    public const PAGE_ROUTE = 'frontend.services.index';

    public const FIELDS = ['title' => 160, 'summary' => 500, 'description' => 12000, 'slug' => 160, 'cta_label' => 100];


    protected $fillable = [
        'title_fa', 'title_ps', 'title_en', 'summary_fa', 'summary_ps', 'summary_en',
        'description_fa', 'description_ps', 'description_en', 'slug_fa', 'slug_ps', 'slug_en',
        'cta_label_fa', 'cta_label_ps', 'cta_label_en',
        'image_id', 'display_order', 'is_published', 'show_on_homepage',
    ];

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'show_on_homepage' => 'boolean'];
    }

    public function image(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'image_id');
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
        $query->where('image_id', $id);
    }

    public function localized(string $field, ?string $locale = null): ?string
    {
        return $this->getAttribute($field.'_'.($locale ?? app()->getLocale()));
    }
}
