<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\BusinessArea;
use App\Models\Media;
use App\Services\MediaService;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BusinessAreaImageController extends Controller
{
    public function __invoke(string $locale, Media $media, MediaService $service): StreamedResponse
    {
        abort_unless(BusinessArea::query()->published()->referencesImage($media->id)->exists(), 404);

        return $service->image($media, public: true);
    }
}
