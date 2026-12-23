<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use App\Models\Media;
use App\Services\MediaService;
use Symfony\Component\HttpFoundation\StreamedResponse;

class HeroImageController extends Controller
{
    public function __invoke(string $locale, Media $media, MediaService $service): StreamedResponse
    {
        abort_unless(HeroSlide::query()->published()->referencesImage($media->id, $locale)->exists(), 404);

        return $service->image($media, public: true);
    }
}
