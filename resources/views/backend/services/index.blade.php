@extends('backend.layouts.app')
@section('title', __('services.title'))

@section('content')
    <div class="d-flex flex-wrap gap-3 justify-content-between mb-4">
        <h1 class="h3">{{ __('services.title') }}</h1>
        <a class="btn-admin-primary" href="{{ route('backend.services.create') }}">{{ __('services.create') }}</a>
    </div>
    <form method="GET" class="card-custom-p d-flex flex-wrap gap-2 align-items-end mb-3">
        <div>
            <label for="service-search" class="label-custom">{{ __('services.search') }}</label>
            <input class="form-control-custom" id="service-search" name="search" type="search" maxlength="160" value="{{ $search }}">
        </div>
        <button class="btn btn-outline-primary">{{ __('services.search') }}</button>
    </form>
    <div class="table-responsive mb-3">
        <table class="table align-middle">
            <thead><tr>
                <th scope="col">{{ __('services.service_title') }}</th>
                <th scope="col">{{ __('services.display_order') }}</th>
                <th scope="col">{{ __('services.is_published') }}</th>
                <th scope="col">{{ __('services.show_on_homepage') }}</th>
                <th scope="col">{{ __('services.actions') }}</th>
            </tr></thead>
            <tbody>
                @forelse ($services as $service)
                    <tr>
                        <th scope="row"><bdi>{{ $service->localized('title') ?? __('services.untitled') }}</bdi> <small>#{{ $service->id }}</small></th>
                        <td>{{ $service->display_order }}</td>
                        <td>{{ $service->is_published ? __('hero.published') : __('hero.draft') }}</td>
                        <td>{{ $service->show_on_homepage ? __('about.visible') : __('about.hidden') }}</td>
                        <td>@include('backend.components.row-actions', [
                            'label' => $service->localized('title') ?? __('services.untitled'),
                            'viewUrl' => route('backend.services.show', $service),
                            'editUrl' => route('backend.services.edit', $service),
                            'deleteUrl' => route('backend.services.show', $service).'#delete-service',
                        ])</td>
                    </tr>
                @empty
                    <tr><td colspan="5">{{ __('services.empty') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $services->links('pagination::bootstrap-5') }}

    <form class="card admin-form mt-4" method="POST" action="{{ route('backend.services.section') }}">
        @csrf
        @method('PUT')
        @include('backend.components.form-heading', ['title' => __('cms.form.edit', ['item' => __('services.section')])])
        <div class="card-body">
            @include('backend.components.localized-content-fields', ['prefix' => 'service', 'catalog' => 'services', 'titleKey' => 'service_title', 'record' => $settings, 'fields' => \App\Http\Requests\Backend\UpdateServiceSectionRequest::FIELDS])
            <div class="form-check mb-3">
                <input type="hidden" name="services_intro_visible" value="0">
                <input type="checkbox" class="form-check-input" id="services_intro_visible" name="services_intro_visible" value="1"
                    @checked(old('services_intro_visible', $settings->services_intro_visible))>
                <label class="form-check-label" for="services_intro_visible">{{ __('services.services_intro_visible') }}</label>
                @error('services_intro_visible')<div class="text-danger">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="card-footer"><button class="btn-admin-primary">{{ __('cms.save') }}</button></div>
    </form>
@endsection

@include('backend.components.cms-assets')
