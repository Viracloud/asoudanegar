<form method="POST" action="{{ route('backend.locale.update') }}" class="backend-language">
    @csrf
    <label for="backend-locale" class="visually-hidden">{{ __('common.language') }}</label>
    <select name="locale" id="backend-locale">
        @foreach (config('locales.supported') as $code => $language)
            <option value="{{ $code }}" lang="{{ $language['lang'] }}" dir="{{ $language['dir'] }}" @selected(app()->isLocale($code))>
                {{ $language['label'] }}
            </option>
        @endforeach
    </select>
    <button type="submit" class="topbar-btn">{{ __('common.apply') }}</button>
</form>
