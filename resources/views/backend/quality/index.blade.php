@extends('backend.layouts.app')
@section('title', __('quality.title'))

@section('content')
    <h1 class="h3 mb-4">{{ __('quality.title') }}</h1>

    <details class="card mb-4 quality-section-settings" @if ($errors->any()) open @endif>
        <summary class="card-header">
            {{ __('quality.section') }}
            <span @class(['badge ms-2', 'text-bg-success' => $settings->quality_visible, 'text-bg-secondary' => ! $settings->quality_visible])>
                {{ $settings->quality_visible ? __('about.visible') : __('about.hidden') }}
            </span>
        </summary>
        <form class="admin-form" method="POST" action="{{ route('backend.quality.section') }}">
            @csrf
            @method('PUT')
            <div class="card-body">
                <section class="card-custom-p">
                    <p id="quality-visibility-help" class="text-muted">{{ __('quality.section_hint') }}</p>
                    @include('backend.quality.toggle', [
                        'field' => 'quality_visible', 'value' => $settings->quality_visible,
                        'options' => [__('about.hidden'), __('about.visible')], 'helpId' => 'quality-visibility-help',
                    ])
                </section>
                <section class="card-custom-p quality-editor__translations">
                    <h2 class="section-title">{{ __('quality.section_text') }}</h2>
                    @include('backend.components.localized-content-fields', [
                        'prefix' => 'quality-section', 'catalog' => 'quality',
                        'titleKey' => 'item_title', 'record' => $settings, 'fields' => \App\Http\Requests\Backend\UpdateQualitySectionRequest::FIELDS,
                    ])
                </section>
            </div>
            <div class="card-footer"><button type="submit" class="btn-admin-primary">{{ __('quality.save_section') }}</button></div>
        </form>
    </details>

    <div class="d-flex flex-wrap gap-3 align-items-center justify-content-between mb-3">
        <h2 class="h5 mb-0">{{ __('quality.items') }}</h2>
        <a class="btn-admin-primary" href="{{ route('backend.quality.create') }}">{{ __('quality.create') }}</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr>
                <th scope="col">{{ __('quality.item_title') }}</th>
                <th scope="col">{{ __('quality.is_certificate') }}</th>
                <th scope="col">{{ __('services.display_order') }}</th>
                <th scope="col">{{ __('services.is_published') }}</th>
                <th scope="col">{{ __('services.actions') }}</th>
            </tr></thead>
            <tbody>
                @forelse ($items as $item)
                    <tr>
                        <th scope="row"><bdi>{{ $item->localized('title') ?? __('services.untitled') }}</bdi></th>
                        <td>{{ $item->is_certificate ? __('quality.certificate') : __('quality.commitment') }}</td>
                        <td>{{ $item->display_order }}</td>
                        <td>{{ $item->is_published ? __('hero.published') : __('hero.draft') }}</td>
                        <td>@include('backend.components.row-actions', [
                            'label' => $item->localized('title') ?? __('services.untitled'),
                            'viewUrl' => route('backend.quality.show', $item),
                            'editUrl' => route('backend.quality.edit', $item),
                            'deleteUrl' => route('backend.quality.show', $item).'#delete-quality',
                        ])</td>
                    </tr>
                @empty
                    <tr><td colspan="5">{{ __('quality.empty') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $items->links('pagination::bootstrap-5') }}
@endsection

@include('backend.components.cms-assets')
