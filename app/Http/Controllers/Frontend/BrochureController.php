<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BrochureController extends Controller
{
    public function __invoke(): StreamedResponse|Response
    {
        $path = Setting::query()->whereKey(Setting::ID)->value('brochure_path');

        abort_unless(
            is_string($path)
                && preg_match('~\\Abrochures/[a-f0-9-]{36}\\.pdf\\z~i', $path) === 1
                && Storage::disk('media')->exists($path),
            404
        );

        return Storage::disk('media')->download($path, 'Asouda-Negar-Brochure.pdf', [
            'Content-Type' => 'application/pdf',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
