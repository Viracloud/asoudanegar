<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\PublicHero;
use App\Services\PublicNavigation;
use Illuminate\Support\Str;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(PublicNavigation $publicNavigation, PublicHero $publicHero): View
    {
        $settings = Setting::current();
        $companyName = $settings->localized('company_name') ?? __('common.brand');
        $theme = in_array($settings->brand_preset, Setting::BRAND_PRESETS, true)
            ? $settings->brand_preset
            : 'navy-gold';
        $contactLinks = [];

        foreach (['phone_primary', 'phone_secondary'] as $field) {
            if ($phone = $settings->$field) {
                $contactLinks[] = ['label' => $phone, 'href' => 'tel:'.preg_replace('/[^0-9+]/', '', $phone), 'dir' => 'ltr'];
            }
        }

        if ($settings->email) {
            $contactLinks[] = ['label' => $settings->email, 'href' => 'mailto:'.$settings->email, 'dir' => 'ltr'];
        }

        if ($settings->whatsapp) {
            $contactLinks[] = [
                'label' => __('cms.attributes.whatsapp'),
                'href' => 'https://wa.me/'.preg_replace('/[^0-9]/', '', $settings->whatsapp),
            ];
        }

        foreach (Setting::URL_FIELDS as $field) {
            $url = $settings->$field;

            if (Str::isUrl($url, ['http', 'https'])) {
                $contactLinks[] = ['label' => __('cms.attributes.'.$field), 'href' => $url];
            }
        }

        $address = $settings->localized('address');

        $navigation = $publicNavigation->header(app()->getLocale(), (bool) ($address || $contactLinks));
        $slides = $publicHero->slides(app()->getLocale());

        return view('frontend.home.index', compact('settings', 'companyName', 'theme', 'address', 'contactLinks', 'navigation', 'slides'));
    }
}
