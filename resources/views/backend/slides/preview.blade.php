@extends('backend.layouts.app')
@section('title', __('hero.title'))

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <h1 class="h3 mb-0">{{ $slide->localized('headline') ?? __('hero.title') }}</h1>
        @include('backend.components.row-actions', [
            'label' => $slide->localized('headline') ?? __('hero.title'),
            'editUrl' => route('backend.slides.edit', $slide),
            'deleteUrl' => route('backend.slides.edit', $slide).'#delete-record',
        ])
    </div>
    <article class="card mb-4">
        <div class="card-body">
            <p>{{ __('hero.fields.sort_order') }}: {{ $slide->sort_order }}</p>
            <p>{{ $slide->publication_slot ? __('hero.published') : __('hero.draft') }}</p>
            <div class="row g-3 mb-4">
                @foreach (['desktop_image_id' => $slide->desktopImage, 'mobile_image_id' => $slide->mobileImage, 'english_image_id' => $slide->englishImage] as $field => $image)
                    @if ($image)
                        <div class="col-12 col-md-6">
                            <p class="mb-1">{{ __('hero.fields.'.$field) }}</p>
                            <img class="img-fluid" src="{{ route('backend.media.preview', $image) }}" alt="{{ $image->alt() ?? '' }}">
                        </div>
                    @endif
                @endforeach
            </div>
            @foreach (config('locales.supported') as $code => $language)
                <section class="card-custom-p mb-3" lang="{{ $language['lang'] }}" dir="{{ $language['dir'] }}">
                    <h2 class="h5">{{ $slide->localized('headline', $code) ?? $language['label'] }}</h2>
                    @if ($slide->subtitle_visible && filled($slide->localized('subtitle', $code)))
                        <h3 class="h6">{{ $slide->localized('subtitle', $code) }}</h3>
                    @endif
                    @if ($slide->description_visible)
                        <div>{!! app(\App\Services\RichTextSanitizer::class)->sanitize($slide->getAttribute('description_'.$code)) !!}</div>
                    @endif
                </section>
            @endforeach
        </div>
    </article>
@endsection
