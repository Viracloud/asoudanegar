<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Media;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Services\MediaService;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CatalogImageController
{
    public function __invoke(string $locale, Media $media, MediaService $images): StreamedResponse
    {
        abort_unless(isset(Media::FORMATS[$media->mime_type]), 404);
        $productImage = Product::query()->published()
            ->where(fn ($query) => $query->where('image_id', $media->id)->orWhereHas('gallery', fn ($gallery) => $gallery->whereKey($media->id)))
            ->exists();
        $categoryImage = ProductCategory::query()->published()->where('image_id', $media->id)->exists();
        abort_unless($productImage || $categoryImage, 404);

        return $images->image($media, public: true);
    }
}
