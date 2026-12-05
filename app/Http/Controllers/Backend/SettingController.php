<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\UpdateSettingRequest;
use App\Models\Media;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('backend.settings.edit', [
            'settings' => Setting::current(),
            'images' => Media::query()->available()->orderBy('original_name')->get(['id', 'original_name']),
        ]);
    }

    public function update(UpdateSettingRequest $request): RedirectResponse
    {
        $attributes = $request->validated();

        DB::transaction(function () use ($attributes) {
            $ids = array_filter(array_intersect_key($attributes, array_flip(Setting::BRAND_MEDIA_FIELDS)));
            $available = Media::query()->available()->whereKey($ids)->orderBy('id')->lockForUpdate()->pluck('id');
            foreach (Setting::BRAND_MEDIA_FIELDS as $field) {
                if (isset($attributes[$field]) && ! $available->contains($attributes[$field])) {
                    throw ValidationException::withMessages([$field => __('cms.unavailable_image')]);
                }
            }

            $settings = Setting::query()->lockForUpdate()->findOrFail(Setting::ID);
            if (array_key_exists('map_url', $attributes) && $attributes['map_url'] !== $settings->map_url) {
                if ($settings->contact_map_verified || ! isset($attributes['contact_map_verified'])) {
                    $attributes['contact_map_verified'] = false;
                }
            }
            $settings->update($attributes);
        }, 3);

        return to_route('backend.settings.edit')->with('status', __('cms.settings_saved'));
    }
}
