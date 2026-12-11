@extends('backend.layouts.app')

@section('title', __('contact.inbox'))

@section('content')
    <h1 class="h3 mb-4">{{ __('contact.inbox') }}</h1>
    <form method="POST" action="{{ route('backend.inquiries.search') }}" class="card-custom-p mb-4 space-y-3">
        @csrf
        <h2 class="section-title">{{ __('cms.search') }}</h2>
        <label for="inquiry-search" class="label-custom">{{ __('contact.search_hint') }}</label>
        <div class="d-flex flex-wrap gap-2">
            <input id="inquiry-search" name="search" type="search" class="form-control-custom w-auto" value="{{ $search }}" maxlength="120">
            <button type="submit" class="btn-admin-primary">{{ __('contact.search') }}</button>
            @if ($search !== '')
                <button type="submit" name="clear" value="1" class="btn btn-outline-secondary">{{ __('contact.clear') }}</button>
            @endif
        </div>
        @error('search')<p class="text-danger">{{ $message }}</p>@enderror
    </form>
    @if ($inquiries->isEmpty())
        <p>{{ __('contact.empty') }}</p>
    @else
        <div class="card mb-3">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th scope="col">{{ __('contact.fields.subject') }}</th>
                            <th scope="col">{{ __('contact.fields.name') }}</th>
                            <th scope="col">{{ __('contact.status') }}</th>
                            <th scope="col">{{ __('contact.date') }}</th>
                            <th scope="col">{{ __('services.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($inquiries as $inquiry)
                            <tr>
                                <td class="text-break" dir="auto">{{ $inquiry->subject }}</td>
                                <td class="text-break" dir="auto">{{ $inquiry->name }}</td>
                                <td>{{ __($inquiry->read_at ? 'contact.read' : 'contact.unread') }}</td>
                                <td><time datetime="{{ $inquiry->created_at->toAtomString() }}" dir="ltr">{{ $inquiry->created_at->format('Y-m-d H:i') }}</time></td>
                                <td>@include('backend.components.row-actions', [
                                    'label' => $inquiry->subject,
                                    'viewUrl' => route('backend.inquiries.show', $inquiry),
                                    'deleteUrl' => route('backend.inquiries.show', $inquiry).'#delete-inquiry',
                                ])</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        {{ $inquiries->links('pagination::bootstrap-5') }}
    @endif
@endsection
