@extends('backend.layouts.app')

@section('title', __('footer.email_form'))

@section('content')
    <h1 class="h3 mb-4">{{ __('footer.email_form') }}</h1>

    <form class="card admin-form mb-4" method="POST" action="{{ route('backend.email-form.update') }}">
        @csrf
        @method('PUT')
        @include('backend.components.form-heading', [
            'title' => __('footer.email_form_copy'),
            'description' => __('footer.email_form_hint'),
        ])
        <div class="card-body">
            @include('backend.components.localized-fields', [
                'prefix' => 'email-form',
                'record' => $settings,
                'fields' => \App\Models\Setting::EMAIL_FORM_FIELDS,
                'fieldLabels' => __('footer.fields'),
            ])
        </div>
        <div class="card-footer">
            <button type="submit" class="btn-admin-primary">{{ __('cms.save') }}</button>
        </div>
    </form>

    <section id="received-emails" aria-labelledby="received-emails-heading">
        <h2 id="received-emails-heading" class="h4 mb-3">{{ __('footer.received_emails') }}</h2>
        @if ($emails->isEmpty())
            <p>{{ __('footer.no_received_emails') }}</p>
        @else
            <div class="card mb-3">
                <div class="table-responsive">
                    <table class="table mb-0" aria-labelledby="received-emails-heading">
                        <thead>
                            <tr>
                                <th scope="col">{{ __('contact.fields.email') }}</th>
                                <th scope="col">{{ __('contact.date') }}</th>
                                <th scope="col">{{ __('contact.status') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($emails as $inquiry)
                                <tr>
                                    <td class="text-break"><a href="{{ route('backend.inquiries.show', $inquiry) }}" dir="ltr">{{ $inquiry->email }}</a></td>
                                    <td><time datetime="{{ $inquiry->created_at->toAtomString() }}" dir="ltr">{{ $inquiry->created_at->format('Y-m-d H:i') }}</time></td>
                                    <td>{{ __($inquiry->read_at ? 'contact.read' : 'contact.unread') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            {{ $emails->links('pagination::bootstrap-5') }}
        @endif
    </section>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/backend/css/cms.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('assets/backend/js/cms.js') }}" defer></script>
@endpush
