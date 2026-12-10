@extends('backend.layouts.app')
@section('title', __('about.preview'))

@section('content')
    <div class="d-flex flex-wrap gap-3 justify-content-between mb-4">
        <h1 class="h3">{{ __('about.preview') }}</h1>
        <a class="btn btn-outline-primary" href="{{ route('backend.business-areas.edit', $area) }}">{{ __('business-areas.edit') }}</a>
    </div>
    @foreach (config('locales.supported') as $code => $language)
        <section class="card p-3 mb-3" lang="{{ $language['lang'] }}" dir="{{ $language['dir'] }}">
            <h2 class="h5">{{ $area->localized('title', $code) ?? $language['label'] }}</h2>
            <p>{{ $area->localized('summary', $code) }}</p>
            <p class="text-break">{{ $area->localized('description', $code) }}</p>
        </section>
    @endforeach
    <div class="row g-3 mb-4">
        @foreach ([$area->primaryImage, $area->secondaryImage] as $image)
            @if ($image)
                <div class="col-12 col-md-6">
                    <img class="img-fluid" src="{{ route('backend.media.preview', $image) }}" alt="{{ $image->alt() ?? '' }}">
                </div>
            @endif
        @endforeach
    </div>
    <details id="delete-area">
        <summary>{{ __('business-areas.delete') }}</summary>
        <p class="mt-3">{{ __('business-areas.delete_hint') }}</p>
        <form method="POST" action="{{ route('backend.business-areas.destroy', $area) }}" class="card-custom-p space-y-3">
            @csrf
            @method('DELETE')
            <button class="btn-outline-danger-sm">{{ __('business-areas.delete') }}</button>
        </form>
    </details>
@endsection
