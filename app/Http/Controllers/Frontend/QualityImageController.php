<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Models\QualityCommitment;
use App\Models\Setting;
use App\Services\MediaService;
use Symfony\Component\HttpFoundation\StreamedResponse;

class QualityImageController extends Controller
{
    public function __invoke(string $locale, Media $media, MediaService $service): StreamedResponse
    {
        abort_unless(Setting::current()->quality_visible
            && QualityCommitment::query()->published()->where('image_id', $media->id)->exists(), 404);

        return $service->image($media, public: true);
    }
}
