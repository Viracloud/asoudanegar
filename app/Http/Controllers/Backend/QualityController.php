<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\SaveQualityCommitmentRequest;
use App\Http\Requests\Backend\UpdateQualitySectionRequest;
use App\Models\Media;
use App\Models\QualityCommitment;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class QualityController extends Controller
{
    public function index(): View
    {
        return view('backend.quality.index', [
            'items' => QualityCommitment::query()->ordered()->paginate(20),
            'settings' => Setting::current(),
        ]);
    }

    public function updateSection(UpdateQualitySectionRequest $request): RedirectResponse
    {
        $settings = Setting::current();
        $settings->fill($request->validated())->save();

        return to_route('backend.quality.index')->with('status', __('quality.saved'));
    }

    public function create(): View
    {
        return $this->edit(new QualityCommitment(['display_order' => 0]));
    }

    public function edit(QualityCommitment $item): View
    {
        return view('backend.quality.edit', [
            'item' => $item,
            'images' => Media::query()->available()->orderBy('original_name')->get(['id', 'original_name']),
        ]);
    }

    public function store(SaveQualityCommitmentRequest $request): RedirectResponse
    {
        return $this->save($request, new QualityCommitment);
    }

    public function update(SaveQualityCommitmentRequest $request, QualityCommitment $item): RedirectResponse
    {
        return $this->save($request, $item);
    }

    public function show(QualityCommitment $item): Response
    {
        return response()->view('backend.quality.preview', ['item' => $item->load('image')])
            ->header('Cache-Control', 'private, no-store');
    }

    public function destroy(QualityCommitment $item): RedirectResponse
    {
        $item->delete();

        return to_route('backend.quality.index')->with('status', __('quality.deleted'));
    }

    private function save(SaveQualityCommitmentRequest $request, QualityCommitment $item): RedirectResponse
    {
        $attributes = $request->validated();
        $attributes['certificate_approved'] = $request->boolean('is_certificate') && $request->boolean('certificate_approved');
        $attributes += array_fill_keys($item->getFillable(), null);

        DB::transaction(function () use ($item, $attributes) {
            if ($attributes['image_id'] !== null) {
                $image = Media::query()->available()->lockForUpdate()->find($attributes['image_id']);
                if (! $image || ($attributes['is_published'] && ! Storage::disk('media')->exists($image->path))) {
                    throw ValidationException::withMessages(['image_id' => __('cms.unavailable_image')]);
                }
            }

            $record = $item->exists ? QualityCommitment::query()->lockForUpdate()->findOrFail($item->id) : $item;
            $record->fill($attributes)->save();
        }, 3);

        return to_route('backend.quality.edit', $item)->with('status', __('quality.saved'));
    }
}
