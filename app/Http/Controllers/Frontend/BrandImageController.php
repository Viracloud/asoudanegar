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
        $media = match ($kind) {
            'logo' => $settings->brandLogoMedia($locale),
            'logo-dark' => $settings->brandLogoMedia($locale, dark: true),
            'favicon' => $settings->favicon,
            'page-cover' => $settings->pageCover,
            'business-areas-cover' => $settings->businessAreasCover,
            'services-cover' => $settings->servicesCover,
            'products-cover' => $settings->productsCover,
            'contact-cover' => $settings->contactCover,
        };
        abort_if($media === null, 404);

        return $service->image($media, public: true);
    }
}
