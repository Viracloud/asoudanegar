<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $settings = Setting::current();
        $companyName = $settings->localized('company_name') ?? __('common.brand');

        return view('frontend.home.index', compact('settings', 'companyName'));
    }
}
