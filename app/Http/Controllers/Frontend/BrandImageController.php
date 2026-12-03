<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\MediaService;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BrandImageController extends Controller
{
    public function __invoke(string $locale, string $kind, MediaService $service): StreamedResponse
    {
        $settings = Setting::current();
        $media = $kind === 'logo' ? $settings->logo : $settings->favicon;
        abort_if($media === null, 404);

        return $service->image($media, public: true);
    }
}
