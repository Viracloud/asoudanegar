<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\SaveServiceRequest;
use App\Http\Requests\Backend\UpdateServiceSectionRequest;
use App\Models\Media;
use App\Models\Service;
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

class ServiceController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('manage', Service::class);
        $search = trim($request->string('search')->limit(160, '')->toString());
        $services = Service::query()->ordered();
        if ($search !== '') {
            $services->where(fn ($query) => $query->whereLike('title_fa', '%'.$search.'%')
                ->orWhereLike('title_ps', '%'.$search.'%')
                ->orWhereLike('title_en', '%'.$search.'%'));
        }

        return view('backend.services.index', ['services' => $services->paginate(20)->withQueryString(), 'search' => $search, 'settings' => Setting::current()]);
    }

    public function updateSection(UpdateServiceSectionRequest $request): RedirectResponse
    {
        $settings = Setting::current();
        foreach ($request->validated() as $field => $value) {
            $settings->setAttribute($field, $value);
        }
        $settings->save();

        return to_route('backend.services.index')->with('status', __('services.saved'));
    }

    public function create(): View
    {
        return $this->edit(new Service(['display_order' => 0]));
    }

    public function edit(Service $service): View
    {
        Gate::authorize('manage', Service::class);

        return view('backend.services.edit', [
            'service' => $service,
        ]);
    }

    public function store(SaveServiceRequest $request): RedirectResponse
    {
        return $this->save($request, new Service);
    }

    public function update(SaveServiceRequest $request, Service $service): RedirectResponse
    {
        return $this->save($request, $service);
    }

    public function show(Service $service): Response
    {
        Gate::authorize('manage', Service::class);
        $service->load('image');

        return response()->view('backend.services.preview', ['service' => $service])
            ->header('Cache-Control', 'private, no-store');
    }

    public function destroy(Service $service): RedirectResponse
    {
        Gate::authorize('manage', Service::class);
        $service->delete();

        return to_route('backend.services.index')->with('status', __('services.deleted'));
    }

    private function save(SaveServiceRequest $request, Service $service): RedirectResponse
    {
        $request->saveWithImages(function (array $attributes) use ($service) {
            $attributes += array_fill_keys($service->getFillable(), null);

            try {
                DB::transaction(function () use ($service, $attributes) {
                    if ($attributes['image_id'] !== null) {
                        $image = Media::query()->available()->lockForUpdate()->find($attributes['image_id']);
                        if (! $image || ($attributes['is_published'] && ! Storage::disk('media')->exists($image->path))) {
                            throw ValidationException::withMessages(['image_id' => __('cms.unavailable_image')]);
                        }
                    }
                    $record = $service->exists ? Service::query()->lockForUpdate()->findOrFail($service->id) : $service;
                    $record->fill($attributes)->save();
                }, 3);
            } catch (UniqueConstraintViolationException $exception) {
                foreach (array_keys(config('locales.supported')) as $locale) {
                    $field = 'slug_'.$locale;
                    if (str_contains($exception->getMessage(), 'services_'.$field.'_unique')) {
                        throw ValidationException::withMessages([$field => __('validation.unique', ['attribute' => __('services.slug')])]);
                    }
                }
                throw $exception;
            }
        });

        return to_route('backend.services.edit', $service)->with('status', __('services.saved'));
    }
}
