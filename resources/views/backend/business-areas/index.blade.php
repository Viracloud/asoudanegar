@extends('backend.layouts.app')
@section('title', __('business-areas.title'))

@section('content')
    <div class="d-flex flex-wrap gap-3 justify-content-between mb-4">
        <h1 class="h3">{{ __('business-areas.title') }}</h1>
        <a class="btn-admin-primary" href="{{ route('backend.business-areas.create') }}">{{ __('business-areas.create') }}</a>
    </div>

    <form enctype="multipart/form-data" class="card admin-form mb-4" method="POST" action="{{ route('backend.business-areas.section') }}">
        @csrf
        @method('PUT')
        @include('backend.components.form-heading', ['title' => __('business-areas.page_settings')])
        <div class="card-body">
            @include('backend.business-areas.sections.cover-settings')
            @include('backend.business-areas.sections.introduction')
            @include('backend.business-areas.sections.listing')
            @include('backend.business-areas.sections.collaboration')
            <section class="card-custom-p mb-4" aria-labelledby="business-areas-seo-settings">
                <h2 class="section-title" id="business-areas-seo-settings">{{ __('business-areas.seo_settings') }}</h2>
                <p>{{ __('business-areas.seo_settings_hint') }}</p>
                <a href="{{ route('backend.settings.edit') }}">{{ __('business-areas.manage_seo_settings') }}</a>
            </section>
        </div>
        <div class="card-footer"><button class="btn-admin-primary">{{ __('cms.save') }}</button></div>
    </form>

    <section aria-labelledby="business-areas-records-heading">
        <div class="d-flex flex-wrap gap-3 justify-content-between mb-3">
            <h2 class="h4" id="business-areas-records-heading">{{ __('business-areas.records') }}</h2>
        </div>
        <form method="GET" class="card-custom-p d-flex flex-wrap gap-2 align-items-end mb-3">
            <div>
                <label for="area-search" class="label-custom">{{ __('business-areas.search') }}</label>
                <input class="form-control-custom" id="area-search" name="search" type="search" maxlength="160" value="{{ $search }}">
            </div>
            <button class="btn btn-outline-primary">{{ __('business-areas.search') }}</button>
        </form>
        <div class="table-responsive mb-3">
            <table class="table align-middle">
                <thead><tr>
                    <th scope="col">{{ __('business-areas.area_title') }}</th>
                    <th scope="col">{{ __('business-areas.display_order') }}</th>
                    <th scope="col">{{ __('business-areas.is_published') }}</th>
                    <th scope="col">{{ __('business-areas.show_on_homepage') }}</th>
                    <th scope="col">{{ __('business-areas.actions') }}</th>
                </tr></thead>
                <tbody>
                    @forelse ($areas as $area)
                        <tr>
                            <th scope="row"><bdi>{{ $area->localized('title') ?? __('business-areas.untitled') }}</bdi> <small>#{{ $area->id }}</small></th>
                            <td>{{ $area->display_order }}</td>
                            <td>{{ $area->is_published ? __('hero.published') : __('hero.draft') }}</td>
                            <td>{{ $area->show_on_homepage ? __('about.visible') : __('about.hidden') }}</td>
                            <td>@include('backend.components.row-actions', [
                                'label' => $area->localized('title') ?? __('business-areas.untitled'),
                                'viewUrl' => route('backend.business-areas.show', $area),
                                'editUrl' => route('backend.business-areas.edit', $area),
                                'deleteUrl' => route('backend.business-areas.show', $area).'#delete-area',
                            ])</td>
                        </tr>
                    @empty
                        <tr><td colspan="5">{{ __('business-areas.empty') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $areas->links('pagination::bootstrap-5') }}
    </section>
@endsection

@include('backend.components.cms-assets')
