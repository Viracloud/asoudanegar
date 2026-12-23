@extends('backend.layouts.app')
@section('title', __('about.preview'))

@section('content')
    <div class="d-flex flex-wrap gap-3 align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0">{{ __('about.preview') }}</h1>
        <a class="btn btn-outline-primary" href="{{ route('backend.about.edit') }}">{{ __('about.title') }}</a>
    </div>
    <p>{{ __('about.preview_hint') }}</p>
    <div class="row g-3 mb-4">
        @foreach ([$about->bannerImage, $about->primaryImage, $about->secondaryImage, $about->collaborationImage] as $image)
            @if ($image)
                <div class="col-12 col-md-6">
                    <img class="img-fluid rounded" src="{{ route('backend.media.preview', $image) }}" alt="{{ $image->alt() }}"
                        width="{{ $image->width }}" height="{{ $image->height }}">
                </div>
            @endif
        @endforeach
    </div>
    @php($fields = array_filter(array_keys(\App\Models\AboutCompany::FIELDS), fn ($field) => filled($about->localized($field))))
    @if ($fields)
        <dl class="card card-body">
            @foreach ($fields as $field)
                <dt>{{ __('about.fields.'.$field) }}</dt>
                <dd class="text-break" style="white-space: pre-line">{{ $about->localized($field) }}</dd>
            @endforeach
        </dl>
    @else
        <p>{{ __('about.empty') }}</p>
    @endif

    @foreach (['why_items' => __('about.fields.why_items'), 'about_statistics' => __('about.fields.about_statistics')] as $field => $label)
        @if ($about->$field)
            <section class="card card-body mt-3">
                <h2 class="h5">{{ $label }}</h2>
                <ul class="mb-0">
                    @foreach ($about->$field as $item)
                        <li>
                            @if ($field === 'about_statistics')
                                {{ ($item['prefix'] ?? '').($item['value'] ?? '').($item['suffix'] ?? '') }} —
                                {{ $item['label_'.app()->getLocale()] ?? '' }}
                            @else
                                {{ $item['label_'.app()->getLocale()] ?? '' }}
                            @endif
                            @unless ($item['visible'] ?? true)<span>({{ __('about.hidden') }})</span>@endunless
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif
    @endforeach
@endsection
