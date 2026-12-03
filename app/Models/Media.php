<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    public const FORMATS = [
        'image/jpeg' => ['jpg', 'jpeg'],
        'image/png' => ['png'],
        'image/webp' => ['webp'],
    ];

    public const METADATA = ['alt_fa', 'alt_ps', 'alt_en', 'source', 'license', 'focal_x', 'focal_y'];

    protected $fillable = [
        'path', 'original_name', 'mime_type', 'byte_size', 'width', 'height',
        ...self::METADATA,
    ];

    protected function casts(): array
    {
        return ['deletion_started_at' => 'datetime'];
    }

    #[Scope]
    protected function available(Builder $query): void
    {
        $query->whereNull('deletion_started_at');
    }

    public function alt(): ?string
    {
        return $this->getAttribute('alt_'.app()->getLocale());
    }
}
