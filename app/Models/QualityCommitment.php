<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QualityCommitment extends Model
{
    public const FIELDS = ['title' => 160, 'description' => 12000];

    protected $fillable = [
        'title_fa', 'title_ps', 'title_en', 'description_fa', 'description_ps', 'description_en',
        'image_id', 'is_certificate', 'certificate_approved', 'certificate_evidence', 'is_published', 'display_order',
    ];

    protected $hidden = ['certificate_evidence'];

    protected function casts(): array
    {
        return ['is_certificate' => 'boolean', 'certificate_approved' => 'boolean', 'is_published' => 'boolean'];
    }

    public function image(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'image_id');
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true)->where(fn (Builder $items) => $items
            ->where('is_certificate', false)
            ->orWhere(fn (Builder $certificates) => $certificates
                ->where('certificate_approved', true)->where('certificate_evidence', '<>', '')));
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
