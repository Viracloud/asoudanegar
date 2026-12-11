@extends('backend.layouts.app')

@section('title', __('contact.inbox'))

@section('content')
    <p><a href="{{ route('backend.inquiries.index') }}">{{ __('contact.inbox') }}</a></p>
    <article class="card mb-4">
        <div class="card-body">
            <h1 class="h3 text-break" dir="auto">{{ $inquiry->subject }}</h1>
            <dl class="row">
                @foreach (['name', 'company', 'email', 'phone'] as $field)
                    @if ($inquiry->$field)
                        <dt class="col-sm-4">{{ __('contact.fields.'.$field) }}</dt>
                        <dd class="col-sm-8 text-break" dir="auto">{{ $inquiry->$field }}</dd>
                    @endif
                @endforeach
                <dt class="col-sm-4">{{ __('contact.date') }}</dt>
                <dd class="col-sm-8"><time datetime="{{ $inquiry->created_at->toAtomString() }}" dir="ltr">{{ $inquiry->created_at->format('Y-m-d H:i') }}</time></dd>
                <dt class="col-sm-4">{{ __('contact.status') }}</dt>
                <dd class="col-sm-8">{{ __($inquiry->read_at ? 'contact.read' : 'contact.unread') }}</dd>
            </dl>
            <h2 class="h5">{{ __('contact.fields.message') }}</h2>
            <div class="text-break" dir="auto" style="white-space: pre-wrap">{{ $inquiry->message }}</div>
        </div>
    </article>
    <form method="POST" action="{{ route('backend.inquiries.update', $inquiry) }}" class="card-custom-p mb-3 space-y-3">
        @csrf
        @method('PATCH')
        <h2 class="section-title">{{ __('contact.status') }}</h2>
        <button type="submit" name="read" value="{{ $inquiry->read_at ? 0 : 1 }}" class="btn btn-outline-primary">
            {{ __($inquiry->read_at ? 'contact.mark_unread' : 'contact.mark_read') }}
        </button>
    </form>
    <details id="delete-inquiry">
        <summary>{{ __('contact.delete') }}</summary>
        <form method="POST" action="{{ route('backend.inquiries.destroy', $inquiry) }}" class="card-custom-p mt-2 space-y-3">
            @csrf
            @method('DELETE')
            <p>{{ __('contact.confirm_delete') }}</p>
            <button type="submit" class="btn-outline-danger-sm">{{ __('contact.delete') }}</button>
        </form>
    </details>
@endsection
