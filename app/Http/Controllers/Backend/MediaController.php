<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\SaveMediaRequest;
use App\Models\Media;
use App\Services\MediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MediaController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Media::class);
        $search = trim($request->validate(['q' => ['nullable', 'string', 'max:120']])['q'] ?? '');
        $pattern = '%'.strtr($search, ['!' => '!!', '%' => '!%', '_' => '!_']).'%';

        return view('backend.media.index', [
            'search' => $search,
            'images' => Media::query()
                ->when($search !== '', fn ($query) => $query->whereRaw("original_name LIKE ? ESCAPE '!'", [$pattern]))
                ->latest('id')->paginate(12)->appends(['q' => $search]),
        ]);
    }

    public function store(SaveMediaRequest $request, MediaService $service): RedirectResponse
    {
        $media = $service->store($request->file('image'), $request->safe()->only(Media::METADATA));

        return to_route('backend.media.edit', $media)->with('status', __('cms.image_uploaded'));
    }

    public function edit(Media $media): View
    {
        Gate::authorize('update', $media);
        abort_if($media->deletion_started_at, 404);

        return view('backend.media.edit', compact('media'));
    }

    public function update(SaveMediaRequest $request, Media $media): RedirectResponse
    {
        DB::transaction(function () use ($request, $media) {
            Media::query()->available()->lockForUpdate()->findOrFail($media->id)
                ->update($request->safe()->only(Media::METADATA));
        });

        return to_route('backend.media.edit', $media)->with('status', __('cms.image_saved'));
    }

    public function preview(Media $media, MediaService $service): StreamedResponse
    {
        Gate::authorize('view', $media);

        return $service->image($media);
    }

    public function destroy(Media $media, MediaService $service): RedirectResponse
    {
        Gate::authorize('delete', $media);
        $service->delete($media);

        return to_route('backend.media.index')->with('status', __('cms.image_deleted'));
    }
}
