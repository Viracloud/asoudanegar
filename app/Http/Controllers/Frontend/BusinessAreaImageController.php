<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\BusinessArea;
use App\Models\Media;
use App\Models\Setting;
use App\Services\MediaService;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BusinessAreaImageController extends Controller
{
    public function __invoke(string $locale, Media $media, MediaService $service): StreamedResponse
    {
        $areaImage = BusinessArea::query()->published()->referencesImage($media->id)->exists();
        $settings = Setting::query()->with(['businessAreasIntroImage', 'businessAreasCollaborationImage'])
            ->find(Setting::ID);
        $sectionImage = $settings?->publishesBusinessAreasImage($media->id, $locale) ?? false;

        abort_unless($areaImage || $sectionImage, 404);

        return $service->image($media, public: true);
    }
}
