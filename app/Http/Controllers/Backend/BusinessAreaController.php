<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\SaveBusinessAreaRequest;
use App\Http\Requests\Backend\UpdateBusinessAreaSectionRequest;
use App\Models\BusinessArea;
use App\Models\Media;
use App\Models\Setting;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BusinessAreaController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('manage', BusinessArea::class);
        $search = trim($request->string('search')->limit(160, '')->toString());
        $areas = BusinessArea::query()->ordered();
        if ($search !== '') {
            $areas->where(fn ($query) => $query->whereLike('title_fa', '%'.$search.'%')
                ->orWhereLike('title_ps', '%'.$search.'%')
                ->orWhereLike('title_en', '%'.$search.'%'));
        }

        return view('backend.business-areas.index', ['areas' => $areas->paginate(20)->withQueryString(), 'search' => $search, 'settings' => Setting::current()]);
    }

    public function updateSection(UpdateBusinessAreaSectionRequest $request): RedirectResponse
    {
        $request->saveWithImages(function (array $attributes): void {
            DB::transaction(function () use ($attributes): void {
                $ids = array_filter(array_intersect_key($attributes, array_flip(Setting::BUSINESS_AREAS_MEDIA_FIELDS)));
                $images = Media::query()->available()->whereKey(array_values($ids))->orderBy('id')
                    ->lockForUpdate()->get()->keyBy('id');

                foreach ($ids as $field => $id) {
                    $image = $images->get($id);
                    $mustExist = ($field === 'business_areas_intro_image_id'
                        && $attributes['business_areas_introduction_visible'])
                        || ($field === 'business_areas_collaboration_image_id'
                            && $attributes['business_areas_collaboration_visible']);

                    if (! $image || ($mustExist && ! Storage::disk('media')->exists($image->path))) {
                        throw ValidationException::withMessages([$field => __('cms.unavailable_image')]);
                    }
                }

                Setting::query()->lockForUpdate()->findOrFail(Setting::ID)->update($attributes);
            }, 3);
        });

        return to_route('backend.business-areas.index')->with('status', __('business-areas.saved'));
    }

    public function create(): View
    {
        return $this->edit(new BusinessArea(['display_order' => 0]));
    }

    public function edit(BusinessArea $businessArea): View
    {
        Gate::authorize('manage', BusinessArea::class);

        return view('backend.business-areas.edit', [
            'area' => $businessArea,
        ]);
    }

    public function store(SaveBusinessAreaRequest $request): RedirectResponse
    {
        return $this->save($request, new BusinessArea);
    }

    public function update(SaveBusinessAreaRequest $request, BusinessArea $businessArea): RedirectResponse
    {
        return $this->save($request, $businessArea);
    }

    public function show(BusinessArea $businessArea): Response
    {
        Gate::authorize('manage', BusinessArea::class);
        $businessArea->load(['primaryImage', 'secondaryImage']);

        return response()->view('backend.business-areas.preview', ['area' => $businessArea])
            ->header('Cache-Control', 'private, no-store');
    }

    public function destroy(BusinessArea $businessArea): RedirectResponse
    {
        Gate::authorize('manage', BusinessArea::class);
        $businessArea->delete();

        return to_route('backend.business-areas.index')->with('status', __('business-areas.deleted'));
    }

    private function save(SaveBusinessAreaRequest $request, BusinessArea $area): RedirectResponse
    {
        $request->saveWithImages(function (array $attributes) use ($area) {
            $attributes += array_fill_keys($area->getFillable(), null);
            $ids = array_filter(array_intersect_key($attributes, array_flip(BusinessArea::IMAGES)));

            try {
                DB::transaction(function () use ($area, $attributes, $ids) {
                    $images = Media::query()->available()->whereKey(array_values($ids))->orderBy('id')->lockForUpdate()->get()->keyBy('id');
                    foreach ($ids as $field => $id) {
                        $image = $images->get($id);
                        if (! $image || ($attributes['is_published'] && ! Storage::disk('media')->exists($image->path))) {
                            throw ValidationException::withMessages([$field => __('cms.unavailable_image')]);
                        }
                    }

                    $record = $area->exists ? BusinessArea::query()->lockForUpdate()->findOrFail($area->id) : $area;
                    $record->fill($attributes)->save();
                }, 3);
            } catch (UniqueConstraintViolationException $exception) {
                foreach (array_keys(config('locales.supported')) as $locale) {
                    $field = 'slug_'.$locale;
                    if (str_contains($exception->getMessage(), 'business_areas_'.$field.'_unique')) {
                        throw ValidationException::withMessages([$field => __('validation.unique', ['attribute' => __('business-areas.slug')])]);
                    }
                }
                throw $exception;
            }
        });

        return to_route('backend.business-areas.edit', $area)->with('status', __('business-areas.saved'));
    }
}
