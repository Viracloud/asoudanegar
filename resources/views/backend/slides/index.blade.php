@extends('backend.layouts.app')
@section('title', __('hero.title'))

@section('content')
    <div class="d-flex flex-wrap gap-3 align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0">{{ __('hero.title') }}</h1>
        <a href="{{ route('backend.slides.create') }}" class="btn-admin-primary">{{ __('hero.create') }}</a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <p>{{ __('hero.limit_hint') }}</p>
            @if ($slides->isEmpty())
                <p class="text-muted mb-0">{{ __('hero.empty') }}</p>
            @else
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th scope="col">{{ __('hero.fields.headline') }}</th>
                                <th scope="col">{{ __('hero.fields.sort_order') }}</th>
                                <th scope="col">{{ __('hero.fields.publish') }}</th>
                                <th scope="col">{{ __('hero.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($slides as $slide)
                                <tr>
                                    <th scope="row">#{{ $slide->id }} {{ $slide->localized('headline') }}</th>
                                    <td>{{ $slide->sort_order }}</td>
                                    <td>{{ $slide->publication_slot ? __('hero.published') : __('hero.draft') }}</td>
                                    <td>@include('backend.components.row-actions', [
                                        'label' => $slide->localized('headline') ?? __('hero.title'),
                                        'viewUrl' => route('backend.slides.show', $slide),
                                        'editUrl' => route('backend.slides.edit', $slide),
                                        'deleteUrl' => route('backend.slides.edit', $slide).'#delete-record',
                                    ])</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $slides->links('pagination::bootstrap-5') }}
            @endif
        </div>
    </div>

    <form class="card admin-form" method="POST" action="{{ route('backend.slides.playback') }}">
        @csrf
        @method('PUT')
        @include('backend.components.form-heading', ['title' => __('hero.playback')])
        <div class="card-body">
            <div class="row g-3">
                @include('backend.slides.select', [
                    'field' => 'hero_autoplay', 'value' => (int) $settings->hero_autoplay,
                    'options' => [0 => __('hero.off'), 1 => __('hero.on')],
                ])
                @include('backend.components.cms-field', [
                    'field' => 'hero_interval', 'label' => __('hero.fields.hero_interval'),
                    'value' => $settings->hero_interval, 'type' => 'number', 'minimum' => 5, 'maximum' => 20,
                ])
            </div>
        </div>
        <div class="card-footer"><button class="btn-admin-primary">{{ __('cms.save') }}</button></div>
    </form>
@endsection
