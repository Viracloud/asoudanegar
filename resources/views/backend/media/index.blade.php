@extends('backend.layouts.app')
@section('title', __('backend.gallery'))
@section('content')
    <h1 class="h3 mb-4">{{ __('backend.gallery') }}</h1>
    <details class="card mb-4" @if ($errors->has('image')) open @endif>
        <summary class="card-header fw-semibold">{{ __('cms.upload') }}</summary>
        <form method="POST" action="{{ route('backend.media.store') }}" enctype="multipart/form-data" class="card-custom-p admin-form">
            @csrf
            @include('backend.components.form-heading', ['title' => __('cms.upload')])
            <label class="label-custom" for="image">{{ __('cms.attributes.image') }}</label>
            <input class="form-control-custom" type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" aria-describedby="image-limits" required>
            <p id="image-limits" class="form-text">{{ __('cms.image_limits', [
                'size' => config('media.max_kilobytes'), 'width' => config('media.max_width'), 'height' => config('media.max_height'),
            ]) }}</p>
            <button class="btn-admin-primary" type="submit">{{ __('cms.upload') }}</button>
        </form>
    </details>
    <form method="GET" action="{{ route('backend.media.index') }}" role="search" class="card-custom-p mb-4">
        <h2 class="section-title">{{ __('cms.search') }}</h2>
        <label class="label-custom" for="media-search">{{ __('cms.search_name') }}</label>
        <div class="d-flex flex-wrap gap-2">
            <input class="form-control-custom cms-search" type="search" id="media-search" name="q" maxlength="120" value="{{ $search }}">
            <button class="btn btn-outline-primary" type="submit">{{ __('cms.search') }}</button>
            @if (request()->filled('q'))
                <a class="btn btn-outline-secondary" href="{{ route('backend.media.index') }}">{{ __('cms.clear') }}</a>
            @endif
        </div>
    </form>
    <div class="row g-3 mb-4">
        @forelse ($images as $media)
            <div class="col-12 col-sm-6 col-xl-4">
                <article class="card h-100">
                    @unless ($media->deletion_started_at)
                        <img class="card-img-top cms-thumbnail" loading="lazy" src="{{ route('backend.media.preview', $media) }}"
                            alt="{{ $media->alt() ?? '' }}" style="object-position: {{ (int) $media->focal_x }}% {{ (int) $media->focal_y }}%">
                    @endunless
                    <div class="card-body">
                        <h2 class="h6 text-break"><bdi>{{ $media->original_name }}</bdi></h2>
                        @include('backend.media.details')
                        @if ($media->deletion_started_at)
                            <p>{{ __('cms.deletion_pending') }}</p>
                            @include('backend.media.delete', ['deleteLabel' => __('cms.retry_delete')])
                        @else
                            @include('backend.components.row-actions', [
                                'label' => $media->original_name,
                                'viewUrl' => route('backend.media.preview', $media),
                                'editUrl' => route('backend.media.edit', $media),
                                'deleteUrl' => route('backend.media.edit', $media).'#delete-media',
                            ])
                        @endif
                    </div>
                </article>
            </div>
        @empty
            <p>{{ __('cms.no_results') }}</p>
        @endforelse
    </div>
    {{ $images->links('pagination::bootstrap-5') }}
@endsection

@include('backend.components.cms-assets')
