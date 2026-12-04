<?php

namespace App\Http\Controllers\Backend;

use Illuminate\View\View;

class DashboardController
{
    public function __invoke(): View
    {
        return view('backend.dashboard.index');
    }
}
