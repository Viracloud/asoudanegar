<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\SaveHeroSlideRequest;
use App\Http\Requests\Backend\UpdateHeroPlaybackRequest;
use App\Models\HeroSlide;
use App\Models\Setting;
use App\Services\HeroSlideEditor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class HeroSlideController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', HeroSlide::class);

        return view('backend.slides.index', [
            'slides' => HeroSlide::query()->ordered()->paginate(20),
            'settings' => Setting::current(),
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', HeroSlide::class);

        return $this->form(new HeroSlide);
    }

    public function store(SaveHeroSlideRequest $request, HeroSlideEditor $editor): RedirectResponse
    {
        $request->saveWithImages(fn (array $attributes) => $editor->save(null, Arr::except($attributes, 'publish'), $request->boolean('publish')));

        return to_route('backend.slides.index')->with('status', __('hero.saved'));
    }

    public function edit(HeroSlide $slide): View
    {
        Gate::authorize('update', $slide);

        return $this->form($slide);
    }

    public function show(HeroSlide $slide): Response
    {
        Gate::authorize('viewAny', HeroSlide::class);

        return response()->view('backend.slides.preview', [
            'slide' => $slide->load(['desktopImage', 'mobileImage', 'englishImage']),
        ])->header('Cache-Control', 'private, no-store');
    }

    public function update(SaveHeroSlideRequest $request, HeroSlide $slide, HeroSlideEditor $editor): RedirectResponse
    {
        $request->saveWithImages(fn (array $attributes) => $editor->save($slide, Arr::except($attributes, 'publish'), $request->boolean('publish')));

        return to_route('backend.slides.index')->with('status', __('hero.saved'));
    }

    public function destroy(HeroSlide $slide): RedirectResponse
    {
        Gate::authorize('delete', $slide);
        $slide->delete();

        return to_route('backend.slides.index')->with('status', __('hero.deleted'));
    }

    public function playback(UpdateHeroPlaybackRequest $request): RedirectResponse
    {
        Setting::query()->findOrFail(Setting::ID)->update($request->validated());

        return to_route('backend.slides.index')->with('status', __('hero.playback_saved'));
    }

    private function form(HeroSlide $slide): View
    {
        return view('backend.slides.edit', [
            'slide' => $slide,
        ]);
    }
}
