<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\UpdateAboutCompanyRequest;
use App\Models\AboutCompany;
use App\Models\Media;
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

        return view('backend.about.edit', [
            'about' => AboutCompany::query()->findOrFail(AboutCompany::ID),
        ]);
    }

    public function update(UpdateAboutCompanyRequest $request): RedirectResponse
    {
        $request->saveWithImages(function (array $attributes) {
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
                $about->update($attributes + ['statistic_visible' => false] + array_fill_keys($about->getFillable(), null));
            }, 3);
        });

        return to_route('backend.about.edit')->with('status', __('about.saved'));
    }

    public function preview(): Response
    {
        Gate::authorize('update', AboutCompany::class);

        return response()->view('backend.about.preview', [
            'about' => AboutCompany::query()->with(['primaryImage', 'secondaryImage'])->findOrFail(AboutCompany::ID),
        ])->header('Cache-Control', 'private, no-store');
    }
}
