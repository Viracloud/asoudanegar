<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\UpdateEmailFormRequest;
use App\Models\Inquiry;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;

class EmailFormController extends Controller
{
    public function edit(): Response
    {
        $emails = Inquiry::query()->fromEmailForm()
            ->select(['id', 'email', 'created_at', 'read_at'])
            ->orderByDesc('id')->paginate(20)->fragment('received-emails');

        return response()->view('backend.email-form.edit', [
            'settings' => Setting::current(),
            'emails' => $emails,
        ])->header('Cache-Control', 'private, no-store');
    }

    public function update(UpdateEmailFormRequest $request): RedirectResponse
    {
        Setting::current()->update($request->validated());

        return to_route('backend.email-form.edit')->with('status', __('cms.settings_saved'));
    }
}
