<?php

namespace App\Http\Controllers\Backend;

use App\Http\Requests\Backend\UpdateLocaleRequest;
use Illuminate\Http\RedirectResponse;

class LocaleController
{
    public function __invoke(UpdateLocaleRequest $request): RedirectResponse
    {
        $request->session()->put('backend_locale', $request->validated('locale'));

        return redirect()->route('backend.dashboard');
    }
}
