@extends('backend.layouts.app')
@section('title', __('about.preview'))

@section('content')
    <div class="d-flex flex-wrap gap-3 justify-content-between mb-4">
        <h1 class="h3">{{ __('about.preview') }}</h1>
        <a class="btn btn-outline-primary" href="{{ route('backend.quality.edit', $item) }}">{{ __('services.edit') }}</a>
    </div>
    @foreach (config('locales.supported') as $code => $language)
        <section class="card p-3 mb-3" lang="{{ $language['lang'] }}" dir="{{ $language['dir'] }}">
            <h2 class="h5">{{ $item->localized('title', $code) ?? $language['label'] }}</h2>
            <p class="text-break">{{ $item->localized('description', $code) }}</p>
        </section>
    @endforeach
    @if ($item->is_certificate)
        <h2 class="h5">{{ __('quality.certificate_evidence') }}</h2>
        <p class="text-break">{{ $item->certificate_evidence }}</p>
    @endif
    @if ($image = $item->image)
        <img class="img-fluid mb-4 d-block" src="{{ route('backend.media.preview', $image) }}" alt="{{ $image->alt() ?? '' }}">
    @endif
    <details id="delete-quality">
        <summary>{{ __('services.delete') }}</summary>
        <form method="POST" class="card-custom-p mt-3 space-y-3" action="{{ route('backend.quality.destroy', $item) }}">
            @csrf
            @method('DELETE')
            <button class="btn-outline-danger-sm">{{ __('services.delete') }}</button>
        </form>
    </details>
@endsection
