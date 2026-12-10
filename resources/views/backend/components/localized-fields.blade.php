@php($localizedPrefix = $prefix ?? 'localized-'.\Illuminate\Support\Str::slug(implode('-', array_keys($fields))))
<div data-settings-tabs>
    <div class="mb-3" data-tab-list aria-label="{{ __('about.languages') }}" hidden>
        @foreach (config('locales.supported') as $code => $language)
            <button class="cms-tab" type="button" id="{{ $localizedPrefix }}-tab-{{ $code }}" aria-controls="{{ $localizedPrefix }}-panel-{{ $code }}"
                lang="{{ $language['lang'] }}" dir="{{ $language['dir'] }}">{{ $language['label'] }}</button>
        @endforeach
    </div>
    @foreach (config('locales.supported') as $code => $language)
        <section id="{{ $localizedPrefix }}-panel-{{ $code }}" class="mb-3">
            <h3 class="section-title" lang="{{ $language['lang'] }}" dir="{{ $language['dir'] }}">{{ $language['label'] }}</h3>
            <div class="row g-3">
                @foreach ($fields as $key => $limit)
                    @php($isTextarea = in_array($key, $textareaFields ?? [], true) || $limit > 255)
                    @include('backend.components.cms-field', [
                        'field' => $key.'_'.$code,
                        'label' => $fieldLabels[$key] ?? __('cms.fields.'.$key),
                        'value' => $record?->getAttribute($key.'_'.$code),
                        'type' => $isTextarea ? 'textarea' : 'text',
                        'rows' => ($textareaRows[$key] ?? 4),
                        'limit' => $limit,
                        'column' => 'col-12',
                        'lang' => $language['lang'],
                        'dir' => $language['dir'],
                    ])
                @endforeach
            </div>
        </section>
    @endforeach
</div>
