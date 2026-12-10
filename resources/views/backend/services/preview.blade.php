@extends('backend.layouts.app')
@section('title', __('about.preview'))

@section('content')
    <div class="d-flex flex-wrap gap-3 justify-content-between mb-4">
        <h1 class="h3">{{ __('about.preview') }}</h1>
        <a class="btn btn-outline-primary" href="{{ route('backend.services.edit', $service) }}">{{ __('services.edit') }}</a>
    </div>
    @foreach (config('locales.supported') as $code => $language)
        <section class="card p-3 mb-3" lang="{{ $language['lang'] }}" dir="{{ $language['dir'] }}">
            <h2 class="h5">{{ $service->localized('title', $code) ?? $language['label'] }}</h2>
            <p>{{ $service->localized('summary', $code) }}</p>
            <p class="text-break">{{ $service->localized('description', $code) }}</p>
        </section>
    @endforeach
    <div class="row g-3 mb-4">
        @if ($image = $service->image)
            <div class="col-12 col-md-6">
                <img class="img-fluid" src="{{ route('backend.media.preview', $image) }}" alt="{{ $image->alt() ?? '' }}">
            </div>
        @endif
    </div>
    <details id="delete-service">
        <summary>{{ __('services.delete') }}</summary>
        <p class="mt-3">{{ __('services.delete_hint') }}</p>
        <form method="POST" action="{{ route('backend.services.destroy', $service) }}" class="card-custom-p space-y-3">
            @csrf
            @method('DELETE')
            <button class="btn-outline-danger-sm">{{ __('services.delete') }}</button>
        </form>
    </details>
@endsection
