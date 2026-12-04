<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\AboutCompany;
use App\Models\Media;
use App\Services\MediaService;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AboutImageController extends Controller
{
    public function __invoke(string $locale, Media $media, MediaService $service): StreamedResponse
    {
        abort_unless(AboutCompany::query()->published()->referencesImage($media->id)->exists(), 404);

        return $service->image($media, public: true);
    }
}
