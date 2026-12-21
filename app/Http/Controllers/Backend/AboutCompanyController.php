<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\UpdateAboutCompanyRequest;
use App\Models\AboutCompany;
use App\Models\Media;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AboutCompanyController extends Controller
{
    public function edit(): View
    {
        Gate::authorize('update', AboutCompany::class);

        $pageCover = Setting::current()->pageCover;
        if ($pageCover && ($pageCover->deletion_started_at || ! Storage::disk('media')->exists($pageCover->path))) {
            $pageCover = null;
        }

        return view('backend.about.edit', [
            'about' => AboutCompany::query()->findOrFail(AboutCompany::ID),
            'pageCover' => $pageCover,
        ]);
    }

    public function update(UpdateAboutCompanyRequest $request): RedirectResponse
    {
        $request->saveWithImages(function (array $attributes) {
            unset($attributes['why_items_present'], $attributes['about_statistics_present']);

            foreach (['why_items', 'about_statistics'] as $field) {
                if (array_key_exists($field, $attributes)) {
                    $ignoredFields = $field === 'about_statistics' ? ['visible', 'icon'] : ['visible'];
                    $attributes[$field] = array_values(array_filter(
                        $attributes[$field] ?? [],
                        fn (array $item): bool => collect($item)->except($ignoredFields)->contains(fn ($value) => filled($value))
                    ));
                }
            }

            $ids = array_filter(array_intersect_key($attributes, array_flip(AboutCompany::IMAGES)));

            DB::transaction(function () use ($attributes, $ids) {
                $available = Media::query()->available()->whereKey(array_values($ids))->orderBy('id')->lockForUpdate()->get()->keyBy('id');
                foreach ($ids as $field => $id) {
                    $image = $available->get($id);
                    if (! $image || ($attributes['is_published'] && ! Storage::disk('media')->exists($image->path))) {
                        throw ValidationException::withMessages([$field => __('cms.unavailable_image')]);
                    }
                }

                $about = AboutCompany::query()->lockForUpdate()->findOrFail(AboutCompany::ID);
                foreach ([
                    'why_items', 'about_statistics', 'mission_icon', 'vision_icon', 'values_icon',
                    'statistic_value', 'statistic_visible', 'overlay_destination',
                    'banner_subtitle_visible', 'introduction_visible', 'introduction_cta_visible',
                    'principles_visible', 'mission_visible', 'vision_visible', 'values_visible',
                    'why_visible', 'about_statistics_visible', 'collaboration_visible',
                    'collaboration_primary_visible', 'collaboration_secondary_visible',
                ] as $field) {
                    if (! array_key_exists($field, $attributes)) {
                        $attributes[$field] = $about->getAttribute($field);
                    }
                }

                // Preserve homepage-only fields absent from the standalone editor.
                foreach (array_keys(config('locales.supported')) as $locale) {
                    foreach ([
                        'about_tab_label', 'vision_tab_label', 'contact_tab_label', 'contact_tab_description',
                        'statistic_label', 'checklist_item_one', 'checklist_item_two', 'checklist_item_three',
                        'overlay_heading', 'overlay_link_label',
                    ] as $field) {
                        $key = $field.'_'.$locale;
                        if (! array_key_exists($key, $attributes)) {
                            $attributes[$key] = $about->getAttribute($key);
                        }
                    }
                }

                $about->update($attributes + array_fill_keys($about->getFillable(), null));
            }, 3);
        });

        return to_route('backend.about.edit')->with('status', __('about.saved'));
    }

    public function preview(): Response
    {
        Gate::authorize('update', AboutCompany::class);

        return response()->view('backend.about.preview', [
            'about' => AboutCompany::query()->with([
                'primaryImage', 'secondaryImage', 'bannerImage', 'collaborationImage',
            ])->findOrFail(AboutCompany::ID),
        ])->header('Cache-Control', 'private, no-store');
    }
}
