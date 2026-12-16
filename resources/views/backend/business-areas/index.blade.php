@extends('backend.layouts.app')
@section('title', __('business-areas.title'))

@section('content')
    <div class="d-flex flex-wrap gap-3 justify-content-between mb-4">
        <h1 class="h3">{{ __('business-areas.title') }}</h1>
        <a class="btn-admin-primary" href="{{ route('backend.business-areas.create') }}">{{ __('business-areas.create') }}</a>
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

    <form class="card admin-form mt-4" method="POST" action="{{ route('backend.business-areas.section') }}">
        @csrf
        @method('PUT')
        @include('backend.components.form-heading', ['title' => __('cms.form.edit', ['item' => __('business-areas.section')])])
        <div class="card-body">
            @include('backend.business-areas.localized-fields', ['record' => $settings, 'fields' => \App\Http\Requests\Backend\UpdateBusinessAreaSectionRequest::FIELDS])
            <div class="form-check mb-3">
                <input type="hidden" name="activities_intro_visible" value="0">
                <input type="checkbox" class="form-check-input" id="activities_intro_visible" name="activities_intro_visible" value="1"
                    @checked(old('activities_intro_visible', $settings->activities_intro_visible))>
                <label class="form-check-label" for="activities_intro_visible">{{ __('business-areas.activities_intro_visible') }}</label>
                @error('activities_intro_visible')<div class="text-danger">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="card-footer"><button class="btn-admin-primary">{{ __('cms.save') }}</button></div>
    </form>
@endsection

@include('backend.components.cms-assets')
