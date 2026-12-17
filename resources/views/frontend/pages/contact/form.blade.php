<form id="contact" class="contact-form" aria-labelledby="contact-form-heading" method="POST"
    action="{{ route('frontend.contact.store', ['locale' => app()->getLocale()]) }}">
    @csrf
    <div class="contact-form__heading">
        <h2 id="contact-form-heading">{{ __('contact.send_heading') }}</h2>
        <p>{{ $formIntro }}</p>
    </div>
    @if (session('inquiry_received'))
        <p class="contact-feedback" role="status">{{ __('contact.received') }}</p>
    @endif
    @if ($errors->hasAny(['name', 'company', 'email', 'phone', 'subject', 'message', 'website', 'attachment', 'attachments']))
        <p class="contact-feedback contact-error" role="alert">{{ __('contact.invalid') }}</p>
    @endif
    <div hidden>
        <label for="contact-website">{{ __('contact.fields.website') }}</label>
        <input id="contact-website" name="website" type="text" tabindex="-1" autocomplete="off">
    </div>
    <div class="contact-form-fields">
        @foreach ([
            'name' => ['text', 120, 'name', true],
            'company' => ['text', 160, 'organization', false],
            'email' => ['email', 254, 'email', true],
            'phone' => ['tel', 32, 'tel', false],
            'subject' => ['text', 160, 'off', true],
            'message' => ['textarea', 5000, 'off', true],
        ] as $field => [$type, $length, $autocomplete, $required])
            <div @class(['contact-field', 'contact-field-wide' => in_array($field, ['subject', 'message'], true)])>
                <label for="contact-{{ $field }}">
                    {{ __('contact.fields.'.$field) }}
                    @unless ($required)<span>({{ __('contact.optional') }})</span>@endunless
                </label>
                @if ($type === 'textarea')
                    <textarea id="contact-{{ $field }}" name="{{ $field }}" rows="5" dir="auto" maxlength="{{ $length }}" required
                        @error($field) aria-invalid="true" aria-describedby="contact-{{ $field }}-error" @enderror>{{ $formValues[$field] ?? '' }}</textarea>
                @else
                    <input id="contact-{{ $field }}" name="{{ $field }}" type="{{ $type }}" dir="{{ in_array($type, ['email', 'tel']) ? 'ltr' : 'auto' }}"
                        maxlength="{{ $length }}" autocomplete="{{ $autocomplete }}" value="{{ $formValues[$field] ?? '' }}" @required($required)
                        @error($field) aria-invalid="true" aria-describedby="contact-{{ $field }}-error" @enderror>
                @endif
                @error($field)<p id="contact-{{ $field }}-error" class="contact-error">{{ $message }}</p>@enderror
            </div>
        @endforeach
    </div>
    <div class="contact-form__actions">
        <p class="contact-privacy" id="contact-privacy">{{ __('contact.privacy') }}</p>
        <x-site::button class="contact-submit" type="submit" aria-describedby="contact-privacy">{{ __('contact.send') }}</x-site::button>
    </div>
</form>
