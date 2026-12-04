@extends('backend.layouts.app')
@section('title', __('quality.title'))

@section('content')
    <div class="d-flex flex-wrap gap-3 justify-content-between mb-4">
        <h1 class="h3">{{ __('quality.title') }}</h1>
        <a class="btn btn-primary" href="{{ route('backend.quality.create') }}">{{ __('quality.create') }}</a>
    </div>

    <form class="card mb-4" method="POST" action="{{ route('backend.quality.section') }}">
        @csrf
        @method('PUT')
        <div class="card-body">
            <h2 class="h5">{{ __('quality.section') }}</h2>
            @include('backend.quality.toggle', ['field' => 'quality_visible', 'value' => $settings->quality_visible,
                'options' => [__('about.hidden'), __('about.visible')]])
            @include('backend.components.localized-content-fields', ['prefix' => 'quality-section', 'catalog' => 'quality',
                'titleKey' => 'item_title', 'record' => $settings, 'fields' => \App\Http\Requests\Backend\UpdateQualitySectionRequest::FIELDS])
        </div>
        <div class="card-footer"><button class="btn btn-primary">{{ __('cms.save') }}</button></div>
    </form>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr>
                <th scope="col">{{ __('quality.item_title') }}</th>
                <th scope="col">{{ __('services.display_order') }}</th>
                <th scope="col">{{ __('services.is_published') }}</th>
                <th scope="col">{{ __('services.actions') }}</th>
            </tr></thead>
            <tbody>
                @forelse ($items as $item)
                    <tr>
                        <th scope="row"><bdi>{{ $item->localized('title') ?? __('services.untitled') }}</bdi></th>
                        <td>{{ $item->display_order }}</td>
                        <td>{{ $item->is_published ? __('hero.published') : __('hero.draft') }}</td>
                        <td>
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('backend.quality.edit', $item) }}">{{ __('services.edit') }}</a>
                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('backend.quality.show', $item) }}">{{ __('about.preview') }}</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4">{{ __('quality.empty') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $items->links('pagination::bootstrap-5') }}
@endsection

@include('backend.components.cms-assets')
