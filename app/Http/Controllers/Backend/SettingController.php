<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\UpdateSettingRequest;
use App\Models\Media;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('backend.settings.edit', [
            'settings' => Setting::current(),
        ]);
    }

    public function update(UpdateSettingRequest $request): RedirectResponse
    {
        $request->saveWithImages(function (array $attributes) {
            $brochure = $attributes['brochure_upload'] ?? null;
            $removeBrochure = (bool) ($attributes['remove_brochure'] ?? false);
            unset($attributes['brochure_upload'], $attributes['remove_brochure']);
            $newPath = $brochure ? Storage::disk('media')->putFileAs('brochures', $brochure, Str::uuid().'.pdf') : false;

            if ($brochure && ! $newPath) {
                throw ValidationException::withMessages(['brochure_upload' => __('cms.brochure_upload_failed')]);
            }

            try {
                $oldPath = DB::transaction(function () use ($attributes, $newPath, $removeBrochure) {
                    $ids = array_filter(array_intersect_key($attributes, array_flip(Setting::BRAND_MEDIA_FIELDS)));
                    $available = Media::query()->available()->whereKey($ids)->orderBy('id')->lockForUpdate()->pluck('id');
                    foreach (Setting::BRAND_MEDIA_FIELDS as $field) {
                        if (isset($attributes[$field]) && ! $available->contains($attributes[$field])) {
                            throw ValidationException::withMessages([$field => __('cms.unavailable_image')]);
                        }
                    }

                    $settings = Setting::query()->lockForUpdate()->findOrFail(Setting::ID);
                    $oldPath = $settings->brochure_path;
                    if ($newPath || $removeBrochure) {
                        $attributes['brochure_path'] = $newPath ?: null;
                    }
                    if (array_key_exists('map_url', $attributes) && $attributes['map_url'] !== $settings->map_url) {
                        if ($settings->contact_map_verified || ! isset($attributes['contact_map_verified'])) {
                            $attributes['contact_map_verified'] = false;
                        }
                    }
                    $settings->update($attributes);
                    return $oldPath;
                }, 3);
            } catch (\Throwable $exception) {
                if ($newPath) {
                    Storage::disk('media')->delete($newPath);
                }

                throw $exception;
            }

            if ($oldPath && ($newPath || $removeBrochure) && preg_match('~\\Abrochures/[a-f0-9-]{36}\\.pdf\\z~i', $oldPath) === 1) {
                Storage::disk('media')->delete($oldPath);
            }
        });

        return to_route('backend.settings.edit')->with('status', __('cms.settings_saved'));
    }
}
